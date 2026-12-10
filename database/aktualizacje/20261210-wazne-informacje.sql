-- Opcje wyglądu kart. Dotychczasowe karty zachowują domyślny wygląd.
CREATE TABLE IF NOT EXISTS home_notice_styles (
    notice_id INT PRIMARY KEY,
    icon VARCHAR(32) NOT NULL,
    layout VARCHAR(16) NOT NULL,
    FOREIGN KEY (notice_id) REFERENCES home_notices (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
