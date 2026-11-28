<?php
// includes/inline_edit_link.php — Handler AJAX pour l'édition inline du href
// d'un lien de téléchargement (attribut data-ie-link) dans le body d'une page.
//
// Requête JSON : { csrf_token, slug, link_id, href }
// - link_id : identifiant numérique de l'élément <a data-ie-link="N"> dans le body
// - href    : nouvelle URL (interne "assets/..." | "images/..." ou externe https?://, mailto:, tel:)
//
// Réponse : { success: bool, message: string }

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');

// 1. Sécurité : session admin requise
if (!isLoggedIn()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès refusé']);
    exit;
}

// 2. POST uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// 3. Corps JSON
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

// 4. CSRF
if (!verifyCSRFToken($input['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token CSRF invalide ou expiré']);
    exit;
}

// 5. Validation
$slug = preg_replace('/[^a-z0-9\-_]/', '', strtolower($input['slug'] ?? ''));
if ($slug === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Slug invalide']);
    exit;
}

$linkId = (int)($input['link_id'] ?? -1);
if ($linkId < 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Identifiant de lien invalide']);
    exit;
}

$href = trim((string)($input['href'] ?? ''));
if ($href === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'URL vide']);
    exit;
}

// 6. Validation de l'URL : schémas autorisés uniquement
//    - interne : chemin relatif du site (assets/..., images/..., page...)
//    - externe : https?://, mailto:, tel:
//    Interdits : javascript:, data:, file:...
$scheme = strtolower(parse_url($href, PHP_URL_SCHEME) ?? '');
if (preg_match('#^(javascript|data|file|vbscript)#i', $href)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Schéma d\'URL non autorisé']);
    exit;
}
if ($scheme !== '' && !in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Schéma d\'URL non autorisé']);
    exit;
}
// URL relative interne : pas de ".." (traversée de répertoire)
if ($scheme === '' && strpos($href, '..') !== false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Chemin non autorisé']);
    exit;
}

try {
    // 7. Récupérer le body de la page
    $stmt = $pdo->prepare("SELECT body FROM content WHERE slug = ?");
    $stmt->execute([$slug]);
    $body = $stmt->fetchColumn();
    if ($body === false || $body === null) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Page introuvable']);
        exit;
    }

    // 8. Remplacer le href du N-ième lien data-ie-link
    //    Le comptage suit le même ordre que le JS côté client (ordre du DOM).
    $count = 0;
    $found = false;
    $newBody = preg_replace_callback(
        '/(<a\b[^>]*\bdata-ie-link="[^"]*"[^>]*\bhref=")([^"]*)(")/i',
        function ($m) use (&$count, $linkId, $href, &$found) {
            if ($count++ === $linkId) {
                $found = true;
                $safe = htmlspecialchars($href, ENT_QUOTES, 'UTF-8');
                return $m[1] . $safe . $m[3];
            }
            return $m[0];
        },
        $body
    );

    if (!$found) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Lien introuvable dans la page']);
        exit;
    }

    // 9. Re-nettoyer le HTML modifié (protection XSS, même standard que inline_edit.php)
    $newBody = sanitize_body_html($newBody);

    // 10. Sauvegarde
    $stmt = $pdo->prepare("UPDATE content SET body = ?, updated_at = NOW() WHERE slug = ?");
    $stmt->execute([$newBody, $slug]);

    logAudit('inline_edit_link', "Lien #{$linkId} modifié sur la page '{$slug}' -> " . mb_substr($href, 0, 100));

    echo json_encode(['success' => true, 'message' => 'Lien mis à jour', 'href' => $href]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}
