-- Settings hero + meta de la page home (id=1)
-- Encodage : UTF-8 (le -e en CLI Windows corrompait les accents)

INSERT INTO settings (setting_key, setting_value) VALUES
('fatt_hero_title', 'Fédération Algérienne de Tennis de Table'),
('fatt_hero_subtitle', 'Promotion et développement du tennis de table en Algérie — de la formation des jeunes à l''élite internationale.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

UPDATE content SET
  meta_title = 'Fédération Algérienne de Tennis de Table — FATT',
  meta_description = 'Site officiel de la Fédération Algérienne de Tennis de Table : actualités, compétitions, galeries, ligues et contact.',
  updated_at = NOW()
WHERE id = 1;
