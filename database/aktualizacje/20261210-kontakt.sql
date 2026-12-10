-- Przed importem wyeksportuj kopię bazy. Migracja uzupełnia tylko nowy klucz.
SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO settings (setting_key, value) VALUES
    ('mobile_phone', '502 02 04 06'),
    ('migration_20261210_contact_mobile', '1')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);
COMMIT;
SELECT setting_key, value FROM settings WHERE setting_key = 'mobile_phone';
