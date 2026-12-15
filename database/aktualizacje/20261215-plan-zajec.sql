-- Uzupełnienie nazwy wydawnictwa z planu zajęć 2026/2027.
START TRANSACTION;

SET @plan_done = (SELECT COUNT(*) FROM settings WHERE setting_key = 'migration_20261215_plan_zajec');
UPDATE pages
SET content = REPLACE(content, 'wydawnictwa Mac.', 'wydawnictw WSiP oraz Mac.')
WHERE id = 1168 AND public_path = '/oferta-edukacyjna/plan-zajec/'
  AND @plan_done = 0
  AND SHA2(CAST(content AS BINARY), 256) = '9e12e201bd6639207a8d03ae48bab7fbd8429503cd3e4fc9a0c9968964d583aa';
SET @plan_updated = ROW_COUNT();

INSERT INTO settings (setting_key, value)
SELECT 'migration_20261215_plan_zajec', '1' FROM DUAL WHERE @plan_updated = 1;

COMMIT;

SELECT CASE WHEN @plan_updated = 1 THEN 'Plan zajęć zaktualizowany'
    WHEN @plan_done > 0 THEN 'Aktualizacja planu była już wykonana'
    ELSE 'Pominięto plan zajęć. Sprawdź treść podstrony w panelu.' END AS wynik FROM DUAL;
