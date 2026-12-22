-- Opcjonalne terminy widoczności kart w istniejącej tabeli.
SET NAMES utf8mb4;
SET @notice_dates_lock_name = CONCAT('kubus-notice-dates-', MD5(DATABASE()));
SET @notice_dates_locked = COALESCE(GET_LOCK(@notice_dates_lock_name, 10), 0);
SET @notice_dates_table = (SELECT COUNT(*) FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'home_notices' AND TABLE_TYPE = 'BASE TABLE');
SET @notice_dates_columns = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'home_notices' AND COLUMN_NAME IN ('visible_from', 'visible_to'));
SET @notice_dates_valid = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'home_notices' AND COLUMN_NAME IN ('visible_from', 'visible_to')
        AND DATA_TYPE = 'date' AND IS_NULLABLE = 'YES' AND COALESCE(COLUMN_DEFAULT, 'NULL') = 'NULL');

-- Sprawdź schemat przed DDL i dodaj tylko brakujące kolumny.
SET @notice_dates_ddl = CASE
    WHEN @notice_dates_locked <> 1 OR @notice_dates_table <> 1 OR @notice_dates_columns <> @notice_dates_valid THEN 'DO 0'
    WHEN @notice_dates_columns = 0 THEN 'ALTER TABLE home_notices ADD COLUMN visible_from DATE DEFAULT NULL, ADD COLUMN visible_to DATE DEFAULT NULL'
    WHEN @notice_dates_columns = 2 THEN 'DO 0'
    WHEN (SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'home_notices' AND COLUMN_NAME = 'visible_from') = 1
        THEN 'ALTER TABLE home_notices ADD COLUMN visible_to DATE DEFAULT NULL'
    ELSE 'ALTER TABLE home_notices ADD COLUMN visible_from DATE DEFAULT NULL'
END;
PREPARE notice_dates_stmt FROM @notice_dates_ddl;
EXECUTE notice_dates_stmt;
DEALLOCATE PREPARE notice_dates_stmt;

SET @notice_dates_applied = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'home_notices' AND COLUMN_NAME IN ('visible_from', 'visible_to')
        AND DATA_TYPE = 'date' AND IS_NULLABLE = 'YES' AND COALESCE(COLUMN_DEFAULT, 'NULL') = 'NULL');
INSERT INTO settings (setting_key, value)
SELECT 'migration_20261222_notice_dates', '1' FROM DUAL
WHERE @notice_dates_locked = 1 AND @notice_dates_applied = 2
    AND NOT EXISTS (SELECT 1 FROM settings WHERE setting_key = 'migration_20261222_notice_dates');

SET @notice_dates_released = IF(@notice_dates_locked = 1, RELEASE_LOCK(@notice_dates_lock_name), NULL);
SELECT CASE WHEN @notice_dates_locked <> 1 THEN 'Pominięto aktualizację. Inny import nadal trwa.'
    WHEN @notice_dates_table <> 1 THEN 'Pominięto aktualizację. Brak tabeli home_notices.'
    WHEN @notice_dates_applied <> 2 THEN 'Pominięto aktualizację. Istniejące pola dat mają niezgodną definicję.'
    WHEN @notice_dates_columns = 2 THEN 'Daty widoczności kart są już dostępne.'
    ELSE 'Dodano daty widoczności kart.' END AS wynik FROM DUAL;
