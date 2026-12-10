<?php

/** One-time migration from the source CMS table names to generic identifiers. */
class CmsSchema
{
    public const VERSION = '20261110-generic-cms-tables';
    public const TABLE_RENAMES = [
        'pretzel_settings' => 'settings',
        'pretzel_menu' => 'menu_items',
        'pretzel_faq' => 'faq_entries',
        'pretzel_events' => 'events',
        'pretzel_views' => 'page_views',
        'pretzel_migrations' => 'schema_migrations',
        'pretzel_content_backup' => 'content_backups',
        'pogbud_redirects' => 'url_aliases',
    ];

    public static function migrate(PDO $pdo): int
    {
        if (!$pdo->query("SELECT GET_LOCK('cms-migrate',10)")->fetchColumn()) {
            throw new RuntimeException('Inna migracja jest uruchomiona.');
        }
        try {
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $renames = [];
            foreach (self::TABLE_RENAMES as $old => $new) {
                if (!in_array($old, $tables, true)) { continue; }
                if (in_array($new, $tables, true)) {
                    throw new RuntimeException("Istnieją obie tabele: $old i $new. Rozstrzygnij konflikt przed migracją.");
                }
                $renames[] = "`$old` TO `$new`";
            }
            if ($renames) {
                $backup = [];
                foreach ($tables as $table) {
                    if (!preg_match('/^[a-z0-9_]+$/iD', $table)) { throw new RuntimeException('Nieobsługiwana nazwa tabeli.'); }
                    $backup[$table] = $pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
                }
                $dir = dirname(__DIR__) . '/.local/backups';
                if (!is_dir($dir) && !mkdir($dir, 0700, true)) { throw new RuntimeException('Nie można utworzyć katalogu kopii.'); }
                $file = $dir . '/generic-tables-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.json';
                if (file_put_contents($file, json_encode($backup, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
                    throw new RuntimeException('Nie można zapisać kopii przed zmianą nazw.');
                }
                chmod($file, 0600);
                // A single RENAME statement preserves IDs, indexes and data without copying rows.
                $pdo->exec('RENAME TABLE ' . implode(', ', $renames));
            }
            $pdo->prepare('INSERT IGNORE INTO schema_migrations (version) VALUES (?)')->execute([self::VERSION]);
            return count($renames);
        } finally {
            $pdo->query("SELECT RELEASE_LOCK('cms-migrate')");
        }
    }
}
