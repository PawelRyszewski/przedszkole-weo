<?php

class CmsContent
{
    private static $languageCategories;

    public static function db() { return DatabaseManager::getConnection(); }
    public static function settings()
    {
        return self::db()->query('SELECT setting_key, value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    public static function query($sql, $parameters = [])
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($parameters);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function languageCategoryId($lang)
    {
        if (self::$languageCategories === null) {
            self::$languageCategories = [];
            foreach (self::query('SELECT id,name FROM pages_categories ORDER BY id') as $row) {
                $name = mb_strtolower(trim($row['name']));
                if (in_array($name, ['polski', 'polish', 'pl'], true)) { self::$languageCategories['pl'] = (int) $row['id']; }
                if (in_array($name, ['angielski', 'english', 'en'], true)) { self::$languageCategories['en'] = (int) $row['id']; }
            }
        }
        if (!isset(self::$languageCategories[$lang])) {
            throw new RuntimeException('Missing page language category: ' . $lang);
        }
        return self::$languageCategories[$lang];
    }
    public static function languageForCategory($id)
    {
        foreach (['pl', 'en'] as $lang) {
            if (self::languageCategoryId($lang) === (int) $id) { return $lang; }
        }
        return null;
    }
    public static function safeUrl($value, $fallback = '')
    {
        if (!is_string($value) || preg_match('/[\x00-\x20\\\\]/', $value)) { return $fallback; }
        if (str_starts_with($value, '/') && !str_starts_with($value, '//') && !str_contains($value, '..')) { return $value; }
        if (filter_var($value, FILTER_VALIDATE_URL) && strtolower((string) parse_url($value, PHP_URL_SCHEME)) === 'https' && !parse_url($value, PHP_URL_USER) && !parse_url($value, PHP_URL_PASS)) { return $value; }
        return $fallback;
    }
    public static function pdfLinks(string $html): string
    {
        if (stripos($html, '.pdf') === false) {
            return $html;
        }
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        foreach ($dom->getElementsByTagName('a') as $link) {
            if (!preg_match('~\.pdf(?:[?#]|$)~i', $link->getAttribute('href'))) {
                continue;
            }
            $link->setAttribute('target', '_blank');
            $rel = preg_split('/\s+/', $link->getAttribute('rel'), -1, PREG_SPLIT_NO_EMPTY);
            $link->setAttribute('rel', implode(' ', array_unique([...$rel, 'noopener', 'noreferrer'])));
        }
        $wrapper = $dom->getElementsByTagName('div')->item(0);
        $result = '';
        foreach ($wrapper->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }
        return $result;
    }

    public static function image($path, $fallback = '')
    {
        $path = self::safeUrl($path);
        // Images are local: arbitrary external tracking images are not loaded.
        if (!$path || !str_starts_with($path, '/') || !preg_match('~\.(?:webp|png|jpe?g|gif|svg|avif)$~iD', $path)) { return $fallback; }
        $root = realpath(dirname(__DIR__));
        $file = realpath($root . $path);
        return $file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) ? $path : $fallback;
    }
    public static function photoImage(string $name, bool $thumb = false): string
    {
        $url = CmsMedia::url($name);
        $image = self::image($url, '');
        if ($thumb && $image && str_starts_with($url, '/uploads/media/')) {
            return self::image('/uploads/thumb/media/' . basename($url), $image);
        }
        return $image;
    }

    public static function audio(string $path): string
    {
        return CmsMedia::localFile($path, ['audio']);
    }
}
