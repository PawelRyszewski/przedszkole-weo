-- Dodaj kartę „Dni Otwarte” przed istniejącą kartą fotografa.
SET NAMES utf8mb4;
START TRANSACTION;

-- Blokada karty fotografa szereguje równoległe importy tej aktualizacji.
SET @open_days_anchor = (SELECT id FROM home_notices WHERE block_key = 'photographer' FOR UPDATE);
SET @open_days_position = (SELECT sort_order FROM home_notices WHERE id = @open_days_anchor FOR UPDATE);
SET @open_days_done = (SELECT COUNT(*) FROM settings WHERE setting_key = 'migration_20261222_dni_otwarte');
SET @open_days_existing = (SELECT COUNT(*) FROM home_notices WHERE block_key = 'open-days' OR title = 'Dni Otwarte' FOR UPDATE);
SET @open_days_max_order = (SELECT MAX(sort_order) FROM home_notices);
SET @open_days_apply = @open_days_done = 0 AND @open_days_existing = 0
    AND @open_days_anchor IS NOT NULL AND @open_days_max_order < 2147483647;

UPDATE home_notices
SET sort_order = sort_order + 1
WHERE @open_days_apply = 1 AND (sort_order > @open_days_position
    OR (sort_order = @open_days_position AND id >= @open_days_anchor));

INSERT INTO home_notices (block_key, title, content, icon, sort_order, is_visible)
SELECT 'open-days', 'Dni Otwarte',
    '<p>Dni otwarte to okazja, by razem z dzieckiem zobaczyć przedszkole, poznać nauczycieli i zapytać o adaptację oraz zapisy.</p><p>W sprawie najbliższego terminu i szczegółów wizyty <a href="/kontakt">skontaktuj się z przedszkolem</a>.</p>',
    'calendar', @open_days_position, 1
FROM DUAL WHERE @open_days_apply = 1;
SET @open_days_inserted = ROW_COUNT();

INSERT INTO settings (setting_key, value)
SELECT 'migration_20261222_dni_otwarte', '1' FROM DUAL WHERE @open_days_inserted = 1;

COMMIT;

SELECT CASE WHEN @open_days_inserted = 1 THEN 'Dodano kartę „Dni Otwarte” przed kartą fotografa.'
    WHEN @open_days_done > 0 THEN 'Aktualizacja była już wykonana.'
    WHEN @open_days_existing > 0 THEN 'Pominięto aktualizację. Karta „Dni Otwarte” już istnieje.'
    WHEN @open_days_anchor IS NULL THEN 'Pominięto aktualizację. Brak oryginalnej karty fotografa.'
    ELSE 'Pominięto aktualizację. Brak miejsca w kolejności kart.' END AS wynik FROM DUAL;
