-- Dzienne liczniki odsłon, bez zapisywania danych odwiedzających.
CREATE TABLE IF NOT EXISTS page_views_daily (
    day DATE NOT NULL,
    page_id INT NOT NULL,
    view_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (day, page_id),
    FOREIGN KEY (page_id) REFERENCES pages (id) ON DELETE CASCADE
) ENGINE=InnoDB;
