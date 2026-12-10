-- Grupy służą do porządkowania podstron w panelu.
CREATE TABLE IF NOT EXISTS page_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS page_group_assignments (
    page_id INT PRIMARY KEY,
    group_id INT NOT NULL,
    KEY pages_by_group (group_id, page_id),
    FOREIGN KEY (page_id) REFERENCES pages (id) ON DELETE CASCADE,
    FOREIGN KEY (group_id) REFERENCES page_groups (id) ON DELETE CASCADE
) ENGINE=InnoDB;
