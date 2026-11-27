<?php
/**
 * Migration galerie : docs/site-2026/galerie/view/id/*.html -> tables galeries + galerie_images
 * - Extrait le titre (h1 de la section section-title) et toutes les images (uploads/medias/...)
 * - Vérifie l'existence physique du fichier dans images/medias/
 * - Remplace le préfixe "uploads/medias/" par "images/medias/" (chemin du nouveau CMS)
 *
 * Usage : php db/migrate_galeries.php [--dry-run]
 */

$root = dirname(__DIR__); // racine maokaa
$dryRun = in_array('--dry-run', $argv ?? [], true);

$pdo = new PDO('mysql:host=localhost;dbname=fatt;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$viewDir = $root . '/docs/site-2026/galerie/view/id';
if (!is_dir($viewDir)) {
    fwrite(STDERR, "Dossier introuvable : $viewDir\n");
    exit(1);
}

/** Translittération pour slug (mêmes règles que migrate_actualites.php) */
function make_slug(string $title, int $legacyId): string
{
    $slug = strtolower(trim($title));
    $translit = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a',
        'ç' => 'c',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        "\u{2019}" => '', "\u{2018}" => '', "\u{2013}" => '-', "\u{2014}" => '-',
    ];
    $slug = strtr($slug, $translit);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'galeries';
    }
    return $slug . '-g' . $legacyId;
}

$stats = ['albums' => 0, 'images' => 0, 'files_missing' => 0, 'skipped' => 0];

$insertAlbum = $pdo->prepare(
    'INSERT INTO galeries (legacy_id, title, slug, cover_image, position, active) VALUES (?, ?, ?, ?, ?, 1)'
);
$insertImage = $pdo->prepare(
    'INSERT INTO galerie_images (galerie_id, image, position) VALUES (?, ?, ?)'
);

$files = glob($viewDir . '/*.html');
sort($files, SORT_NATURAL);
$position = 0;

foreach ($files as $file) {
    $legacyId = (int)basename($file, '.html');
    $html = file_get_contents($file);

    // Titre : h1 dans la section section-title
    $title = '';
    if (preg_match('/section-title[^>]*>.*?<h1>([^<]*)<\/h1>/is', $html, $m)) {
        $title = trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    if ($title === '' || $title === 's') {
        $stats['skipped']++;
        echo "  [SKIP] legacy id $legacyId : titre vide\n";
        continue;
    }

    // Images : toutes les occurrences uploads/medias/... (dédupliquées, ordre préservé)
    // Note : les noms de fichiers peuvent contenir des parenthèses -> on capture
    // jusqu'au premier guillemet/apostrophe/espace de fin d'attribut HTML
    $images = [];
    if (preg_match_all('/uploads\/medias\/[^"\'\s<>()]+(?:\([^)"\']*\))?[^"\'\s<>]*/u', $html, $m2)) {
        foreach ($m2[0] as $raw) {
            $raw = rtrim($raw, '.,;'); // ponctuation résiduelle de fin de phrase
            $decoded = rawurldecode($raw);
            if (!in_array($decoded, $images, true)) {
                $images[] = $decoded;
            }
        }
    }

    // Vérifier l'existence des fichiers et filtrer
    $valid = [];
    foreach ($images as $img) {
        $rel = 'images/medias/' . str_replace('uploads/medias/', '', $img);
        if (is_file($root . '/' . $rel)) {
            $valid[] = $rel;
        } else {
            $stats['files_missing']++;
            if ($dryRun) echo "    [MANQUANT] $rel\n";
        }
    }

    $cover = $valid[0] ?? null;
    $position++;
    $slug = make_slug($title, $legacyId);

    echo "  id $legacyId : \"$title\" -> " . count($valid) . " images valides"
        . (count($valid) !== count($images) ? ' (' . (count($images) - count($valid)) . ' manquantes)' : '')
        . "\n";

    if ($dryRun) {
        $stats['albums']++;
        $stats['images'] += count($valid);
        continue;
    }

    try {
        $insertAlbum->execute([$legacyId, $title, $slug, $cover, $position]);
        $albumId = (int)$pdo->lastInsertId();
        $stats['albums']++;

        $imgPos = 0;
        foreach ($valid as $rel) {
            $insertImage->execute([$albumId, $rel, ++$imgPos]);
            $stats['images']++;
        }
    } catch (PDOException $e) {
        echo "  [ERREUR] id $legacyId : " . $e->getMessage() . "\n";
    }
}

echo "\nTerminé : {$stats['albums']} albums, {$stats['images']} images, {$stats['files_missing']} fichiers manquants, {$stats['skipped']} ignorés\n";
