<?php

class CmsContent
{
    public const GENRES = ['HARD TECHNO', 'TECHNO', 'HOUSE', 'HARDGROOVE', 'BOUNCE', 'INDUSTRIAL', 'SCHRANZ', 'JUNGLE', 'DOWNTEMPO', 'TECH HOUSE', 'ELECTRO'];
    // Social profiles listed in the footer when filled in: setting key => [name, example address].
    public const SOCIAL_PROFILES = [
        'instagram_url' => ['Instagram', 'https://instagram.com/…'],
        'facebook_url' => ['Facebook', 'https://facebook.com/…'],
        'tiktok_url' => ['TikTok', 'https://tiktok.com/@…'],
        'youtube_url' => ['YouTube', 'https://youtube.com/@…'],
        'soundcloud_url' => ['SoundCloud', 'https://soundcloud.com/…'],
    ];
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
    public static function image($path, $fallback = '/utils/images/fachowiec.webp')
    {
        $path = self::safeUrl($path);
        // Images are local: arbitrary external tracking images are not loaded.
        if (!$path || !str_starts_with($path, '/') || !preg_match('~\.(?:webp|png|jpe?g|gif|svg|avif)$~iD', $path)) { return $fallback; }
        $root = realpath(dirname(__DIR__));
        $file = realpath($root . $path);
        return $file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) ? $path : $fallback;
    }
    public static function photoImage($sourceName, $thumb = false)
    {
        $fallback = '/utils/images/fachowiec.webp';
        if (!is_string($sourceName)) { return $fallback; }
        if (str_starts_with($sourceName, '/utils/images/')) {
            $image = self::image($sourceName);
            if ($thumb && str_starts_with($sourceName, '/utils/images/source/')) { return self::image(dirname($sourceName) . '/thumb/' . basename($sourceName),$image); }
            if ($thumb && str_starts_with($sourceName, '/utils/images/generated/projects/')) { return self::image(dirname($sourceName) . '/thumb/' . basename($sourceName), $image); }
            if ($thumb && str_starts_with($sourceName, '/utils/images/pretzel/gallery/')) {
                return self::image(dirname($sourceName) . '/thumb/' . basename($sourceName), $image);
            }
            return $image;
        }
        if (!preg_match('~^(?:(?:media|pretzel)/)?[^/\\\\]+\.(?:webp|png|jpe?g|gif|svg|avif)$~iD', $sourceName) || str_contains($sourceName, '..')) { return $fallback; }
        $root = realpath(dirname(__DIR__));
        $file = realpath($root . '/uploads/' . $sourceName);
        if (!$file || !str_starts_with($file, $root . '/uploads/') || !is_file($file)) { return $fallback; }
        $name = str_replace('%2F', '/', rawurlencode($sourceName));
        $thumbnail = realpath($root . '/uploads/thumb/' . $sourceName);
        if ($thumb && $thumbnail && str_starts_with($thumbnail, $root . '/uploads/thumb/') && is_file($thumbnail)) { return '/uploads/thumb/' . $name; }
        return '/uploads/' . $name;
    }
    // A local sound file (MP3 or Opus) the site can play, or an empty string.
    public static function audio($path)
    {
        $path = self::safeUrl($path);
        if (!$path || !preg_match('~^/(?:uploads|utils/audio)/[^?#]+\.(?:mp3|opus)$~iD', $path) || str_contains($path, '..')) { return ''; }
        $root = realpath(dirname(__DIR__));
        $file = realpath($root . rawurldecode($path));
        return $file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) ? $path : '';
    }
    public static function events($genre = '', $limit = null, $upcoming = false)
    {
        // Published times are entered in the Polish local time, regardless of CLI/server defaults.
        $now = (new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')))->format('Y-m-d H:i:s');
        $sql = 'SELECT * FROM events WHERE is_published=1';
        $args = [];
        if ($upcoming) { $sql .= ' AND starts_at >= ?'; $args[] = $now; }
        if (in_array($genre, self::GENRES, true)) { $sql .= ' AND FIND_IN_SET(?,genres)'; $args[] = $genre; }
        // Upcoming events ascend; the archive starts with the most recent night.
        $sql .= ' ORDER BY CASE WHEN starts_at >= ? THEN 0 ELSE 1 END, CASE WHEN starts_at >= ? THEN starts_at END ASC, starts_at DESC, id ASC';
        $args[] = $now;
        $args[] = $now;
        if ($limit !== null) { $sql .= ' LIMIT ' . max(1, min(100, (int) $limit)); }
        return self::query($sql, $args);
    }
    public static function photos($random = false, $limit = 6)
    {
        $limit = max(1, min(25, (int) $limit));
        return self::query('SELECT name,title FROM images WHERE id_gallery=40 ORDER BY ' . ($random ? 'RAND()' : 'queue ASC,id ASC') . ' LIMIT ' . $limit);
    }
    public static function demoPhotos()
    {
        return [['name'=>'/utils/images/fachowiec.webp', 'title'=>'']];
    }
}
