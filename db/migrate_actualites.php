<?php
/**
 * Migration : actualites_legacy -> actualites (CMS Maokaa)
 * Nettoie le HTML Word (métadonnées MS Office, styles inline, balises <font>)
 * et transforme les champs legacy vers la structure du module News du CMS.
 *
 * Usage : php db/migrate_actualites.php [--dry-run]
 */

$pdo = new PDO('mysql:host=localhost;dbname=fatt;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$dryRun = in_array('--dry-run', $argv ?? [], true);

/**
 * Nettoie le HTML pollué par Word/MS Office :
 * - supprime les commentaires conditionnels IE, blocs <xml>, <style>, <link>, <meta>
 * - supprime les balises <font> (désenveloppe le contenu)
 * - nettoie les styles inline inutiles
 */
function clean_html(string $html): string
{
    // Décoder les entités pour travailler sur du texte uniforme
    $html = str_replace("\r\n", "\n", $html);

    // Supprimer les commentaires conditionnels IE (<!--[if ...]> ... <![endif]-->)
    $html = preg_replace('/<!--\[if\b.*?<!\[endif\]-->/is', '', $html);
    // Supprimer les blocs <xml>...</xml> et <style>...</style> (métadonnées Word)
    $html = preg_replace('/<xml\b[^>]*>.*?<\/xml>/is', '', $html);
    $html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $html);
    $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html);
    // Supprimer les balises meta et link isolées (collées par Word)
    $html = preg_replace('/<meta\b[^>]*\/?>/i', '', $html);
    $html = preg_replace('/<link\b[^>]*\/?>/i', '', $html);

    // Désenvelopper les <font> (remplacer par <span> sans style)
    $html = preg_replace('/<font\s+face="[^"]*"[^>]*>/i', '<span>', $html);
    $html = preg_replace('/<\/font>/i', '</span>', $html);

    // Supprimer les styles inline hérités de Word (Calibri etc.) mais garder text-align, color
    $html = preg_replace_callback('/\sstyle="([^"]*)"/i', function ($m) {
        $keep = [];
        $declarations = explode(';', $m[1]);
        foreach ($declarations as $decl) {
            $pair = explode(':', $decl, 2);
            $prop = strtolower(trim($pair[0] ?? ''));
            if (in_array($prop, ['text-align', 'color'], true)) {
                $keep[] = trim($decl);
            }
        }
        return empty($keep) ? '' : ' style="' . htmlspecialchars(implode(';', $keep), ENT_QUOTES) . '"';
    }, $html);

    // Nettoyer les espaces multiples et lignes vides excessives
    $html = preg_replace('/\n{3,}/', "\n\n", $html);
    $html = trim($html);

    // Si le contenu restant est vide ou ne contient que des entités blanches, retourner le resume
    if ($html === '' || preg_match('/^(&nbsp;|\s|<\/?p>|<\/?span>)*$/', $html)) {
        return '';
    }
    return $html;
}

/**
 * Génère un slug unique à partir du titre + id legacy.
 */
function make_slug(string $title, int $legacyId): string
{
    $slug = strtolower(trim($title));
    // Translittération manuelle (iconv sur Windows ne gère pas bien les accents)
    $translit = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
        'ç' => 'c',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ñ' => 'n',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ý' => 'y', 'ÿ' => 'y',
        "\u{2019}" => '', "\u{2018}" => '', "\u{2013}" => '-', "\u{2014}" => '-',
    ];
    $slug = strtr($slug, $translit);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'actualite';
    }
    return $slug . '-' . $legacyId; // suffixe id legacy pour unicité
}

// Statistiques
$stats = ['inserted' => 0, 'skipped' => 0, 'errors' => 0];

$stmt = $pdo->query('SELECT * FROM actualites_legacy ORDER BY actualites_key');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Migration de " . count($rows) . " actualités legacy\n" . ($dryRun ? "MODE DRY-RUN (aucune écriture)\n" : "");

$insert = $pdo->prepare(
    'INSERT INTO actualites (title, slug, content, excerpt, published_at, status, author_id, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
);

foreach ($rows as $row) {
    $legacyId = (int)$row['actualites_key'];
    $title = trim((string)$row['titre']);
    $resume = trim((string)$row['resume']);
    $description = (string)$row['description'];
    $signature = trim((string)$row['signature']);
    $dateDebut = (string)$row['date_debut'];

    if ($title === '') {
        $stats['skipped']++;
        echo "  [SKIP] id $legacyId : titre vide\n";
        continue;
    }

    // Nettoyage du HTML
    $content = clean_html($description);
    // Fallback : si le contenu nettoyé est vide, utiliser le resume
    if ($content === '') {
        $content = '<p>' . htmlspecialchars($resume, ENT_QUOTES, 'UTF-8') . '</p>';
    }

    // Excerpt : le resume, tronqué à 500 caractères
    $excerpt = mb_substr($resume, 0, 497);
    if (mb_strlen($resume) > 497) {
        $excerpt .= '...';
    }

    // Date : date_debut si valide, sinon created_at par défaut (NOW)
    $publishedAt = null;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut) && $dateDebut !== '0000-00-00' && $dateDebut[0] !== '0') {
        $publishedAt = $dateDebut . ' 09:00:00';
    }

    // Status : le CMS attend published|draft ; les actus affichées sur l'ancien site
    // (status legacy 0 = affichée sur l'ancien CMS) -> on publie tout
    $status = 'published';
    $authorId = 1; // admin

    $slug = make_slug($title, $legacyId);

    if ($dryRun) {
        echo "  [DRY] id $legacyId : \"$title\" -> slug \"$slug\" (" . mb_strlen($content) . " chars contenu)\n";
        $stats['inserted']++;
        continue;
    }

    try {
        $insert->execute([
            $title,
            $slug,
            $content,
            $excerpt,
            $publishedAt,
            $status,
            $authorId,
            $publishedAt ?? date('Y-m-d H:i:s'),
        ]);
        $stats['inserted']++;
    } catch (PDOException $e) {
        $stats['errors']++;
        echo "  [ERREUR] id $legacyId : " . $e->getMessage() . "\n";
    }
}

echo "\nTerminé : {$stats['inserted']} insérées, {$stats['skipped']} ignorées, {$stats['errors']} erreurs\n";
