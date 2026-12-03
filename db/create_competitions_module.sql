-- Module Compétitions — table + données de la saison 2025-2026
-- Exécuter avec : mysql -u USER -p DBNAME --default-character-set=utf8mb4 < ce_fichier.sql

SET NAMES utf8mb4;

-- ============================================================
-- 1. TABLE competitions
-- ============================================================

CREATE TABLE IF NOT EXISTS `competitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'draft',
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `type` (`type`),
  KEY `date_debut` (`date_debut`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 2. MODULE enregistré
-- ============================================================

INSERT INTO modules (slug, name, type, enabled, depends_on) VALUES
('competitions', 'Compétitions', 'addon', 1, 'pages,media')
ON DUPLICATE KEY UPDATE name = VALUES(name), enabled = 1;

-- ============================================================
-- 3. DONNÉES de la saison 2025-2026 (source : pages actuelles)
-- ============================================================

INSERT INTO competitions (title, slug, excerpt, type, lieu, date_debut, date_fin, status) VALUES
('1er Open Fédéral jeunes U9-U12-U15-U19', '1er-open-federal-jeunes-u9-u12-u15-u19',
 'Premier Open Fédéral de la saison réservé aux catégories jeunes U9 à U19.',
 'Open Fédéral', 'Alger', '2026-10-16', '2026-10-17', 'published'),

('1er Tour Critérium National Individuel', '1er-tour-criterium-national-individuel',
 'Premier tour du Critérium National Individuel toutes catégories.',
 'Critérium National', 'Alger', '2026-10-30', '2026-10-31', 'published'),

('1er tour championnat national par équipes D1 et D2', '1er-tour-championnat-national-equipes-d1-d2',
 'Premier tour du championnat national par équipes D1 et D2, dames et messieurs.',
 'Championnat par équipes', 'Alger', '2026-12-18', '2026-12-19', 'published'),

('2ème Open Fédéral jeunes U9-U12-U15-U19', '2eme-open-federal-jeunes-u9-u12-u15-u19',
 'Deuxième Open Fédéral de la saison pour les catégories jeunes.',
 'Open Fédéral', 'Alger', '2026-12-25', '2026-12-26', 'published')
ON DUPLICATE KEY UPDATE title = VALUES(title), date_debut = VALUES(date_debut);
