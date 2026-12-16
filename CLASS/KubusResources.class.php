<?php

final class KubusResources
{
    public const PROCEDURES = [
        'procedura-postepowania-z-dzieckiem-przejawiajacym-agresje' => ['Procedura postępowania z dzieckiem przejawiającym agresję', 'shield-check'],
        'procedura-powypadkowa' => ['Procedura powypadkowa', 'heart-pulse'],
    ];
    public const SCHEDULES = [
        'activity-plan' => [
            'title' => 'Plan zajęć',
            'slug' => 'plan-zajec',
            'url' => '/oferta-edukacyjna/plan-zajec/',
            'columns' => ['Grupa', 'Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek'],
        ],
        'daily-routine' => [
            'title' => 'Ramowy rozkład dnia',
            'slug' => 'ramowy-rozklad-dnia',
            'url' => '/ramowy-rozklad-dnia',
            'columns' => ['Godziny', 'Zajęcia'],
        ],
    ];
    public const FILE_PREFIX = '/materialy-dla-rodzicow/';
    public const ROUTINE_AGE = '5 i 6-latków';
    public const MAX_BUTTON_LABEL = 120;
    public const MAX_SUBTITLE = 120;
    public const MAX_ROUTINE_TITLE = 120;
    public const ROUTINE_ORDER_SETTING = 'parent_resource_daily_routine_order';
    public const MAX_ROWS = 40;
    public const MAX_CELL_LENGTH = 1000;
    public const MAX_UPLOAD = 10 * 1024 * 1024;
    public const DOCUMENT_TYPES = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'odt' => 'application/vnd.oasis.opendocument.text',
    ];
    private const SOURCE_DIR = __DIR__ . '/../templates/kubus/resources/';
    private const UPLOAD_DIR = __DIR__ . '/../uploads/dokumenty-panelu/';
    private const SETTING_PREFIX = 'parent_resource_';
    private const ROUTINE_PREFIX = 'daily-routine-';

    public static function settingKey(string $key): string
    {
        return self::SETTING_PREFIX . $key;
    }

    public static function isAdditionalRoutine(string $key): bool
    {
        return preg_match('/^daily-routine-[a-f0-9]{20}$/D', $key) === 1;
    }

    public static function newRoutineKey(): string
    {
        return self::ROUTINE_PREFIX . sprintf('%012x', time()) . bin2hex(random_bytes(4));
    }

    public static function routineKeys(array $settings): array
    {
        $additional = [];
        foreach (array_keys($settings) as $setting) {
            if (!str_starts_with($setting, self::SETTING_PREFIX)) { continue; }
            $key = substr($setting, strlen(self::SETTING_PREFIX));
            if (self::isAdditionalRoutine($key)) { $additional[] = $key; }
        }
        sort($additional, SORT_STRING);
        $keys = ['daily-routine', ...$additional];
        $order = json_decode($settings[self::ROUTINE_ORDER_SETTING] ?? '', true);
        if (!is_array($order) || !array_is_list($order)) { return $keys; }
        $known = array_intersect(array_filter($order, 'is_string'), $keys);
        return array_values(array_unique([...$known, ...$keys]));
    }

    public static function routineOrderVersion(array $keys): string
    {
        return hash('sha256', implode("\n", $keys));
    }

    public static function scheduleType(string $key): array
    {
        if (isset(self::SCHEDULES[$key])) { return self::SCHEDULES[$key]; }
        if (!self::isAdditionalRoutine($key)) { throw new InvalidArgumentException('Nieznany rozkład dnia.'); }
        $suffix = substr($key, strlen(self::ROUTINE_PREFIX));
        $type = self::SCHEDULES['daily-routine'];
        $type['slug'] .= '-' . $suffix;
        $type['url'] .= '/' . $suffix;
        return $type;
    }

    private static function saved(array $settings, string $key): array
    {
        $data = json_decode($settings[self::settingKey($key)] ?? '', true);
        return is_array($data) ? $data : [];
    }

    public static function procedure(array $settings, string $key): array
    {
        return self::saved($settings, $key) + ['visible' => true, 'file' => $key . '.pdf'];
    }

    public static function schedule(array $settings, string $key): array
    {
        $defaults = require self::SOURCE_DIR . 'defaults.php';
        return self::saved($settings, $key) + ($defaults[$key] ?? ['title' => '', 'file' => '', 'rows' => []])
            + ['mode' => 'table', 'visible' => true];
    }

    public static function scheduleTitle(string $key, array $data): string
    {
        return match ($key) {
            'activity-plan' => self::SCHEDULES[$key]['title'] . ' ' . $data['year'],
            'daily-routine' => self::SCHEDULES[$key]['title'] . ' ' . self::ROUTINE_AGE,
            default => $data['title'],
        };
    }

    public static function defaultLabel(string $key, array $data): string
    {
        return match ($key) {
            'activity-plan' => self::scheduleTitle($key, $data),
            'daily-routine' => 'Rozkład dnia ' . self::ROUTINE_AGE,
            default => self::PROCEDURES[$key][0] ?? self::scheduleTitle($key, $data),
        };
    }

    public static function buttonLabel(string $key, array $data): string
    {
        $label = trim($data['button_label'] ?? '');
        return $label !== '' ? $label : self::defaultLabel($key, $data);
    }

    public static function scheduleVisible(string $key, array $data): bool
    {
        return $data['visible'] && ($data['mode'] === 'table'
            ? $data['rows'] !== []
            : self::filePath(self::scheduleType($key)['slug'], $data['file']) !== '');
    }

    public static function fileUrl(string $slug): string
    {
        return self::FILE_PREFIX . $slug;
    }

    public static function publicFile(array $settings, string $slug): string
    {
        if (isset(self::PROCEDURES[$slug])) {
            $procedure = self::procedure($settings, $slug);
            return $procedure['visible'] ? $procedure['file'] : '';
        }
        foreach (['activity-plan', ...self::routineKeys($settings)] as $key) {
            if (self::scheduleType($key)['slug'] === $slug) {
                $data = self::schedule($settings, $key);
                return $data['visible'] && $data['mode'] === 'file' ? $data['file'] : '';
            }
        }
        return '';
    }

    public static function fileExtension(string $file): string
    {
        return strtolower(pathinfo($file, PATHINFO_EXTENSION));
    }

    public static function filePath(string $slug, string $file): string
    {
        $extension = self::fileExtension($file);
        if (!isset(self::DOCUMENT_TYPES[$extension])) {
            return '';
        }
        $path = match (true) {
            $file === $slug . '.' . $extension => self::SOURCE_DIR . $file,
            preg_match('/^[a-f0-9]{32}\.(?:pdf|docx?|odt)$/D', $file) === 1 => self::UPLOAD_DIR . $file,
            default => '',
        };
        return $path !== '' && is_file($path) ? $path : '';
    }

    public static function upload(array $file): string
    {
        if (in_array($file['error'] ?? null, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            || ($file['size'] ?? 0) > self::MAX_UPLOAD) {
            throw new InvalidArgumentException('Plik jest za duży. Maksymalny rozmiar to 10 MB lub niższy limit serwera.');
        }
        if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
            || !is_uploaded_file($file['tmp_name']) || !is_string($file['name'] ?? null)) {
            throw new InvalidArgumentException('Przesyłanie pliku nie powiodło się. Spróbuj ponownie.');
        }
        $extension = self::fileExtension($file['name']);
        if (!class_exists(finfo::class)) {
            throw new InvalidArgumentException('Przesyłanie dokumentów wymaga włączonego rozszerzenia PHP fileinfo.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::DOCUMENT_TYPES[$extension]) || $mime !== self::DOCUMENT_TYPES[$extension]) {
            throw new InvalidArgumentException('Wybierz prawidłowy plik PDF, DOC, DOCX lub ODT.');
        }
        if (!is_file(self::UPLOAD_DIR . '.htaccess') || !is_writable(self::UPLOAD_DIR)) {
            throw new RuntimeException('Katalog dokumentów jest niedostępny do zapisu.');
        }
        $name = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $name)) {
            throw new RuntimeException('Nie można zapisać dokumentu.');
        }
        return $name;
    }

    public static function removeUpload(string $file): void
    {
        if (preg_match('/^[a-f0-9]{32}\.(?:pdf|docx?|odt)$/D', $file) === 1 && is_file(self::UPLOAD_DIR . $file)) {
            @unlink(self::UPLOAD_DIR . $file);
        }
    }

    public static function serve(string $slug, string $file, bool $download): never
    {
        $path = self::filePath($slug, $file);
        $stream = $path !== '' ? @fopen($path, 'rb') : false;
        if (!$stream) {
            http_response_code(404);
            exit('Dokument jest niedostępny.');
        }
        $extension = self::fileExtension($file);
        $disposition = $extension === 'pdf' && !$download ? 'inline' : 'attachment';
        header('Content-Type: ' . self::DOCUMENT_TYPES[$extension]);
        header('Content-Length: ' . fstat($stream)['size']);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
        header('Content-Disposition: ' . $disposition . '; filename="' . $slug . '.' . $extension . '"');
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'HEAD') {
            fpassthru($stream);
        }
        fclose($stream);
        exit;
    }

    public static function validateRows($rows, int $columnCount): array
    {
        if (!is_array($rows) || count($rows) > self::MAX_ROWS) {
            throw new InvalidArgumentException('Tabela może mieć najwyżej ' . self::MAX_ROWS . ' wierszy.');
        }
        $table = [];
        foreach ($rows as $row) {
            if (!is_array($row) || count($row) !== $columnCount || !array_is_list($row)) {
                throw new InvalidArgumentException('Nieprawidłowy wiersz tabeli.');
            }
            foreach ($row as &$cell) {
                if (!is_string($cell) || !mb_check_encoding($cell, 'UTF-8') || mb_strlen($cell) > self::MAX_CELL_LENGTH) {
                    throw new InvalidArgumentException('Każda komórka może zawierać najwyżej ' . self::MAX_CELL_LENGTH . ' znaków.');
                }
                $cell = trim($cell);
            }
            unset($cell);
            if (implode('', $row) === '') {
                continue;
            }
            if ($row[0] === '' || implode('', array_slice($row, 1)) === '') {
                throw new InvalidArgumentException('Uzupełnij pierwszą kolumnę i co najmniej jedną pozycję w każdym wierszu.');
            }
            $table[] = $row;
        }
        return $table;
    }
}
