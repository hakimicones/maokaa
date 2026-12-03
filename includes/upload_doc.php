<?php
// includes/upload_doc.php — Upload d'un document PDF vers assets/docs/
// Utilisé par l'éditeur WYSIWYG des actualités (bouton "Insérer un document").
//
// POST multipart : csrf_token, file (PDF)
// Réponse JSON : { success, url, name, message }

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload.php';

header('Content-Type: application/json; charset=utf-8');

// 1. Admin requis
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

// 3. CSRF
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token CSRF invalide ou expiré']);
    exit;
}

// 4. Fichier présent
if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Aucun fichier reçu']);
    exit;
}

// 5. Upload PDF vers assets/docs/
$result = upload_pdf($_FILES['file'], __DIR__ . '/../assets/docs/', 'doc');

if (isset($result['error'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $result['error']]);
    exit;
}

$filename = $result['filename'];
$relPath  = 'assets/docs/' . $filename;
$url      = BASE_URL . $relPath;

logAudit('upload_doc', 'Document PDF ajouté : ' . $filename);

echo json_encode([
    'success' => true,
    'url'     => $url,
    'name'    => $filename,
    'message' => 'Document téléversé avec succès',
]);
