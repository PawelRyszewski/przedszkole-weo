<?php

require __DIR__ . '/bootstrap.php';

function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirectTo(string $target, ?string $ignoredKey = null): never
{
    $query = $_GET;
    if ($ignoredKey !== null) {
        unset($query[$ignoredKey]);
    }
    header('Location: ' . $target . ($query ? '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986) : ''), true, 301);
    exit;
}

try {
    CmsSecurityHeaders::send(true);
    $requestPath = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
    $blocked = in_array($_SERVER['REDIRECT_STATUS'] ?? '', ['403','404'], true);
    $legacy = ['/galeria.php' => '/galeria', '/filmy.php' => '/filmy', '/dokumenty.php' => '/dokumenty',
        '/przedszkole.php' => '/przedszkole', '/kontakt.php' => '/kontakt', '/index.php' => '/'];
    $album = $requestPath === '/galeria.php' ? ($_GET['id'] ?? null) : null;
    if (!$blocked && isset($legacy[$requestPath])) {
        if ($album === null) {
            redirectTo($legacy[$requestPath]);
        }
        if (is_string($album) && preg_match('/^[1-9][0-9]{0,8}$/D', $album)) {
            $target = CmsSite::find('/galeria/' . $album);
            if ($target) {
                redirectTo(CmsSite::pagePath($target), 'id');
            }
        }
    }

    if (!$blocked && preg_match('~^/(?:images|dokumenty|filmy|userfiles/images)/[^?]{1,235}$~D', $requestPath)) {
        $asset = CmsContent::query('SELECT target_path FROM asset_redirects WHERE source_path=?', [$requestPath])[0]['target_path'] ?? '';
        if ($asset !== '' && is_file(__DIR__ . rawurldecode($asset))) {
            redirectTo($asset);
        }
    }

    $settings = CmsContent::settings();
    if (!$blocked && str_starts_with($requestPath, KubusResources::FILE_PREFIX)) {
        $slug = substr($requestPath, strlen(KubusResources::FILE_PREFIX));
        if ($file = KubusResources::publicFile($settings, $slug)) {
            KubusResources::serve($slug, $file, ($_GET['pobierz'] ?? '') === '1');
        }
    }
    $base = rtrim((string) getenv('SITE_URL'), '/');
    if (!preg_match('~^https?://[a-z0-9.-]+(?::[0-9]+)?$~iD', $base)) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        $base = ($secure ? 'https://' : 'http://') . (preg_match('/^[a-z0-9.-]+(?::[0-9]+)?$/iD', $host) ? $host : 'localhost');
    }

    if (!$blocked && $requestPath === '/sitemap.xml') {
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        if (($settings['site_ready'] ?? '') === '1') {
            foreach (CmsSite::indexablePages() as $item) {
                echo '<url><loc>' . e($base . CmsSite::pagePath($item)) . '</loc></url>';
            }
            foreach (KubusResources::routineKeys($settings) as $key) {
                if (KubusResources::scheduleVisible($key, KubusResources::schedule($settings, $key))) {
                    echo '<url><loc>' . e($base . KubusResources::scheduleType($key)['url']) . '</loc></url>';
                }
            }
        }
        echo '</urlset>';
        exit;
    }

    $routineKey = null;
    $routine = null;
    $routinePath = '';
    if (!$blocked && str_starts_with($requestPath, KubusResources::SCHEDULES['daily-routine']['url'])) {
        foreach (KubusResources::routineKeys($settings) as $key) {
            $path = KubusResources::scheduleType($key)['url'];
            if (rtrim($requestPath, '/') !== $path) { continue; }
            $data = KubusResources::schedule($settings, $key);
            if (KubusResources::scheduleVisible($key, $data)) {
                $routineKey = $key;
                $routine = $data;
                $routinePath = $path;
            }
            break;
        }
    }
    $routinePage = $routineKey !== null;
    $page = $blocked || $routinePage ? null : CmsSite::find($requestPath);
    $mealPage = !$blocked && rtrim($requestPath, '/') === '/jadlospis';
    if (!$page && !$blocked && !$mealPage && !$routinePage && ($alias = CmsSite::alias($requestPath))) {
        redirectTo($alias);
    }
    $home = ($page['route'] ?? '') === 'home';
    $canonicalPath = $page ? CmsSite::pagePath($page) : ($mealPage ? '/jadlospis' : ($routinePage ? $routinePath : ''));
    if ($canonicalPath && $requestPath !== $canonicalPath) {
        redirectTo($canonicalPath);
    }
    if (!$page && !$mealPage && !$routinePage) {
        http_response_code($blocked && ($_SERVER['REDIRECT_STATUS'] ?? '') === '403' ? 403 : 404);
    }
    $menu = KubusHome::menuData($settings);
    $title = ($page['title_seo'] ?? '') ?: ($page ? ($home ? $page['title'] : $page['title'] . ' | Kubuś Puchatek') : ($mealPage ? 'Jadłospis | Kubuś Puchatek' : 'Nie znaleziono strony | Kubuś Puchatek'));
    if ($routinePage) {
        $title = KubusResources::scheduleTitle($routineKey, $routine) . ' | Kubuś Puchatek';
    }
    $description = $page['description'] ?? '';
    $indexable = $canonicalPath !== '' && ($settings['site_ready'] ?? '') === '1' && empty($page['is_hide']);
    $pageNumber = max(1, min(1000, filter_var($_GET['strona'] ?? '', FILTER_VALIDATE_INT) ?: 1));
    // 24 cards fill whole rows of the 2, 3 and 4 column list grid.
    $listPageSize = 24;
    $children = $page ? CmsContent::query(
        "SELECT id,url,public_path,title,img,event_date,content_short
         FROM pages WHERE parent_id=? AND type='subpage' AND is_published=1 ORDER BY queue,id LIMIT $listPageSize OFFSET " . ($listPageSize * ($pageNumber - 1)),
        [$page['id']]
    ) : [];
    $childCount = $page ? (int) (CmsContent::query('SELECT COUNT(*) AS n FROM pages WHERE parent_id=? AND is_published=1', [$page['id']])[0]['n'] ?? 0) : 0;
    if ($pageNumber > 1 && !$children) {
        http_response_code(404);
        $canonicalPath = '';
        $indexable = false;
        $title = 'Nie znaleziono strony | Kubuś Puchatek';
        $page = null;
        $home = false;
        $routinePage = false;
    }
    // The list a page belongs to, for the breadcrumb trail (not shown for the home page).
    $parentPage = $page && !empty($page['parent_id']) ? (CmsContent::query(
        "SELECT id,title,url,public_path FROM pages WHERE id=? AND type='subpage' AND is_published=1 AND (route IS NULL OR route<>'home')",
        [$page['parent_id']]
    )[0] ?? null) : null;
    if ($page) {
        CmsPageStats::track((int) $page['id']);
    }
    require __DIR__ . '/templates/kubus/layout.php';
} catch (Throwable $exception) {
    error_log('CMS: ' . $exception->getMessage());
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Witryna jest chwilowo niedostępna.';
}
