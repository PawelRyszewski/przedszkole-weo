-- Licznik prób logowania i próśb o reset hasła. Bez czytelnych adresów IP i loginów, wpisy starsze niż doba usuwa panel.
CREATE TABLE IF NOT EXISTS login_attempts (
    attempt_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempts INT NOT NULL DEFAULT 0,
    last_attempt_at DATETIME NOT NULL,
    blocked_until DATETIME DEFAULT NULL,
    PRIMARY KEY (attempt_key),
    KEY attempts_by_time (last_attempt_at)
) ENGINE=InnoDB;
SELECT 'Limit prób logowania jest gotowy.' AS wynik FROM DUAL;
