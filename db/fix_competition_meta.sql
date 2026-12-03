-- Correction des accents corrompus sur les titres/meta des pages
UPDATE content SET title = 'Compétitions' WHERE id = 21;
UPDATE content SET meta_title = 'Compétitions - FATT' WHERE id = 21;
