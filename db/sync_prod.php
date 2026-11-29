<?php
/**
 * db/sync_prod.php — Génère un SQL de synchronisation pour le serveur de production.
 *
 * Exporte l'état actuel de la base locale (fatt) avec adaptation des chemins :
 *   - "/Hebergement/maokaa/" retiré (site à la racine du domaine)
 *   - hrefs absolus locaux -> chemins racine
 *
 * Inclut :
 *   - content (toutes les pages, avec data-ie-link, pages légales, etc.)
 *   - galeries + galerie_images (si les tables existent)
 *   - settings (hero, footer, réseaux sociaux)
 *
 * Usage : php db/sync_prod.php > db/sync_prod_YYYYMMDD.sql
 */

$pdo = new PDO('mysql:host=localhost;dbname=fatt;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

function sqlValue(PDO $pdo, $v): string
{
    if ($v === null) return 'NULL';
    return $pdo->quote((string)$v);
}

function convertPaths(string $text): string
{
    // Retirer le préfixe local de BASE_URL
    $text = str_replace('/Hebergement/maokaa/', '/', $text);
    return $text;
}

$out = [];
$out[] = "-- Synchronisation production - généré le " . date('Y-m-d H:i:s');
$out[] = "-- Base locale : fatt | Site de prod : à la racine du domaine";
$out[] = "-- Exécuter avec : mysql -u USER -p DBNAME --default-character-set=utf8mb4 < ce_fichier.sql";
$out[] = "SET NAMES utf8mb4;";
$out[] = "";

/* ---------- Table content ---------- */
$out[] = "-- ============================================================";
$out[] = "-- TABLE content (pages : avec data-ie-link, pages légales...)";
$out[] = "-- ============================================================";

$rows = $pdo->query("SELECT id, slug, title, subtitle, meta_title, meta_description, body, template, status, language, created_at, updated_at FROM content ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

$out[] = "DELETE FROM content; -- remplace toutes les pages (sauvegardez la base avant !)";
foreach ($rows as $row) {
    foreach ($row as $k => $v) {
        if (in_array($k, ['body', 'meta_title', 'meta_description', 'title', 'subtitle'])) {
            $row[$k] = convertPaths((string)$v);
        }
    }
    $out[] = sprintf(
        "INSERT INTO content (id, slug, title, subtitle, meta_title, meta_description, body, template, status, language, created_at, updated_at) VALUES (%d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s);",
        (int)$row['id'],
        sqlValue($pdo, $row['slug']),
        sqlValue($pdo, $row['title']),
        sqlValue($pdo, $row['subtitle']),
        sqlValue($pdo, $row['meta_title']),
        sqlValue($pdo, $row['meta_description']),
        sqlValue($pdo, $row['body']),
        sqlValue($pdo, $row['template']),
        sqlValue($pdo, $row['status']),
        sqlValue($pdo, $row['language']),
        sqlValue($pdo, $row['created_at']),
        sqlValue($pdo, $row['updated_at'])
    );
}
$out[] = "";

/* ---------- Tables galeries (si elles existent) ---------- */
$tables = $pdo->query("SHOW TABLES LIKE 'galerie%'")->fetchAll(PDO::FETCH_COLUMN);
if (in_array('galeries', $tables, true)) {
    $out[] = "-- ============================================================";
    $out[] = "-- TABLE galeries + galerie_images (module Galeries)";
    $out[] = "-- ============================================================";
    $out[] = "CREATE TABLE IF NOT EXISTS galeries (
  id int(11) NOT NULL AUTO_INCREMENT,
  legacy_id int(11) DEFAULT NULL,
  title varchar(255) NOT NULL,
  slug varchar(255) NOT NULL,
  cover_image varchar(500) DEFAULT NULL,
  position int(11) DEFAULT 0,
  active tinyint(1) DEFAULT 1,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  updated_at timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY slug (slug),
  KEY legacy_id (legacy_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    $out[] = "CREATE TABLE IF NOT EXISTS galerie_images (
  id int(11) NOT NULL AUTO_INCREMENT,
  galerie_id int(11) NOT NULL,
  image varchar(500) NOT NULL,
  position int(11) DEFAULT 0,
  PRIMARY KEY (id),
  KEY galerie_id (galerie_id),
  CONSTRAINT galerie_images_ibfk_1 FOREIGN KEY (galerie_id) REFERENCES galeries (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    $out[] = "DELETE FROM galerie_images; DELETE FROM galeries;";
    foreach ($pdo->query("SELECT * FROM galeries ORDER BY id") as $g) {
        $out[] = sprintf(
            "INSERT INTO galeries (id, legacy_id, title, slug, cover_image, position, active) VALUES (%d, %s, %s, %s, %s, %d, %d);",
            (int)$g['id'],
            $g['legacy_id'] === null ? 'NULL' : (int)$g['legacy_id'],
            sqlValue($pdo, $g['title']),
            sqlValue($pdo, $g['slug']),
            sqlValue($pdo, $g['cover_image']),
            (int)$g['position'],
            (int)$g['active']
        );
    }
    foreach ($pdo->query("SELECT * FROM galerie_images ORDER BY galerie_id, position, id") as $gi) {
        $out[] = sprintf(
            "INSERT INTO galerie_images (id, galerie_id, image, position) VALUES (%d, %d, %s, %d);",
            (int)$gi['id'],
            (int)$gi['galerie_id'],
            sqlValue($pdo, $gi['image']),
            (int)$gi['position']
        );
    }
    $out[] = "";
}

/* ---------- Settings FATT (sans toucher active_theme ni site_logo du serveur) ---------- */
$out[] = "-- ============================================================";
$out[] = "-- SETTINGS (hero, footer, réseaux sociaux, footer_columns)";
$out[] = "-- Note : active_theme et site_logo du serveur préservés";
$out[] = "-- ============================================================";
$fattKeys = ['fatt_hero_title', 'fatt_hero_subtitle', 'fatt_arabic_title',
             'footer_description', 'footer_address', 'footer_phone', 'footer_email', 'footer_copyright',
             'social_facebook', 'social_twitter', 'social_instagram', 'social_youtube'];
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
foreach ($fattKeys as $key) {
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    if ($val === false || $val === null || $val === '') continue; // ne pas écraser avec du vide
    $out[] = sprintf(
        "INSERT INTO settings (setting_key, setting_value) VALUES (%s, %s) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);",
        sqlValue($pdo, $key),
        sqlValue($pdo, convertPaths((string)$val))
    );
}

/* ---------- Module gallery ---------- */
$out[] = "";
$out[] = "-- Module Galeries activé";
$out[] = "INSERT INTO modules (slug, name, type, enabled, depends_on) VALUES ('gallery', 'Galeries', 'addon', 1, 'pages,media') ON DUPLICATE KEY UPDATE name = VALUES(name), enabled = 1;";

echo implode("\n", $out) . "\n";
