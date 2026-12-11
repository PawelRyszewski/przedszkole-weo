-- Kategoria biblioteki dla zdjęć galerii. Zachowuje przypisania wykonane w panelu.
START TRANSACTION;

INSERT INTO media_categories (name, system_key) VALUES ('Galerie', 'galleries')
ON DUPLICATE KEY UPDATE system_key = COALESCE(system_key, VALUES(system_key));

-- INSERT ... ON DUPLICATE KEY UPDATE blokuje wiersz kategorii do COMMIT.
-- SET chroni przypisania przed dopisywaniem LIMIT przez phpMyAdmin.
SET @galleries_category = (SELECT id FROM media_categories WHERE system_key = 'galleries');
SET @galleries_applied = (SELECT COUNT(*) FROM settings WHERE setting_key = 'migration_20261211_galerie');

INSERT IGNORE INTO media_assignments (image_id, category_id)
SELECT i.id, @galleries_category
FROM images i JOIN pages p ON p.id = i.id_gallery
WHERE @galleries_applied = 0 AND @galleries_category IS NOT NULL
  AND p.type = 'gallery' AND p.url = 'biblioteka-mediow'
  AND i.name LIKE 'import/images/galeria/%';

INSERT IGNORE INTO settings (setting_key, value)
SELECT 'migration_20261211_galerie', '1' FROM DUAL WHERE @galleries_category IS NOT NULL;

COMMIT;

SELECT CASE WHEN @galleries_category IS NULL THEN 'Kolizja kategorii Galerie'
    WHEN @galleries_applied > 0 THEN 'Galerie: aktualizacja już wykonana'
    ELSE 'Galerie: kategoria jest gotowa' END AS wynik FROM DUAL;
