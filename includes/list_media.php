<?php
// includes/list_media.php — Liste les documents (PDF) et images disponibles
// pour le sélecteur de liens inline (boutons TÉLÉCHARGER).
// Scanne : assets/docs/ (nouveaux fichiers), assets/images/ (+ medias importés de l'ancien site)

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(403);
    echo json_encode(['files' => []]);
    exit;
}

$type = $_GET['type'] ?? 'all'; // all | pdf

$roots = [
    'assets/docs'    => 'assets/docs/',
    'assets/images'  => 'assets/images/',
];

$extensions = [
    'pdf'   => 'pdf',
    'image' => 'jpg|jpeg|png|gif|svg|webp',
    'doc'   => 'doc|docx|xls|xlsx|rtf|jpg|jpeg|png',
];

$pattern = '/\.(' . $extensions['pdf'] . '|' . $extensions['doc'] . '|' . $extensions['image'] . ')$/i';

$files = [];

foreach ($roots as $key => $rel) {
    $absDir = __DIR__ . '/../' . $key;
    if (!is_dir($absDir)) continue;

    $rii = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($absDir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::LEAVES_ONLY,
        10 // ignorer les liens symboliques
    );

    foreach ($rii as $file) {
        if (!$file->isFile()) continue;
        if (!preg_match($pattern, $file->getFilename())) continue;

        $relPath = $rel . str_replace('\\', '/', substr($file->getPathname(), strlen($absDir) + 1));
        $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
        $kind = ($ext === 'pdf') ? 'pdf' : (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'rtf']) ? 'doc' : 'image');

        if ($type !== 'all' && $type !== $kind && $type !== 'image') continue;
        if ($type === 'pdf' && $kind !== 'pdf') continue;

        $files[] = [
            'url'   => BASE_URL . $relPath,
            'path'  => $relPath,
            'name'  => $file->getFilename(),
            'kind'  => $kind,
            'size'  => $file->getSize(),
            'mtime' => $file->getMTime(),
        ];
    }
}

// Tri : plus récents d'abord
usort($files, function ($a, $b) { return $b['mtime'] - $a['mtime']; });

// Limiter le volume (les dossiers legacy sont volumineux)
$files = array_slice($files, 0, 500);

echo json_encode(['files' => $files]);
