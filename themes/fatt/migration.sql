-- Migration FATT Theme - Menus et Pages
-- Exécuter ce fichier après l'activation du thème

-- ============================================
-- 1. PARAMÈTRES DU SITE (settings)
-- ============================================

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Fédération Algérienne de Tennis de Table'),
('site_name_color', '#2c3e50'),
('site_name_color_accent', '#96bf11'),
('site_name_font_family', 'Nunito, sans-serif'),
('site_name_bold', '1'),
('site_name_italic', '0'),
('site_name_underline', '0'),
('site_name_html', '<span>Fédération</span> <span style="color:#96bf11;">Algérienne</span> <span>de Tennis de Table</span>')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ============================================
-- 2. CRÉATION DU MENU PRINCIPAL
-- ============================================

-- Créer le menu 'main' s'il n'existe pas
INSERT INTO menus (name, label, description) VALUES ('main', 'Menu Principal', 'Menu de navigation principal du site FATT')
ON DUPLICATE KEY UPDATE label = VALUES(label);

-- Récupérer l'ID du menu (à utiliser pour les items)
SET @menu_id = (SELECT id FROM menus WHERE name = 'main' LIMIT 1);

-- ============================================
-- 3. ITEMS DU MENU - NIVEAU 1
-- ============================================

-- Accueil
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Accueil', '/', 'fas fa-home', 1, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Ligues et Régions (avec dropdown)
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Ligues et Régions', '#', 'fas fa-map-marker-alt', 2, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);
SET @parent_ligues = LAST_INSERT_ID();

-- La FATT (avec dropdown)
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'La FATT', '#', 'fas fa-building', 3, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);
SET @parent_fatt = LAST_INSERT_ID();

-- Compétitions (avec dropdown)
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Compétitions', '#', 'fas fa-trophy', 4, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);
SET @parent_competitions = LAST_INSERT_ID();

-- Actualités
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Actualités', '/actualites', 'fas fa-newspaper', 5, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Galerie
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Galerie', '/galerie', 'fas fa-images', 6, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Contact
INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Contact', '/contact', 'fas fa-envelope', 7, NULL, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- ============================================
-- 4. SOUS-MENUS - Ligues et Régions
-- ============================================

INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Ligue d''Alger', '/ligue/alger', 'fas fa-map-pin', 1, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue d''Oran', '/ligue/oran', 'fas fa-map-pin', 2, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue de Constantine', '/ligue/constantine', 'fas fa-map-pin', 3, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue d''Annaba', '/ligue/annaba', 'fas fa-map-pin', 4, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue de Blida', '/ligue/blida', 'fas fa-map-pin', 5, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue de Sétif', '/ligue/setif', 'fas fa-map-pin', 6, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue de Tizi Ouzou', '/ligue/tizi-ouzou', 'fas fa-map-pin', 7, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Ligue de Béjaïa', '/ligue/bejaia', 'fas fa-map-pin', 8, @parent_ligues, '{"icon": true}', 1),
(@menu_id, 'Toutes les ligues', '/ligues', 'fas fa-list', 9, @parent_ligues, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- ============================================
-- 5. SOUS-MENUS - La FATT
-- ============================================

INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Présentation', '/fatt-presentation', 'fas fa-info-circle', 1, @parent_fatt, '{"icon": true}', 1),
(@menu_id, 'Bureau Exécutif', '/fatt-bureau', 'fas fa-users', 2, @parent_fatt, '{"icon": true}', 1),
(@menu_id, 'Palmarès', '/fatt-palmares', 'fas fa-medal', 3, @parent_fatt, '{"icon": true}', 1),
(@menu_id, 'Encadrement Technique', '/fatt-encadrement', 'fas fa-chalkboard-teacher', 4, @parent_fatt, '{"icon": true}', 1),
(@menu_id, 'Direction Technique Nationale', '/dtn', 'fas fa-sitemap', 5, @parent_fatt, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- ============================================
-- 6. SOUS-MENUS - Compétitions
-- ============================================

INSERT INTO menu_items (menu_id, title, url, icon, position, parent_id, params, active) VALUES
(@menu_id, 'Championnat National', '/competitions/championnat-national', 'fas fa-trophy', 1, @parent_competitions, '{"icon": true}', 1),
(@menu_id, 'Championnat Régional', '/competitions/championnat-regional', 'fas fa-map-marked-alt', 2, @parent_competitions, '{"icon": true}', 1),
(@menu_id, 'Coupe d''Algérie', '/competitions/coupe-algerie', 'fas fa-award', 3, @parent_competitions, '{"icon": true}', 1),
(@menu_id, 'Compétitions Internationales', '/competitions/internationales', 'fas fa-globe', 4, @parent_competitions, '{"icon": true}', 1),
(@menu_id, 'Calendrier', '/competitions/calendrier', 'fas fa-calendar-alt', 5, @parent_competitions, '{"icon": true}', 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- ============================================
-- 7. CONTENU DU SITE (table content)
-- ============================================

-- Page d'accueil
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Fédération Algérienne de Tennis de Table', 'home', '', 'Fédération Algérienne de Tennis de Table - FATT', 'Site officiel de la Fédération Algérienne de Tennis de Table. Promotion et développement du tennis de table en Algérie.', 'home', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Actualités
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Actualités', 'actualites', '<p>Les dernières actualités de la Fédération Algérienne de Tennis de Table.</p>', 'Actualités - FATT', 'Suivez les dernières actualités et événements de la FATT.', 'news', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Contact
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Contact', 'contact', '', 'Contact - FATT', 'Contactez la Fédération Algérienne de Tennis de Table.', 'contact', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Présentation
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Présentation', 'fatt-presentation', '<h2>Notre Histoire</h2><p>La Fédération Algérienne de Tennis de Table (FATT) est l''organisme chargé de promouvoir et de développer le tennis de table à travers le territoire national.</p><p>La FATT a pour mission de structurer, coordonner et développer l''activité du tennis de table en Algérie, d''organiser les compétitions nationales et de représenter l''Algérie dans les compétitions internationales.</p>', 'Présentation - FATT', 'Découvrez l''histoire et la mission de la Fédération Algérienne de Tennis de Table.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Bureau Exécutif
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Bureau Exécutif', 'fatt-bureau', '<h2>L''Équipe Directrice</h2><p>Le bureau exécutif de la FATT est composé de membres élus qui œuvrent pour le développement du tennis de table en Algérie.</p>', 'Bureau Exécutif - FATT', 'Découvrez les membres du bureau exécutif de la FATT.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Palmarès
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Palmarès National et International', 'fatt-palmares', '<h2>Nos Réalisations</h2><p>La FATT et ses joueurs ont obtenu de nombreux succès aux niveaux national et international.</p>', 'Palmarès - FATT', 'Découvrez le palmarès de la Fédération Algérienne de Tennis de Table.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Encadrement Technique
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Encadrement Technique', 'fatt-encadrement', '<h2>Notre Staff</h2><p>L''équipe technique de la FATT est composée d''entraîneurs qualifiés et d''arbitres certifiés qui encadrent les joueurs et les compétitions.</p>', 'Encadrement Technique - FATT', 'Découvrez l''encadrement technique de la FATT.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page DTN
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Direction Technique Nationale', 'dtn', '<h2>D.T.N</h2><p>La Direction Technique Nationale est chargée de la formation et du développement des talents du tennis de table algérien.</p>', 'Direction Technique Nationale - FATT', 'Découvrez la Direction Technique Nationale de la FATT.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- Page Galerie
INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Galerie', 'galerie', '<h2>Photos et Vidéos</h2><p>Découvrez les moments forts du tennis de table algérien à travers notre galerie photos et vidéos.</p>', 'Galerie - FATT', 'Galerie photos et vidéos de la Fédération Algérienne de Tennis de Table.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- ============================================
-- 8. PAGES LIGUES (optionnel - peuvent être créées via l'admin)
-- ============================================

INSERT INTO content (title, slug, body, meta_title, meta_description, template, status, language) VALUES
('Ligue d''Alger', 'ligue-alger', '<p>Information sur la Ligue de Tennis de Table d''Alger.</p>', 'Ligue d''Alger - FATT', 'Ligue de Tennis de Table d''Alger.', 'page', 'published', 'fr'),
('Ligue d''Oran', 'ligue-oran', '<p>Information sur la Ligue de Tennis de Table d''Oran.</p>', 'Ligue d''Oran - FATT', 'Ligue de Tennis de Table d''Oran.', 'page', 'published', 'fr'),
('Ligue de Constantine', 'ligue-constantine', '<p>Information sur la Ligue de Tennis de Table de Constantine.</p>', 'Ligue de Constantine - FATT', 'Ligue de Tennis de Table de Constantine.', 'page', 'published', 'fr')
ON DUPLICATE KEY UPDATE title = VALUES(title), updated_at = NOW();

-- ============================================
-- 9. SETTINGS FOOTER ET RÉSEAUX SOCIAUX
-- ============================================

INSERT INTO settings (setting_key, setting_value) VALUES
('footer_description', 'Promouvoir et développer le tennis de table à travers le territoire national.'),
('footer_address', 'Complexe sportif olympique, Alger, Algérie'),
('footer_phone', '+213 21 123 45 67'),
('footer_email', 'info@fatt.dz'),
('footer_copyright', 'FATT - Fédération Algérienne de Tennis de Table. Tous droits réservés.'),
('footer_columns', '[{"title":"La FATT","links":[{"label":"Présentation","url":"fatt-presentation"},{"label":"Bureau Exécutif","url":"fatt-bureau"},{"label":"Palmarès","url":"fatt-palmares"},{"label":"D.T.N","url":"dtn"}]},{"title":"Compétitions","links":[{"label":"Championnat National","url":"competitions/championnat-national"},{"label":"Coupe d''Algérie","url":"competitions/coupe-algerie"},{"label":"Calendrier","url":"competitions/calendrier"},{"label":"Résultats","url":"competitions/resultats"}]}]'),
('social_facebook', 'https://facebook.com/fatt.algerie'),
('social_twitter', 'https://twitter.com/fatt_algerie'),
('social_instagram', 'https://instagram.com/fatt_algerie'),
('social_youtube', 'https://youtube.com/fattalgerie')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ============================================
-- FIN DE LA MIGRATION
-- ============================================
