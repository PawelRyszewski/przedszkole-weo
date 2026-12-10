<?php

require_once __DIR__ . '/CmsStats.class.php';
require_once __DIR__ . '/CmsMedia.class.php';

class CmsAdmin
{
    // Sections shown in the panel menu: label and a one-line explanation.
    public const SECTIONS = [
        'dashboard' => ['Pulpit', 'Treści, kontakt i publikacja serwisu w jednym miejscu.'],
        'stats' => ['Statystyki', 'Wyświetlenia strony: dni, miesiące i najpopularniejsze podstrony.'],
        'events' => ['Wydarzenia', 'Opcjonalny moduł wydarzeń: daty, opisy, grafiki i bilety.'],
        'gallery' => ['Galeria', 'Zdjęcia realizacji na stronie głównej i w galerii.'],
        'media' => ['Media', 'Biblioteka zdjęć i grafik. Pliki z niej wybierasz w ustawieniach strony głównej, galerii i treści podstron.'],
        'faq' => ['FAQ', 'Pytania i odpowiedzi przed rozpoczęciem prac.'],
        'settings' => ['Strona główna i kontakt', 'Nagłówek i zdjęcie strony głównej, dane kontaktowe firmy, SEO oraz zgoda na indeksację.'],
        'pages' => ['Podstrony', 'Treść, adresy i ustawienia SEO: oferta, usługi, artykuły lokalne, albumy i sekcje strony głównej.'],
        'menu' => ['Menu', 'Menu główne i linki w stopce: kolejność, nazwy, widoczność, strony serwisu, Twoje podstrony i własne linki.'],
        'users' => ['Konta', 'Osoby z dostępem do panelu i ich hasła.'],
    ];
    // Human names for fields in validation messages.
    private const FIELD_LABELS = [
        'title' => 'Nazwa', 'slug' => 'Adres strony', 'starts_at' => 'Data i godzina', 'lineup' => 'Lineup',
        'description_pl' => 'Opis po polsku', 'description_en' => 'Opis po angielsku', 'ticket_url' => 'Link do biletów', 'poster' => 'Plakat',
        'question_pl' => 'Pytanie po polsku', 'answer_pl' => 'Odpowiedź po polsku', 'question_en' => 'Pytanie po angielsku', 'answer_en' => 'Odpowiedź po angielsku',
        'sort_order' => 'Kolejność', 'queue' => 'Kolejność', 'photo_title' => 'Podpis', 'url' => 'Adres strony', 'content' => 'Treść',
        'title_seo' => 'Tytuł (title)', 'description' => 'Opis (meta description)', 'keywords' => 'Słowa kluczowe', 'language' => 'Język',
        'seo_title' => 'Tytuł (title)', 'seo_description' => 'Opis (meta description)', 'seo_keywords' => 'Słowa kluczowe',
        'hero_title' => 'Nagłówek', 'hero_accent' => 'Wyróżnienie nagłówka', 'hero_subtitle' => 'Podpis pod nagłówkiem', 'hero_location' => 'Lokalizacja',
        'about_title' => 'Nagłówek „O nas”', 'about_accent' => 'Wyróżnienie „O nas”', 'about_summary' => 'Opis „O nas”',
        'address' => 'Adres serwisu', 'email' => 'E-mail kontaktowy', 'contact_sender' => 'Nadawca wiadomości', 'booking_email' => 'E-mail do bookingu', 'map_url' => 'Link do mapy',
        'login' => 'Login (e-mail)', 'password' => 'Hasło', 'password_confirmation' => 'Powtórzone hasło', 'instagram_url' => 'Instagram', 'facebook_url' => 'Facebook', 'tiktok_url' => 'TikTok', 'youtube_url' => 'YouTube', 'soundcloud_url' => 'SoundCloud',
        'soundtrack_opus' => 'Utwór w formacie Opus', 'soundtrack_mp3' => 'Utwór w formacie MP3',
        'label_pl' => 'Nazwa po polsku', 'label_en' => 'Nazwa po angielsku', 'link' => 'Adres linku', 'target' => 'Co ma otwierać', 'menu' => 'Gdzie',
    ];
    // Start page records (PL, EN): their search settings are edited with the home page texts.
    public $homeSeo = [];
    // Pages linked to site routes: name, where visitors find them, and whether the panel edits
    // their text ('text') or only their address and search settings ('list': built from events,
    // photos or questions). The order is the order of the site menu, then the footer.
    public const ROUTE_PAGES = [
        'events' => ['Wydarzenia', 'Menu główne', 'list', 'events'],
        'about' => ['O nas', 'Menu główne', 'text', ''],
        'gallery' => ['Galeria', 'Menu główne', 'list', 'gallery'],
        'faq' => ['FAQ', 'Menu główne', 'list', 'faq'],
        'contact' => ['Kontakt', 'Menu główne', 'text', ''],
        'booking' => ['Rezerwacje i booking', 'Stopka', 'text', ''],
        'rules' => ['Regulamin', 'Stopka', 'text', ''],
        'privacy' => ['Polityka prywatności', 'Stopka', 'text', ''],
        'collaboration' => ['Współpraca', '', 'text', ''],
    ];
    // The start page is edited in "Strona główna i kontakt"; the old blog intro and the old
    // "message sent" page are retired and stay out of the panel (their data and addresses remain).
    public const HIDDEN_ROUTES = ['home', 'news'];
    public const HIDDEN_PAGES = [19];
    private $routePages;
    public const VERSION = '20261110-panel-lists';
    // Uploaded pictures wider than this are scaled down; narrower ones only change format.
    private const MAX_IMAGE_WIDTH = 1920;
    public $section;
    public $flash = '';
    public $editing = false;
    private $message = '';
    private $redirect = '';
    public $stats = [];
    public $nextEvent = null;
    public $todo = [];
    // Page view statistics for the dashboard and the statistics section.
    public $statsData = [];
    // Views per record for list columns: ['all' => [id => views], 'month' => [id => views]].
    public $viewCounts = ['all' => [], 'month' => []];
    public $error = '';
    public $settings;
    public $record = [];
    public $records = [];
    public $photoPage = 1;
    public $photoPages = 1;
    // The list of own subpages: one page of rows, the chosen group, search and counts.
    public $pageList = [];
    private const PAGES_PER_PAGE = 40;
    public const PAGE_GROUPS = ['all' => 'Wszystkie', 'offer' => 'Oferta i usługi', 'articles' => 'Artykuły lokalne', 'albums' => 'Albumy galerii', 'home' => 'Sekcje strony głównej', 'other' => 'Pozostałe'];
    private $eventsActive;
    // The media library view: files on this page, filter, search and counts.
    public $media = [];
    private const MEDIA_PER_PAGE = 40;
    private $mediaUsage;
    // Menus: items, own subpages to add, and whether the menu table exists yet.
    public $menuAvailable = false;
    public $menuPages = [];
    private $menuIndex;
    public $editorAvailable = true;
    private $pdo;
    private $newImages = [];
    // Extra data for background requests (editor image uploads, photo order).
    private $payload = [];
    private $retiredImages = [];

    public function __construct()
    {
        if (empty($_SESSION['logged_in'])) { http_response_code(403); exit; }
        // index.php has already verified the legacy CSRF token for this form.
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['logout'])) {
            $_SESSION = [];
            session_regenerate_id(true);
            header('Location: /admin');
            exit;
        }
        $this->pdo = CmsContent::db();
        // Marks this browser as the club's, so its visits to the site do not count in statistics.
        if (empty($_COOKIE['cms_staff']) && !headers_sent()) {
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
            setcookie('cms_staff', '1', ['expires' => time() + 400 * 86400, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        }
        $section = $_GET['section'] ?? 'dashboard';
        $this->section = is_string($section) && isset(self::SECTIONS[$section]) ? $section : 'dashboard';
        if (!is_string($_SESSION['cms_csrf'] ?? null)) { $_SESSION['cms_csrf'] = bin2hex(random_bytes(32)); }
        $this->settings = CmsContent::settings();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            // Scripts that save in the background get JSON instead of a redirect.
            $background = ($_SERVER['HTTP_X_CMS_AJAX'] ?? '') === '1';
            try {
                if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                    http_response_code(413);
                    throw new InvalidArgumentException('Przesłane pliki przekraczają limit serwera. Wybierz mniej lub mniejsze zdjęcia i spróbuj ponownie.');
                }
                if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['cms_csrf'], $_POST['csrf'])) {
                    http_response_code(403);
                    throw new InvalidArgumentException('Sesja formularza wygasła. Odśwież stronę i spróbuj ponownie.');
                }
                $this->save();
                if ($background) { $this->json(200, ['message' => $this->message] + $this->payload); }
                $_SESSION['msg_success'] = $this->message ?: 'Zmiany zapisane. Sprawdź podgląd strony.';
                header('Location: ' . ($this->redirect ?: '/admin/cms?section=' . $this->section));
                exit;
            } catch (OutOfBoundsException $e) {
                http_response_code(404);
                $this->error = $e->getMessage();
            } catch (InvalidArgumentException $e) {
                if (!in_array(http_response_code(), [403, 413], true)) { http_response_code(422); }
                $this->error = $e->getMessage();
            } catch (PDOException $e) {
                http_response_code(422);
                error_log('Cms admin database write failed: ' . $e->getMessage());
                $this->error = match ((int) ($e->errorInfo[1] ?? 0)) {
                    1062 => 'Ten adres URL jest już zajęty. Wybierz inny.',
                    1366 => 'Niektóre znaki w treści (np. emoji) nie są obsługiwane przez tę bazę. Usuń je i spróbuj ponownie.',
                    default => 'Nie udało się zapisać zmian w bazie. Spróbuj ponownie.',
                };
            } catch (Throwable $e) {
                http_response_code(500);
                error_log('Cms admin write failed: ' . $e->getMessage());
                $this->error = 'Nie udało się zapisać zmian. Sprawdź dostęp do katalogu zdjęć lub spróbuj ponownie.';
            }
            if ($background) { $this->json(http_response_code(), ['error' => $this->error]); }
        }
        // Editors open as their own view; lists stay short and scannable.
        $this->editing = isset($_GET['id']) || isset($_GET['new']);
        if (is_string($_SESSION['msg_success'] ?? null)) { $this->flash = $_SESSION['msg_success']; }
        unset($_SESSION['msg_success']);
        $this->loadRecords();
        // The "choose from library" window reads the library as JSON (same filters and pages as the section).
        if ($this->section === 'media' && ($_GET['format'] ?? '') === 'json') {
            $items = array_map(fn($item) => ['used' => (bool) $item['usage']] + array_diff_key($item, ['usage' => true]), $this->media['items']);
            $this->json(200, ['items' => $items, 'page' => $this->media['page'], 'pages' => $this->media['pages'], 'found' => $this->media['found'], 'available' => $this->media['available']]);
        }
        if ($this->error && $this->editorAvailable) {
            // Refill the form after an error, but never echo passwords or tokens back.
            $values = array_filter($_POST, fn($value, $key) => !in_array($key, ['password', 'password_confirmation', 'csrf', 'legacy_csrf'], true) && (is_scalar($value) || ($key === 'genres' && is_array($value))), ARRAY_FILTER_USE_BOTH);
            $this->record = array_merge($this->record, $values);
            foreach (['is_published', 'is_demo'] as $key) { $this->record[$key] = isset($_POST[$key]) ? 1 : 0; }
            $this->editing = true;
        }
    }

    private function json($status, array $data)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function loadRecords()
    {
        try { $id = $this->id($_GET['id'] ?? '0'); }
        catch (InvalidArgumentException $e) {
            http_response_code(400); $this->error = 'Nieprawidłowy identyfikator rekordu.'; $this->editorAvailable = false; $id = 0;
        }
        if ($this->section === 'dashboard') {
            $this->loadDashboard();
            $this->statsData = $this->loadStats(false);
        } elseif ($this->section === 'stats') {
            $this->statsData = $this->loadStats(true);
        } elseif ($this->section === 'settings') {
            foreach (['pl', 'en'] as $lang) { $this->homeSeo[$lang] = $this->homePage($lang) ?: []; }
        } elseif ($this->section === 'events') {
            $this->loadViewCounts('event');
            $this->records = CmsContent::query('SELECT * FROM events ORDER BY starts_at DESC,id DESC');
            $this->record = $id ? (CmsContent::query('SELECT * FROM events WHERE id=?', [$id])[0] ?? []) : [];
        } elseif ($this->section === 'faq') {
            $this->records = CmsContent::query('SELECT * FROM faq_entries ORDER BY sort_order,id');
            $this->record = $id ? (CmsContent::query('SELECT * FROM faq_entries WHERE id=?', [$id])[0] ?? []) : [];
        } elseif ($this->section === 'pages') {
            $this->loadViewCounts('page');
            $this->records = CmsContent::query("SELECT * FROM pages WHERE type='subpage' ORDER BY category,id");
            $this->record = $id ? ($this->pageById($id) ?? []) : [];
            if (!$this->editing) { $this->pageList = $this->loadPageList(); }
            if ($this->record && $this->isHiddenPage($this->record)) { $hiddenRoute = $this->record['route'] ?? 'retired'; $this->record = []; }
        } elseif ($this->section === 'users') {
            // Password hashes never leave the database.
            $this->records = CmsContent::query('SELECT id,login,created_at FROM users ORDER BY login,id');
        } elseif ($this->section === 'gallery') {
            $count = (int) $this->pdo->query('SELECT COUNT(*) FROM images WHERE id_gallery=40')->fetchColumn();
            $this->photoPages = max(1, (int) ceil($count / 50));
            $requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            $this->photoPage = min($this->photoPages, $requestedPage);
            $this->records = CmsContent::query('SELECT * FROM images WHERE id_gallery=40 ORDER BY queue,id LIMIT 50 OFFSET ' . (($this->photoPage - 1) * 50));
        } elseif ($this->section === 'menu') {
            $rows = CmsSite::menuRows();
            $this->menuAvailable = $rows !== null;
            $this->records = $rows ?? [];
            $this->menuPages = $this->customPages();
        } elseif ($this->section === 'media') {
            $this->media = $this->loadMedia();
            // Files sent one by one by the panel script are confirmed once, after the last one.
            $added = filter_var($_GET['added'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 500]]);
            if ($added && !$this->flash && !$this->error) { $this->flash = $this->plural($added, 'plik dodany', 'pliki dodane', 'plików dodanych') . ' do biblioteki.'; }
        }
        if ($id && in_array($this->section, ['events', 'faq', 'pages'], true) && !$this->record) {
            http_response_code(404); $this->editorAvailable = false;
            $this->error = match (true) {
                ($hiddenRoute ?? null) === 'home' => 'Stronę główną, także jej ustawienia SEO, edytujesz w sekcji „Strona główna i kontakt”.',
                isset($hiddenRoute) => 'Tej strony nie edytuje się w panelu: jej tekst nie jest wyświetlany na stronie serwisu.',
                default => 'Ten rekord już nie istnieje. Wybierz inny z listy lub dodaj nowy.',
            };
        }
    }

    private function now()
    {
        return (new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')))->format('Y-m-d H:i:s');
    }
    private function countRows($sql, $args = [])
    {
        return (int) $this->execute($sql, $args)->fetchColumn();
    }
    // The dashboard answers "what needs my attention?" with links to fix each item.
    // Views of the chosen month (?month=YYYY-MM) and the one before, with the most viewed pages and
    // events. The full version lists every page and event, also those without views.
    private function loadStats($full)
    {
        $stats = new CmsStats($this->pdo);
        $month = $stats->monthStart($_GET['month'] ?? null);
        $end = $month->modify('last day of this month');
        $previous = $month->modify('first day of previous month');
        $previousEnd = $previous->modify('last day of this month');
        $current = $stats->today->modify('first day of this month');
        $daily = $stats->daily($month);
        $counted = array_filter($daily, fn($views) => $views !== null);
        $best = $counted ? array_search(max($counted), $counted, true) : null;
        $data = [
            'stats' => $stats, 'month' => $month, 'previous' => $previous, 'daily' => $daily,
            'isCurrent' => $month == $current, 'hasPrevious' => $month > $stats->firstMonth(), 'hasNext' => $month < $current,
            'total' => array_sum($counted), 'previousTotal' => $stats->total($previous, $previousEnd),
            'today' => $month == $current ? (int) ($daily[(int) $stats->today->format('j')] ?? 0) : null,
            'average' => $counted ? array_sum($counted) / count($counted) : 0,
            'best' => $best !== null && $counted[$best] > 0 ? [$month->setDate((int) $month->format('Y'), (int) $month->format('n'), $best), $counted[$best]] : null,
            'topEvents' => $this->namedViews('event', $stats->items('event', $month, $end, 5)),
            'topPages' => $this->namedViews('page', $stats->items('page', $month, $end, 5)),
        ];
        if ($full) {
            foreach (['page', 'event'] as $kind) {
                $monthViews = $stats->itemMap($kind, $month, $end);
                $previousViews = $stats->itemMap($kind, $previous, $previousEnd);
                $allViews = $stats->itemMap($kind);
                $ids = $kind === 'event'
                    ? array_map('intval', $this->pdo->query('SELECT id FROM events')->fetchAll(PDO::FETCH_COLUMN))
                    : array_map(fn($row) => (int) $row['id'], array_filter(CmsContent::query("SELECT id,route FROM pages WHERE type='subpage'"), fn($row) => !$this->isHiddenPage($row) && !str_starts_with($row['url'] ?? '', 'sekcja-') || $row['route'] === 'home'));
                $ids = array_values(array_unique(array_merge($ids, array_keys($allViews))));
                $rows = $this->namedViews($kind, array_map(fn($id) => [$id, $monthViews[$id] ?? 0], $ids));
                foreach ($rows as &$row) { $row['previous'] = $previousViews[$row['id']] ?? 0; $row['all'] = $allViews[$row['id']] ?? 0; }
                unset($row);
                usort($rows, fn($a, $b) => [$b['views'], $b['all'], $a['name']] <=> [$a['views'], $a['all'], $b['name']]);
                $data[$kind === 'event' ? 'allEvents' : 'allPages'] = $rows;
            }
        }
        return $data;
    }
    // Adds names, languages and links to [id, views] pairs.
    private function namedViews($kind, array $pairs)
    {
        if (!$pairs) { return []; }
        $ids = array_map(fn($pair) => (int) $pair[0], $pairs);
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $records = [];
        $table = $kind === 'event' ? 'events' : 'pages';
        foreach (CmsContent::query("SELECT * FROM $table WHERE id IN ($marks)", $ids) as $row) { $records[(int) $row['id']] = $row; }
        $named = [];
        foreach ($pairs as [$id, $views]) {
            $row = $records[(int) $id] ?? null;
            $item = ['id' => (int) $id, 'views' => (int) $views, 'name' => $kind === 'event' ? 'Usunięte wydarzenie' : 'Usunięta strona', 'meta' => '', 'edit' => '', 'link' => '', 'live' => false];
            if ($row && $kind === 'event') {
                $item = array_merge($item, ['name' => $row['title'], 'meta' => $this->eventDate($row['starts_at']), 'edit' => '/admin/cms?section=events&id=' . (int) $id . '#editor', 'link' => $this->eventLink($row), 'live' => (int) $row['is_published'] === 1]);
            } elseif ($row) {
                $route = $row['route'] ?? null;
                $lang = strtoupper($this->pageLanguage($row));
                $name = match (true) { $route === 'home' => 'Strona główna', $route === 'news' => 'Z życia serwisu', isset(self::ROUTE_PAGES[$route]) => self::ROUTE_PAGES[$route][0], default => $row['title'] };
                $edit = $route === 'home' ? '/admin/cms?section=settings#seo' : ($this->isHiddenPage($row) ? '' : '/admin/cms?section=pages&id=' . (int) $id . '#editor');
                $item = array_merge($item, ['name' => $name, 'meta' => $lang, 'edit' => $edit, 'link' => $route === 'home' ? ($lang === 'EN' ? '/en' : '/') : $this->pageLink($row), 'live' => (int) $row['is_published'] === 1]);
            }
            $named[] = $item;
        }
        return $named;
    }
    public function views($number)
    {
        return $this->plural((int) $number, 'wyświetlenie', 'wyświetlenia', 'wyświetleń');
    }

    private function loadViewCounts($kind)
    {
        if ($this->editing ?? false) { return; }
        $stats = new CmsStats($this->pdo);
        $month = $stats->monthStart(null);
        $this->viewCounts = ['all' => $stats->itemMap($kind), 'month' => $stats->itemMap($kind, $month, $month->modify('last day of this month'))];
    }
    // The views column of a list row: all-time views with this month's below.
    public function viewsCell($id)
    {
        $all = $this->viewCounts['all'][(int) $id] ?? 0;
        $month = $this->viewCounts['month'][(int) $id] ?? 0;
        echo '<div class="pt-row-views" title="Wyświetlenia: łącznie ' . $all . ', w tym miesiącu ' . $month . '"><strong>' . number_format($all, 0, ',', ' ') . '</strong>'
            . '<span>' . $this->e(preg_replace('/^\S+ /', '', $this->views($all))) . '</span><small>' . $month . ' w tym miesiącu</small></div>';
    }
    // Icons from the Lucide set (ISC), inlined so they follow the text colour.
    public function icon($name)
    {
        static $cache = [];
        if (!preg_match('/^[a-z-]+$/D', $name)) { return ''; }
        if (!isset($cache[$name])) {
            $svg = (string) @file_get_contents(dirname(__DIR__) . '/admin/utils/vendor/lucide/' . $name . '.svg');
            $svg = trim(preg_replace('/<!--.*?-->/s', '', $svg));
            $cache[$name] = preg_replace('/<svg\b[^>]*>/', '<svg class="pt-icon pt-icon-' . $name . '" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">', $svg, 1);
        }
        return $cache[$name];
    }
    // The "eye" button: shows whether a page, event or question is on the site and switches it.
    public function visibilityToggle($id, $live, $name)
    {
        $live = (bool) $live;
        $label = $live ? 'Widoczne na stronie' : 'Ukryte';
        echo '<form method="post" class="pt-inline pt-visibility" data-visibility>';
        $this->csrf();
        echo '<input type="hidden" name="action" value="toggle_visibility"><input type="hidden" name="id" value="' . (int) $id . '">'
            . '<button class="pt-eye' . ($live ? ' is-live' : '') . '" aria-pressed="' . ($live ? 'true' : 'false') . '" aria-label="Widoczność na stronie: ' . $this->e($name) . '" title="' . ($live ? 'Widoczne na stronie. Kliknij, aby ukryć.' : 'Ukryte. Kliknij, aby pokazać na stronie.') . '">'
            . $this->icon('eye') . $this->icon('eye-off') . '<span class="pt-eye-text">' . $label . '</span></button></form>';
    }

    private function loadDashboard()
    {
        $now = $this->now();
        $this->stats = [
            'upcoming' => $this->countRows('SELECT COUNT(*) FROM events WHERE is_published=1 AND starts_at>=?', [$now]),
            'drafts' => $this->countRows('SELECT COUNT(*) FROM events WHERE is_published=0'),
            'photos' => $this->countRows('SELECT COUNT(*) FROM images WHERE id_gallery=40'),
            'faq' => $this->countRows('SELECT COUNT(*) FROM faq_entries WHERE is_published=1'),
            'services' => $this->countRows("SELECT COUNT(*) FROM pages WHERE is_published=1 AND parent_id=(SELECT id FROM (SELECT id FROM pages WHERE url='oferta' AND type='subpage' ORDER BY id LIMIT 1) AS offer)"),
            'pages' => $this->countRows("SELECT COUNT(*) FROM pages WHERE type='subpage' AND is_published=1 AND route IS NULL AND url NOT LIKE 'sekcja-%'"),
        ];
        $this->nextEvent = $this->execute('SELECT * FROM events WHERE is_published=1 AND starts_at>=? ORDER BY starts_at,id LIMIT 1', [$now])->fetch(PDO::FETCH_ASSOC) ?: null;
        if (empty($this->settings['phone']) && empty($this->settings['email'])) { $this->todo[] = ['Uzupełnij rzeczywisty telefon lub e-mail. Numer z makiety nie jest numerem firmy.', '/admin/cms?section=settings#contact', 'Ustaw kontakt']; }
        if (($this->settings['site_ready'] ?? '0') !== '1') { $this->todo[] = ['Indeksacja jest wyłączona do zatwierdzenia treści i danych firmy.', '/admin/cms?section=settings#seo', 'Sprawdź ustawienia']; }
        if (!$this->stats['photos']) { $this->todo[] = ['Galeria jest pusta. Dodaj własne zdjęcia realizacji.', '/admin/cms?section=gallery', 'Dodaj zdjęcia']; }

    }
    // The events module comes from the CMS and is optional: it counts as used once its list page
    // or any event is published. Until then the panel keeps it out of the menu and the summaries.
    public function eventsActive()
    {
        if ($this->eventsActive === null) {
            try {
                $this->eventsActive = $this->countRows("SELECT (SELECT COUNT(*) FROM events WHERE is_published=1) + (SELECT COUNT(*) FROM pages WHERE route='events' AND is_published=1)") > 0;
            } catch (PDOException $e) {
                // Before scripts/migrate.php adds the route column the starter site still uses the module.
                $this->eventsActive = true;
            }
        }
        return $this->eventsActive;
    }
    // Own subpages split into groups, searched by title or address and cut into pages.
    private function loadPageList()
    {
        $rows = array_values(array_filter($this->records, fn($row) => empty($row['route']) && !$this->isHiddenPage($row)));
        $offer = 0; $gallery = 0;
        foreach ($this->records as $row) {
            if (($row['url'] ?? '') === 'oferta' && empty($row['route']) && !$offer) { $offer = (int) $row['id']; }
            if (($row['route'] ?? null) === 'gallery' && $this->pageLanguage($row) === 'pl') { $gallery = (int) $row['id']; }
        }
        $groupOf = function ($row) use ($offer, $gallery) {
            $parent = (int) ($row['parent_id'] ?? 0);
            return match (true) {
                str_starts_with($row['url'] ?? '', 'sekcja-') => 'home',
                ($row['article_location'] ?? null) !== null && $row['article_location'] !== '' => 'articles',
                $offer && ((int) $row['id'] === $offer || $parent === $offer) => 'offer',
                $gallery && $parent === $gallery => 'albums',
                default => 'other',
            };
        };
        $group = is_string($_GET['group'] ?? null) && isset(self::PAGE_GROUPS[$_GET['group']]) ? $_GET['group'] : 'all';
        $search = is_string($_GET['q'] ?? null) ? trim(mb_substr($_GET['q'], 0, 100)) : '';
        $counts = array_fill_keys(array_keys(self::PAGE_GROUPS), 0);
        $found = [];
        foreach ($rows as $row) {
            if ($search !== '' && mb_stripos($row['title'] . ' ' . $row['url'], $search) === false) { continue; }
            $key = $groupOf($row);
            $counts['all']++; $counts[$key]++;
            if ($group === 'all' || $group === $key) { $found[] = $row; }
        }
        $pages = max(1, (int) ceil(count($found) / self::PAGES_PER_PAGE));
        $page = min($pages, filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1);
        return ['rows' => array_slice($found, ($page - 1) * self::PAGES_PER_PAGE, self::PAGES_PER_PAGE), 'group' => $group, 'q' => $search, 'counts' => $counts, 'found' => count($found), 'total' => count($rows), 'page' => $page, 'pages' => $pages];
    }
    // Address of the subpage list with the current group, search and page, changed as given.
    public function pageListQuery(array $change = [])
    {
        $list = $this->pageList;
        $query = array_filter(['section' => 'pages', 'group' => $list['group'] ?? 'all', 'q' => $list['q'] ?? '', 'page' => $list['page'] ?? 1], fn($value, $key) => !($key === 'group' && $value === 'all') && $value !== '' && !($key === 'page' && (int) $value === 1), ARRAY_FILTER_USE_BOTH);
        $query = array_filter(array_replace($query, $change), fn($value) => $value !== null && $value !== '');
        return '/admin/cms?' . http_build_query($query);
    }
    public function plural($number, $one, $few, $many)
    {
        $tens = $number % 100;
        $form = $number === 1 ? $one : (($number % 10 >= 2 && $number % 10 <= 4 && ($tens < 12 || $tens > 14)) ? $few : $many);
        return $number . ' ' . $form;
    }
    public function eventDate($value)
    {
        $date = new DateTimeImmutable((string) $value, new DateTimeZone('Europe/Warsaw'));
        $days = ['pon.', 'wt.', 'śr.', 'czw.', 'pt.', 'sob.', 'niedz.'];
        return $days[(int) $date->format('N') - 1] . ' ' . $date->format('d.m.Y') . ' · ' . $date->format('H:i');
    }
    public function isUpcoming($value) { return (string) $value >= $this->now(); }

    public function e($value) { return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    public function field($key, $default = '') { return $this->e($this->record[$key] ?? $default); }
    public function csrf() { echo '<input type="hidden" name="csrf" value="' . $this->e($_SESSION['cms_csrf']) . '">'; }
    public function recordLanguage()
    {
        if (isset($this->record['language']) && is_string($this->record['language'])) { return $this->record['language']; }
        return isset($this->record['category']) ? (CmsContent::languageForCategory((int) $this->record['category']) ?? 'current') : 'pl';
    }
    public function label($key)
    {
        if (preg_match('/^(.+)_(pl|en)$/D', $key, $parts) && isset(self::FIELD_LABELS[$parts[1]])) { return self::FIELD_LABELS[$parts[1]] . ' (' . strtoupper($parts[2]) . ')'; }
        return self::FIELD_LABELS[$key] ?? $key;
    }
    private function text($key, $max = 4000)
    {
        $value = $_POST[$key] ?? '';
        if (!is_string($value) || mb_strlen($value) > $max) { throw new InvalidArgumentException('Pole „' . $this->label($key) . '” jest nieprawidłowe lub zbyt długie (maks. ' . $max . ' znaków).'); }
        return trim($value);
    }
    private function required($key, $max = 4000)
    {
        $value = $this->text($key, $max);
        if ($value === '') { throw new InvalidArgumentException('Uzupełnij pole „' . $this->label($key) . '”.'); }
        return $value;
    }
    // Keywords as a tidy comma-separated list: no empty items, no repeats, one space after commas.
    private function keywords($key)
    {
        $unique = [];
        foreach (preg_split('/[,;\r\n]+/u', $this->text($key, 500)) as $word) {
            $word = trim(preg_replace('/\s+/u', ' ', $word));
            if ($word !== '') { $unique[mb_strtolower($word)] ??= $word; }
        }
        $list = implode(', ', $unique);
        if (mb_strlen($list) > 500) { throw new InvalidArgumentException('Pole „' . $this->label($key) . '” jest zbyt długie (maks. 500 znaków).'); }
        return $list;
    }
    private function checked($key)
    {
        if (!isset($_POST[$key])) { return 0; }
        if (!is_string($_POST[$key])) { throw new InvalidArgumentException('Nieprawidłowa wartość pola „' . $this->label($key) . '”.'); }
        return 1;
    }
    private function id($value, $allowNew = true)
    {
        if (!(is_int($value) || is_string($value))) { throw new InvalidArgumentException('Nieprawidłowy identyfikator rekordu.'); }
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $allowNew ? 0 : 1]]);
        if ($id === false) { throw new InvalidArgumentException('Nieprawidłowy identyfikator rekordu.'); }
        return $id;
    }
    private function integer($key, $min = 0, $max = 2147483647)
    {
        $value = filter_var($this->required($key, 20), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($value === false) { throw new InvalidArgumentException('Podaj poprawną liczbę w polu „' . $this->label($key) . '”.'); }
        return $value;
    }
    private function execute($sql, $args = []) { $stmt = $this->pdo->prepare($sql); $stmt->execute($args); return $stmt; }
    private function existing($table, $id, $extra = '')
    {
        $row = $this->execute("SELECT * FROM $table WHERE id=?$extra", [$this->id($id, false)])->fetch(PDO::FETCH_ASSOC);
        if (!$row) { throw new OutOfBoundsException('Ten rekord już nie istnieje. Odśwież listę i spróbuj ponownie.'); }
        return $row;
    }

    // Library files on the current page, after the type filter (?type=image|audio|unused) and search (?q=).
    private function loadMedia()
    {
        $filter = in_array($_GET['type'] ?? '', ['image', 'audio', 'unused'], true) ? $_GET['type'] : 'all';
        $search = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
        $data = ['available' => false, 'items' => [], 'filter' => $filter, 'q' => $search, 'page' => 1, 'pages' => 1, 'found' => 0, 'counts' => ['all' => 0, 'image' => 0, 'audio' => 0, 'unused' => 0]];
        $gallery = CmsMedia::galleryId($this->pdo);
        if (!$gallery) { return $data; }
        $data['available'] = true;
        $usage = $this->mediaUsage();
        $matching = [];
        foreach ($this->execute('SELECT id,name,title FROM images WHERE id_gallery=? ORDER BY id DESC', [$gallery])->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $kind = CmsMedia::kind($row['name']);
            $unused = empty($usage[CmsMedia::url($row['name'])]);
            $data['counts']['all']++;
            if (isset($data['counts'][$kind])) { $data['counts'][$kind]++; }
            if ($unused) { $data['counts']['unused']++; }
            if (($filter === 'unused' && !$unused) || (in_array($filter, ['image', 'audio'], true) && $kind !== $filter)) { continue; }
            if ($search !== '' && mb_stripos($row['title'] . ' ' . basename((string) $row['name']), $search) === false) { continue; }
            $matching[] = $row;
        }
        $data['found'] = count($matching);
        $data['pages'] = max(1, (int) ceil($data['found'] / self::MEDIA_PER_PAGE));
        $requested = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $data['page'] = min($data['pages'], $requested);
        foreach (array_slice($matching, ($data['page'] - 1) * self::MEDIA_PER_PAGE, self::MEDIA_PER_PAGE) as $row) { $data['items'][] = $this->mediaItem($row, $usage); }
        return $data;
    }
    private function loadMediaFilter()
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        return ['filter' => in_array($_GET['type'] ?? '', ['image', 'audio', 'unused'], true) ? $_GET['type'] : 'all', 'q' => is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '', 'page' => $page];
    }
    // Everything the panel shows about one library file.
    public function mediaItem(array $row, ?array $usage = null)
    {
        $url = CmsMedia::url($row['name']);
        $kind = CmsMedia::kind($url);
        $exists = CmsMedia::localFile($url) !== '';
        $file = dirname(__DIR__) . rawurldecode($url);
        $size = $exists && $kind === 'image' && CmsMedia::extension($url) !== 'svg' ? @getimagesize($file) : false;
        return [
            'id' => (int) $row['id'], 'title' => (string) $row['title'], 'url' => $url, 'kind' => $kind, 'label' => CmsMedia::label($url),
            'file' => basename($url), 'exists' => $exists, 'builtin' => !str_starts_with($url, '/uploads/'),
            'thumb' => $exists && $kind === 'image' ? CmsContent::photoImage($row['name'], true) : '',
            'bytes' => $exists ? (int) filesize($file) : 0, 'width' => $size[0] ?? null, 'height' => $size[1] ?? null,
            'usage' => ($usage ?? $this->mediaUsage())[$url] ?? [],
        ];
    }
    // Where each file is used, by address: [[description, panel link or ''], ...].
    private function mediaUsage()
    {
        if ($this->mediaUsage !== null) { return $this->mediaUsage; }
        $usage = [];
        $add = function ($url, $label, $link) use (&$usage) { if (is_string($url) && $url !== '') { $usage[$url][] = [$label, $link]; } };
        foreach ($this->execute('SELECT id,name FROM images WHERE id_gallery=40 ORDER BY queue,id')->fetchAll(PDO::FETCH_ASSOC) as $position => $row) {
            $add(CmsMedia::url($row['name']), 'Galeria (zdjęcie #' . ($position + 1) . ')', '/admin/cms?section=gallery&page=' . (intdiv($position, 50) + 1) . '#photo-' . (int) $row['id']);
        }
        foreach ($this->execute('SELECT id,title,poster FROM events ORDER BY starts_at DESC,id DESC')->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $add($row['poster'], 'Plakat wydarzenia „' . $row['title'] . '”', '/admin/cms?section=events&id=' . (int) $row['id'] . '#editor');
        }
        $places = ['hero_background' => ['Tło strony głównej', '#images'], 'about_image' => ['Zdjęcie sekcji „O nas”', '#images'], 'soundtrack_opus' => ['Muzyka na stronie (Opus)', '#music'], 'soundtrack_mp3' => ['Muzyka na stronie (MP3)', '#music']];
        foreach ($places as $key => [$label, $anchor]) { $add($this->settings[$key] ?? '', $label, '/admin/cms?section=settings' . $anchor); }
        foreach ($this->execute("SELECT id,title,img FROM pages WHERE img<>''")->fetchAll(PDO::FETCH_ASSOC) as $pageImage) { $add($pageImage['img'], 'Zdjęcie strony „' . $pageImage['title'] . '”', '/admin/cms?section=pages&id=' . (int)$pageImage['id']); }
        $library = CmsMedia::galleryId($this->pdo);
        if ($library) {
            $urls = array_map(fn($name) => CmsMedia::url($name), $this->execute('SELECT name FROM images WHERE id_gallery=?', [$library])->fetchAll(PDO::FETCH_COLUMN));
            foreach ($this->execute("SELECT id,title,route,category,type,content FROM pages WHERE type IN ('subpage','news') AND content LIKE '%src=%'")->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $name = !empty($row['route']) && isset(self::ROUTE_PAGES[$row['route']]) ? self::ROUTE_PAGES[$row['route']][0] : $row['title'];
                $editable = $row['type'] === 'subpage' && !$this->isHiddenPage($row);
                foreach ($urls as $url) {
                    if (str_contains((string) $row['content'], '"' . $url . '"')) { $add($url, 'Treść strony „' . $name . '” (' . strtoupper($this->pageLanguage($row)) . ')', $editable ? '/admin/cms?section=pages&id=' . (int) $row['id'] . '#editor' : ''); }
                }
            }
        }
        return $this->mediaUsage = $usage;
    }
    // The current library view (filter, search, page) for links and returns after saving.
    public function mediaQuery(array $change = [])
    {
        $query = array_filter(['section' => 'media', 'type' => $this->media['filter'] ?? 'all', 'q' => $this->media['q'] ?? '', 'page' => $this->media['page'] ?? 1], fn($value, $key) => !($key === 'type' && $value === 'all') && $value !== '' && !($key === 'page' && (int) $value === 1), ARRAY_FILTER_USE_BOTH);
        $query = array_filter(array_replace($query, $change), fn($value) => $value !== null && $value !== '');
        return '/admin/cms?' . http_build_query($query);
    }
    public function fileSize($bytes)
    {
        if ($bytes < 1024) { return $bytes . ' B'; }
        if ($bytes < 1048576) { return round($bytes / 1024) . ' KB'; }
        return str_replace('.', ',', (string) round($bytes / 1048576, 1)) . ' MB';
    }

    // Pictures sent with a form (posters, backgrounds, gallery, editor) go into the media library too.
    private function upload($file, array $kinds = ['image'])
    {
        if (!is_array($file) || !is_int($file['error'] ?? null) || $file['error'] !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
            $tooBig = is_array($file) && in_array($file['error'] ?? null, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
            throw new InvalidArgumentException($tooBig ? 'Plik przekracza limit serwera (' . $this->serverUploadLimit() . '). Wybierz mniejszy plik.' : 'Przesyłanie pliku nie powiodło się. Spróbuj ponownie.');
        }
        $original = is_string($file['name'] ?? null) ? $file['name'] : '';
        [$format] = CmsMedia::detect($file['tmp_name'], $original);
        $kind = in_array($format, ['mp3', 'opus'], true) ? 'audio' : 'image';
        if (!in_array($kind, $kinds, true)) { throw new InvalidArgumentException($kind === 'audio' ? 'Tu wybierz obraz (SVG, PNG, JPG, WebP lub AVIF), nie plik dźwiękowy.' : 'Tu wybierz plik dźwiękowy MP3 lub Opus.'); }
        $limit = $kind === 'audio' ? CmsMedia::MAX_AUDIO_BYTES : CmsMedia::MAX_IMAGE_BYTES;
        if (!is_int($file['size'] ?? null) || $file['size'] < 1 || $file['size'] > $limit) { throw new InvalidArgumentException(($kind === 'audio' ? 'Plik dźwiękowy' : 'Obraz') . ' może mieć najwyżej ' . intdiv($limit, 1048576) . ' MB.'); }
        $path = $this->storeMedia($file['tmp_name'], $format);
        $this->registerMedia($path, $original);
        return $path;
    }
    // Stores a recognised file under /uploads/media with a random name.
    private function storeMedia($source, $format)
    {
        if (in_array($format, ['jpeg', 'png', 'webp'], true)) { return $this->storeImage($source); }
        if ($format === 'avif') { return $this->storeAvif($source); }
        $content = $format === 'svg' ? CmsMedia::cleanSvg((string) file_get_contents($source)) : null;
        $path = '/uploads/media/' . bin2hex(random_bytes(12)) . '.' . $format;
        $this->mediaDirectories();
        $this->newImages[] = $path;
        $written = $content !== null ? file_put_contents(dirname(__DIR__) . $path, $content) !== false : copy($source, dirname(__DIR__) . $path);
        if (!$written) { throw new RuntimeException('Nie można zapisać pliku.'); }
        return $path;
    }
    // AVIF stays AVIF. When the server can process it, wide pictures are scaled to 1920 px like the rest.
    private function storeAvif($source)
    {
        $path = '/uploads/media/' . bin2hex(random_bytes(12)) . '.avif';
        $this->mediaDirectories();
        $this->newImages[] = $path;
        $size = getimagesize($source);
        if (function_exists('imagecreatefromavif') && function_exists('imageavif') && ($image = @imagecreatefromavif($source))) {
            try {
                if (imagesx($image) > self::MAX_IMAGE_WIDTH) {
                    $scaled = imagescale($image, self::MAX_IMAGE_WIDTH, max(1, (int) round(imagesy($image) * self::MAX_IMAGE_WIDTH / imagesx($image))));
                    if ($scaled) { imagedestroy($image); $image = $scaled; }
                }
                imagesavealpha($image, true);
                if (!imageavif($image, dirname(__DIR__) . $path, 60)) { throw new RuntimeException('Nie można zapisać zdjęcia.'); }
                return $path;
            } finally { imagedestroy($image); }
        }
        if (!$size || !copy($source, dirname(__DIR__) . $path)) { throw new RuntimeException('Nie można zapisać zdjęcia.'); }
        return $path;
    }
    private function mediaDirectories()
    {
        foreach (['/uploads/media', '/uploads/thumb/media'] as $relative) {
            $directory = dirname(__DIR__) . $relative;
            if ((!is_dir($directory) && !@mkdir($directory, 0755, true)) || !is_writable($directory)) { throw new RuntimeException('Brak dostępu do katalogu zdjęć.'); }
        }
    }
    // Adds a file to the media library once; the title starts as the original file name.
    private function registerMedia($path, $original = '')
    {
        $gallery = CmsMedia::galleryId($this->pdo);
        if (!$gallery) { return null; }
        $name = CmsMedia::nameFromUrl($path);
        $existing = $this->execute('SELECT id FROM images WHERE id_gallery=? AND name=? LIMIT 1', [$gallery, $name])->fetchColumn();
        if ($existing) { return (int) $existing; }
        $title = trim(preg_replace('/[_-]+/', ' ', pathinfo((string) $original, PATHINFO_FILENAME)));
        $queue = (int) $this->execute('SELECT COALESCE(MAX(queue),0)+1 FROM images WHERE id_gallery=?', [$gallery])->fetchColumn();
        $this->execute('INSERT INTO images (name,title,id_gallery,queue) VALUES (?,?,?,?)', [$name, mb_substr($title, 0, 255), $gallery, $queue]);
        return (int) $this->pdo->lastInsertId();
    }
    public function serverUploadLimit()
    {
        $bytes = fn($value) => (int) $value * ([ 'k' => 1024, 'm' => 1048576, 'g' => 1073741824][strtolower(substr(trim((string) $value), -1))] ?? 1);
        $limit = min(array_filter([$bytes(ini_get('upload_max_filesize')), $bytes(ini_get('post_max_size'))]) ?: [CmsMedia::MAX_AUDIO_BYTES]);
        return rtrim(rtrim(number_format($limit / 1048576, 1, ',', ''), '0'), ',') . ' MB';
    }
    // Every uploaded picture is saved as WebP. Only pictures wider than 1920 px are scaled down,
    // proportionally; narrower ones keep their size. Phone photos are turned upright first.
    private function storeImage($source)
    {
        $size = @getimagesize($source);
        if (!$size || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $size[0] * $size[1] > 24000000) { throw new InvalidArgumentException('Wybierz obraz JPG, PNG lub WebP do 24 megapikseli.'); }
        $image = @imagecreatefromstring(file_get_contents($source));
        if (!$image) { throw new InvalidArgumentException('Nie można odczytać zdjęcia.'); }
        $thumb = null;
        try {
            $image = $this->upright($image, $source, $size[2]);
            $width = imagesx($image); $height = imagesy($image);
            if ($width > self::MAX_IMAGE_WIDTH) {
                $scaled = imagescale($image, self::MAX_IMAGE_WIDTH, max(1, (int) round($height * self::MAX_IMAGE_WIDTH / $width)));
                if (!$scaled) { throw new RuntimeException('Nie można zmniejszyć zdjęcia.'); }
                imagedestroy($image); $image = $scaled;
            }
            imagepalettetotruecolor($image); imagealphablending($image, false); imagesavealpha($image, true);
            foreach (['/uploads/media', '/uploads/thumb/media'] as $relative) {
                $directory = dirname(__DIR__) . $relative;
                if ((!is_dir($directory) && !@mkdir($directory, 0755, true)) || !is_writable($directory)) { throw new RuntimeException('Brak dostępu do katalogu zdjęć.'); }
            }
            $name = 'media/' . bin2hex(random_bytes(12)) . '.webp';
            $path = '/uploads/' . $name;
            $this->newImages[] = $path;
            if (!imagewebp($image, dirname(__DIR__) . $path, 85)) { throw new RuntimeException('Nie można zapisać zdjęcia.'); }
            $thumb = imagescale($image, min(480, imagesx($image)));
            if (!$thumb) { throw new RuntimeException('Nie można utworzyć miniatury.'); }
            imagealphablending($thumb, false); imagesavealpha($thumb, true);
            if (!imagewebp($thumb, dirname(__DIR__) . '/uploads/thumb/' . $name, 80)) { throw new RuntimeException('Nie można zapisać miniatury.'); }
            return $path;
        } finally {
            if ($thumb) { imagedestroy($thumb); }
            imagedestroy($image);
        }
    }
    // Applies the EXIF orientation that phones store instead of rotating the pixels.
    private function upright($image, $source, $type)
    {
        if ($type !== IMAGETYPE_JPEG || !function_exists('exif_read_data')) { return $image; }
        $exif = @exif_read_data($source);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
        if (in_array($orientation, [2, 5, 7], true)) { imageflip($image, IMG_FLIP_HORIZONTAL); }
        if ($orientation === 4) { imageflip($image, IMG_FLIP_VERTICAL); }
        $angle = [3 => 180, 5 => 90, 6 => -90, 7 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle === 0) { return $image; }
        $rotated = imagerotate($image, $angle, 0);
        if (!$rotated) { throw new RuntimeException('Nie można obrócić zdjęcia.'); }
        imagedestroy($image);
        return $rotated;
    }
    private function optionalUpload($name, $fallback)
    {
        if (isset($_FILES[$name]) && ($_FILES[$name]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) { return $this->upload($_FILES[$name]); }
        return $fallback;
    }

    private function save()
    {
        $this->newImages = []; $this->retiredImages = [];
        try {
            $this->pdo->beginTransaction();
            $this->applyAction();
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) { $this->pdo->rollBack(); }
            foreach ($this->newImages as $path) { $this->removeOwnedImage($path); }
            throw $e;
        }
        foreach (array_unique($this->retiredImages) as $path) { $this->removeUnreferencedImage($path); }
        $this->newImages = [];
    }

    private function applyAction()
    {
        $action = $this->text('action', 40);
        $id = $this->id($_POST['id'] ?? '0');
        if ($action === 'settings' && $this->section === 'settings') {
            $values = $this->settings;
            // Profiles added later (e.g. TikTok, YouTube) are saved even before their row exists.
            foreach (array_unique(array_merge(array_keys($this->settings), array_keys(CmsContent::SOCIAL_PROFILES), ['soundtrack_opus', 'soundtrack_mp3', 'contact_sender'])) as $key) {
                if (!array_key_exists($key, $_POST) && empty($_FILES[$key . '_file']['size'])) { continue; }
                // Music: a file from the library (hidden field) or from disk; a form without it keeps the track.
                if (str_starts_with($key, 'soundtrack_')) {
                    if (!isset($_POST[$key]) && !array_key_exists($key, $this->settings)) { continue; }
                    $format = substr($key, strlen('soundtrack_'));
                    $value = isset($_POST[$key]) ? $this->text($key, 255) : (string) $this->settings[$key];
                    $file = $_FILES[$key . '_file'] ?? null;
                    if (is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) { $value = $this->upload($file, ['audio']); }
                    if ($value !== '' && (CmsContent::audio($value) === '' || CmsMedia::extension($value) !== $format)) { throw new InvalidArgumentException('Pole „' . $this->label($key) . '” przyjmuje tylko plik ' . CmsMedia::label('x.' . $format) . ' z biblioteki lub z dysku.'); }
                    if ($value !== ($this->settings[$key] ?? '')) { $this->retiredImages[] = $this->settings[$key] ?? ''; }
                    $values[$key] = $value;
                    continue;
                }
                $value = $this->text($key);
                if (in_array($key, ['email', 'contact_sender', 'booking_email'], true) && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) { throw new InvalidArgumentException('Podaj poprawny adres e-mail.'); }
                if ($key === 'phone' && $value !== '' && !preg_match('/^\+?[0-9 ()-]{7,24}$/D', $value)) { throw new InvalidArgumentException('Podaj poprawny numer telefonu.'); }
                if (str_ends_with($key, '_url') && $value !== '' && !CmsContent::safeUrl($value)) { throw new InvalidArgumentException('Odnośniki muszą być poprawnymi adresami HTTPS.'); }
                if (in_array($key, ['hero_title_pl','hero_accent_pl','hero_subtitle_pl'], true) && !in_array($key, ['hero_background', 'about_image'], true) && $value === '') { throw new InvalidArgumentException('Uzupełnij pole „' . $this->label($key) . '”.'); }
                $values[$key] = $value;
            }
            foreach (['hero_background', 'about_image'] as $key) {
                $values[$key] = $this->optionalUpload($key . '_file', $values[$key]);
                if (CmsContent::image($values[$key], '') === '') { throw new InvalidArgumentException('Wybierz istniejący obraz lub prześlij nowy.'); }
                if ($values[$key] !== $this->settings[$key]) { $this->retiredImages[] = $this->settings[$key]; }
            }
            if (($values['site_ready'] ?? '0') === '1' && trim($values['phone'] ?? '') === '' && !filter_var($values['email'] ?? '', FILTER_VALIDATE_EMAIL)) { throw new InvalidArgumentException('Przed włączeniem indeksacji uzupełnij telefon lub e-mail.'); }
            foreach ($values as $key => $value) { $this->execute('INSERT INTO settings (setting_key,value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=?', [$key, $value, $value]); }
            foreach (['pl', 'en'] as $lang) {
                $home = $this->homePage($lang);
                if ($home && isset($_POST['seo_title_' . $lang])) {
                    $this->execute('UPDATE pages SET title_seo=?,description=?,keywords=? WHERE id=?', [$this->text('seo_title_' . $lang, 255), $this->text('seo_description_' . $lang, 500), $this->keywords('seo_keywords_' . $lang), $home['id']]);
                }
            }
            $this->message = 'Strona główna i kontakt zapisane.';
        } elseif ($action === 'event' && $this->section === 'events') {
            $existing = $id ? $this->existing('events', $id) : null;
            $title = $this->required('title', 255); $slug = $this->required('slug', 160);
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug) || $slug === '6') { throw new InvalidArgumentException('Adres wydarzenia: użyj małych liter, cyfr i myślników. Adres „6” jest zarezerwowany dla listy wydarzeń.'); }
            if ($this->execute('SELECT id FROM events WHERE slug=? AND id<>?', [$slug, $id])->fetchColumn()) { throw new InvalidArgumentException('Ten adres wydarzenia jest już zajęty.'); }
            $startsAt = $this->required('starts_at', 30);
            $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $startsAt);
            $errors = DateTimeImmutable::getLastErrors();
            if (!$date || $date->format('Y-m-d\TH:i') !== $startsAt || ($errors && ($errors['warning_count'] || $errors['error_count']))) { throw new InvalidArgumentException('Podaj prawidłową datę i godzinę wydarzenia.'); }
            $genres = $_POST['genres'] ?? [];
            if (!is_array($genres) || count($genres) > count(CmsContent::GENRES)) { throw new InvalidArgumentException('Wybierz brzmienia z listy.'); }
            foreach ($genres as $genre) { if (!is_string($genre) || !in_array($genre, CmsContent::GENRES, true)) { throw new InvalidArgumentException('Wybierz brzmienia z listy.'); } }
            $ticket = $this->text('ticket_url', 1000);
            if ($ticket !== '' && !CmsContent::safeUrl($ticket)) { throw new InvalidArgumentException('Link do biletów musi być poprawnym adresem HTTPS.'); }
            $poster = $this->text('poster', 500);
            $values = [$title, $slug, $date->format('Y-m-d H:i:s'), $this->text('lineup', 500), implode(',', array_unique($genres)), $this->required('description_pl', 12000), $this->required('description_en', 12000)];
            // Saving from the editor makes an event a real part of the programme.
            $published = $this->checked('is_published'); $demo = 0;
            $poster = $this->optionalUpload('poster_file', $poster);
            if (CmsContent::image($poster, '') === '') { throw new InvalidArgumentException('Prześlij plakat lub wybierz istniejący obraz.'); }
            $values = array_merge($values, [$poster, $ticket, $published, $demo]);
            // Search settings per language; empty fields fall back to the name and description.
            foreach (['pl', 'en'] as $lang) { array_push($values, $this->text('seo_title_' . $lang, 255), $this->text('seo_description_' . $lang, 500), $this->keywords('seo_keywords_' . $lang)); }
            $columns = 'title,slug,starts_at,lineup,genres,description_pl,description_en,poster,ticket_url,is_published,is_demo,seo_title_pl,seo_description_pl,seo_keywords_pl,seo_title_en,seo_description_en,seo_keywords_en';
            if ($id) {
                $values[] = $id;
                $this->execute('UPDATE events SET ' . implode('=?,', explode(',', $columns)) . '=? WHERE id=?', $values);
                if ($poster !== $existing['poster']) { $this->retiredImages[] = $existing['poster']; }
            } else { $this->execute('INSERT INTO events (' . $columns . ') VALUES (' . implode(',', array_fill(0, count($values), '?')) . ')', $values); }
            $this->message = $published ? 'Wydarzenie „' . $title . '” zapisane i widoczne na stronie.' : 'Wydarzenie „' . $title . '” zapisane jako nieopublikowane. Na stronie pojawi się po włączeniu „Pokaż na stronie”.';
        } elseif ($action === 'duplicate' && $this->section === 'events') {
            $row = $this->existing('events', $id);
            $base = substr($row['slug'], 0, 150) . '-kopia';
            $slug = $base;
            for ($n = 2; $this->execute('SELECT id FROM events WHERE slug=?', [$slug])->fetchColumn(); $n++) { $slug = $base . '-' . $n; }
            // Keywords usually fit the next edition; the search title and description are written anew.
            $this->execute('INSERT INTO events (title,slug,starts_at,lineup,genres,description_pl,description_en,poster,ticket_url,is_published,is_demo,seo_keywords_pl,seo_keywords_en) VALUES (?,?,?,?,?,?,?,?,?,0,0,?,?)', [mb_substr($row['title'] . ' (kopia)', 0, 255), $slug, $row['starts_at'], $row['lineup'], $row['genres'], $row['description_pl'], $row['description_en'], $row['poster'], $row['ticket_url'], $row['seo_keywords_pl'] ?? '', $row['seo_keywords_en'] ?? '']);
            $copy = (int) $this->pdo->lastInsertId();
            $this->message = 'Utworzono nieopublikowaną kopię. Zmień nazwę i datę, a potem opublikuj.';
            $this->redirect = '/admin/cms?section=events&id=' . $copy . '#editor';
        } elseif ($action === 'faq' && $this->section === 'faq') {
            $existing = $id ? $this->existing('faq_entries', $id) : null;
            // Order is managed with arrows; a new question goes to the end of the list.
            if (isset($_POST['sort_order'])) { $order = $this->integer('sort_order'); }
            else { $order = $existing ? (int) $existing['sort_order'] : $this->countRows('SELECT COALESCE(MAX(sort_order),-1)+1 FROM faq_entries'); }
            $values = [$this->required('question_pl', 500), $this->required('answer_pl', 10000), $this->text('question_en', 500), $this->text('answer_en', 10000), $order, $this->checked('is_published')];
            if ($id) { $values[] = $id; $this->execute('UPDATE faq_entries SET question_pl=?,answer_pl=?,question_en=?,answer_en=?,sort_order=?,is_published=? WHERE id=?', $values); }
            else { $this->execute('INSERT INTO faq_entries (question_pl,answer_pl,question_en,answer_en,sort_order,is_published) VALUES (?,?,?,?,?,?)', $values); }
            $this->message = $values[5] ? 'Pytanie zapisane i widoczne na stronie.' : 'Pytanie zapisane jako ukryte.';
        } elseif ($action === 'reorder_faq' && $this->section === 'faq') {
            // The whole list in its new order, as dragged in the panel.
            $order = $_POST['order'] ?? null;
            if (!is_array($order) || count($order) < 2 || count($order) > 500) { throw new InvalidArgumentException('Nieprawidłowa kolejność pytań. Odśwież listę.'); }
            $ids = [];
            foreach ($order as $value) {
                $questionId = $this->id($value, false);
                if (isset($ids[$questionId])) { throw new InvalidArgumentException('Nieprawidłowa kolejność pytań. Odśwież listę.'); }
                $ids[$questionId] = true;
            }
            $ids = array_keys($ids);
            $all = array_map('intval', $this->execute('SELECT id FROM faq_entries')->fetchAll(PDO::FETCH_COLUMN));
            sort($all);
            $sorted = $ids;
            sort($sorted);
            if ($sorted !== $all) { throw new OutOfBoundsException('Lista pytań zmieniła się w międzyczasie. Odśwież stronę i spróbuj ponownie.'); }
            $update = $this->pdo->prepare('UPDATE faq_entries SET sort_order=? WHERE id=?');
            foreach ($ids as $position => $questionId) { $update->execute([$position + 1, $questionId]); }
            $this->message = 'Kolejność pytań zapisana.';
            $this->payload = ['order' => $ids];
        } elseif ($action === 'move_faq' && $this->section === 'faq') {
            $this->existing('faq_entries', $id);
            $this->move('faq_entries', 'sort_order', '', $id, $this->text('direction', 10));
            $this->message = 'Kolejność pytań zmieniona.';
            $this->redirect = '/admin/cms?section=faq#faq-' . $id;
        } elseif ($action === 'page' && $this->section === 'pages') {
            $existing = $id ? $this->existing('pages', $id, " AND type='subpage'") : null;
            if ($existing && $this->isHiddenPage($existing)) { throw new OutOfBoundsException('Tej strony nie edytuje się w panelu.'); }
            $route = $existing['route'] ?? null;
            $list = $route && (self::ROUTE_PAGES[$route][2] ?? 'text') === 'list';
            // Site pages keep their language; lists keep the text the site builds for them.
            if ($route) { $_POST['language'] = 'current'; }
            $title = $list && $route !== 'gallery' ? $existing['title'] : $this->required('title', 255);
            $url = $this->required('url', 160);
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $url)) { throw new InvalidArgumentException('Adres strony: użyj małych liter, cyfr i myślników.'); }
            $ownAlias = $route && in_array($url, CmsSite::routeAliases()[$route] ?? [], true);
            if ((!$existing || $url !== $existing['url']) && !$ownAlias && in_array($url, CmsSite::reservedPageSlugs(), true)) { throw new InvalidArgumentException('Ten adres jest zarezerwowany dla innej sekcji strony. Wybierz inny.'); }
            // One address per page; only the two language versions of a site page may share it.
            foreach ($this->execute('SELECT id,route FROM pages WHERE url=? AND id<>?', [$url, $id])->fetchAll(PDO::FETCH_ASSOC) as $other) {
                if (!$route || $other['route'] !== $route) { throw new InvalidArgumentException('Ten adres strony jest już zajęty.'); }
            }
            if ($list) { $content = (string) $existing['content']; }
            else {
                $content = $this->cleanHtml($this->required('content', 60000));
                if ($content === '') { throw new InvalidArgumentException('Dodaj treść podstrony.'); }
                if (strlen($content) > 65535) { throw new InvalidArgumentException('Treść jest zbyt obszerna. Skróć ją lub podziel na kilka podstron.'); }
            }
            $language = $this->text('language', 10);
            if ($language === '' && $existing) { $language = 'current'; } // Existing older forms preserve their language.
            if ($language === 'current' && $existing) { $category = (int) $existing['category']; }
            elseif (in_array($language, ['pl', 'en'], true)) { $category = CmsContent::languageCategoryId($language); }
            else { throw new InvalidArgumentException('Wybierz język podstrony.'); }
            $published = $list ? 1 : $this->checked('is_published');
            $values = [$title, $this->text('title_seo', 255), $content, $url, $this->text('description', 1500), $this->keywords('keywords'), $published, $category];
            if ($id) { $values[] = $id; $this->execute("UPDATE pages SET title=?,title_seo=?,content=?,url=?,description=?,keywords=?,is_published=?,category=? WHERE id=? AND type='subpage'", $values); }
            else { $this->execute("INSERT INTO pages (title,title_seo,content,url,description,keywords,is_published,category,show_in_menu,who_fill,type) VALUES (?,?,?,?,?,?,?,?,0,1,'subpage')", $values); }
            $pageId = $id ?: (int) $this->pdo->lastInsertId();
            $parent = $this->id($_POST['parent_id'] ?? (string) ($existing['parent_id'] ?? 0));
            $seen = [$pageId => true]; $ancestor = $parent;
            while ($ancestor) {
                if (isset($seen[$ancestor])) { throw new InvalidArgumentException('Strona nie może być własnym przodkiem.'); }
                $seen[$ancestor] = true;
                $parentRow = $this->existing('pages', $ancestor, " AND type='subpage'");
                if (str_starts_with($parentRow['url'], 'sekcja-')) { throw new InvalidArgumentException('Sekcja strony głównej nie może być stroną nadrzędną.'); }
                if ((int) $parentRow['category'] !== $category) { throw new InvalidArgumentException('Strona nadrzędna musi mieć ten sam język.'); }
                $ancestor = (int) ($parentRow['parent_id'] ?? 0);
            }
            $image = array_key_exists('page_image', $_POST) ? $this->text('page_image', 255) : (string) ($existing['img'] ?? '');
            $image = $this->optionalUpload('page_image_file', $image);
            if ($image !== '' && CmsContent::image($image, '') === '') { throw new InvalidArgumentException('Wybierz istniejące zdjęcie.'); }
            if (isset($_POST['noindex_fields'])) { $this->execute('UPDATE pages SET is_hide=? WHERE id=?', [$this->checked('noindex'),$pageId]); }
            // Short description: the lead under the heading of main subpages and the text of offer cards.
            if (array_key_exists('content_short', $_POST)) { $short = $this->text('content_short', 400); $this->execute('UPDATE pages SET content_short=? WHERE id=?', [$short === '' ? null : $short, $pageId]); }
            $this->execute('UPDATE pages SET parent_id=?,img=?,img_title=? WHERE id=?', [$parent ?: null,$image,array_key_exists('page_image_alt', $_POST) ? $this->text('page_image_alt',255) : (string) ($existing['img_title'] ?? ''),$pageId]);

            // The "Menu" group of the editor: show the page in the main menu and/or the footer.
            if (isset($_POST['menu_fields']) && CmsSite::menuRows() !== null) { $route ? $this->placeInMenus('route', $route) : $this->placeInMenus('page', (string) $pageId); }
            $name = $route ? self::ROUTE_PAGES[$route][0] . ' (' . strtoupper(CmsContent::languageForCategory($category) ?? '') . ')' : $title;
            $this->message = 'Strona „' . $name . '” zapisana' . ($published ? '.' : ' jako ukryta.');
            if ($route && $url !== $existing['url']) { $this->message .= ' Nowy adres: /' . $url . '. Menu, stopka i linki na stronie już go używają, a stary adres nadal działa.'; }
        } elseif ($action === 'editor_image' && $this->section === 'pages') {
            // Images added in the content editor: the same WebP conversion and size rules as other uploads.
            if (!isset($_FILES['file'])) { throw new InvalidArgumentException('Wybierz zdjęcie do wstawienia.'); }
            $this->payload = ['location' => $this->upload($_FILES['file'])];
            $this->message = 'Zdjęcie dodane do treści.';
        } elseif ($action === 'delete_page' && $this->section === 'pages') {
            $row = $this->existing('pages', $id, " AND type='subpage'");
            if (!empty($row['route']) || $this->isHiddenPage($row)) { throw new InvalidArgumentException('Tej strony nie można usunąć, bo korzysta z niej strona serwisu.'); }
            $this->execute('UPDATE pages SET parent_id=NULL WHERE parent_id=?', [$id]);
            $this->execute("DELETE FROM pages WHERE id=? AND type='subpage'", [$id]);
            if (CmsSite::menuRows() !== null) { $this->execute("DELETE FROM menu_items WHERE kind='page' AND target=?", [(string) $id]); }
            $this->message = 'Podstrona „' . $row['title'] . '” usunięta.';
        } elseif ($action === 'user_add' && $this->section === 'users') {
            $login = $this->required('login', 255);
            if (!filter_var($login, FILTER_VALIDATE_EMAIL)) { throw new InvalidArgumentException('Login musi być adresem e-mail. Dzięki temu można samodzielnie odzyskać hasło.'); }
            if ($this->countRows('SELECT COUNT(*) FROM users WHERE login=?', [$login])) { throw new InvalidArgumentException('Konto z tym adresem już istnieje.'); }
            $this->execute('INSERT INTO users (login,password) VALUES (?,?)', [$login, password_hash($this->newPassword(), PASSWORD_DEFAULT)]);
            $this->message = 'Konto ' . $login . ' utworzone. Przekaż hasło tej osobie bezpiecznym kanałem.';
        } elseif ($action === 'user_password' && $this->section === 'users') {
            $row = $this->existing('users', $id);
            $this->execute('UPDATE users SET password=?,password_hash_link=NULL,hash_expire=NULL WHERE id=?', [password_hash($this->newPassword(), PASSWORD_DEFAULT), $id]);
            $this->message = 'Hasło konta ' . $row['login'] . ' zmienione.';
        } elseif ($action === 'user_delete' && $this->section === 'users') {
            $row = $this->existing('users', $id);
            if (hash_equals((string) $row['login'], (string) ($_SESSION['login'] ?? ''))) { throw new InvalidArgumentException('Nie możesz usunąć konta, na którym jesteś zalogowany.'); }
            if ($this->countRows('SELECT COUNT(*) FROM users') <= 1) { throw new InvalidArgumentException('To ostatnie konto. Panel musi mieć przynajmniej jedno.'); }
            $this->execute('DELETE FROM users WHERE id=?', [$id]);
            $this->message = 'Konto ' . $row['login'] . ' usunięte.';
        } elseif ($action === 'gallery' && $this->section === 'gallery') {
            if (!isset($_FILES['photos']['name']) || !is_array($_FILES['photos']['name']) || count($_FILES['photos']['name']) < 1 || count($_FILES['photos']['name']) > 25) { throw new InvalidArgumentException('Wybierz od 1 do 25 zdjęć.'); }
            $title = $this->text('photo_title', 255);
            $queue = (int) $this->pdo->query('SELECT COALESCE(MAX(queue),0) FROM images WHERE id_gallery=40')->fetchColumn();
            foreach ($_FILES['photos']['name'] as $i => $name) {
                $file = [];
                foreach (['name', 'tmp_name', 'size', 'error'] as $key) { $file[$key] = $_FILES['photos'][$key][$i] ?? null; }
                $path = $this->upload($file);
                $this->execute('INSERT INTO images (name,title,id_gallery,queue) VALUES (?,?,40,?)', [substr($path, strlen('/uploads/')), $title, ++$queue]);
            }
            $added = count($_FILES['photos']['name']);
            $this->message = $this->plural($added, 'zdjęcie dodane', 'zdjęcia dodane', 'zdjęć dodanych') . ' na koniec galerii.';
            $this->redirect = '/admin/cms?section=gallery&page=' . max(1, (int) ceil($this->countRows('SELECT COUNT(*) FROM images WHERE id_gallery=40') / 50));
        } elseif ($action === 'gallery_from_library' && $this->section === 'gallery') {
            // Pictures chosen in the library window join the end of the gallery; the files are shared.
            $ids = $_POST['ids'] ?? null;
            $library = (int) CmsMedia::galleryId($this->pdo);
            if (!$library || !is_array($ids) || count($ids) < 1 || count($ids) > 50) { throw new InvalidArgumentException('Wybierz od 1 do 50 zdjęć z biblioteki.'); }
            $queue = (int) $this->pdo->query('SELECT COALESCE(MAX(queue),0) FROM images WHERE id_gallery=40')->fetchColumn();
            $added = 0; $present = 0; $seen = [];
            foreach ($ids as $value) {
                $row = $this->existing('images', $value, ' AND id_gallery=' . $library);
                if (isset($seen[$row['id']])) { continue; }
                $seen[$row['id']] = true;
                $url = CmsMedia::url($row['name']);
                if (CmsMedia::localFile($url, ['image']) === '') { throw new InvalidArgumentException('Plik „' . ($row['title'] ?: basename($url)) . '” nie jest obrazem dostępnym na serwerze.'); }
                if ($this->execute('SELECT id FROM images WHERE id_gallery=40 AND name=? LIMIT 1', [$row['name']])->fetchColumn()) { $present++; continue; }
                $this->execute('INSERT INTO images (name,title,id_gallery,queue) VALUES (?,?,40,?)', [$row['name'], $row['title'], ++$queue]);
                $added++;
            }
            $this->message = ($added ? $this->plural($added, 'zdjęcie dodane', 'zdjęcia dodane', 'zdjęć dodanych') . ' z biblioteki na koniec galerii.' : 'Nic nie dodano.') . ($present ? ' ' . $this->plural($present, 'zdjęcie już było', 'zdjęcia już były', 'zdjęć już było') . ' w galerii.' : '');
            $this->redirect = '/admin/cms?section=gallery&page=' . max(1, (int) ceil($this->countRows('SELECT COUNT(*) FROM images WHERE id_gallery=40') / 50));
        } elseif ($action === 'photo' && $this->section === 'gallery') {
            $row = $this->existing('images', $id, ' AND id_gallery=40');
            $queue = isset($_POST['queue']) ? $this->integer('queue', -2147483648) : (int) $row['queue'];
            $this->execute('UPDATE images SET title=?,queue=? WHERE id=? AND id_gallery=40', [$this->text('title', 255), $queue, $id]);
            $this->message = 'Podpis zdjęcia zapisany.';
            $this->redirect = $this->galleryReturn($id);
        } elseif ($action === 'move_photo' && $this->section === 'gallery') {
            $this->existing('images', $id, ' AND id_gallery=40');
            $this->move('images', 'queue', ' AND id_gallery=40', $id, $this->text('direction', 10));
            $this->message = 'Kolejność zdjęć zmieniona.';
            $this->redirect = $this->galleryReturn($id);
        } elseif ($action === 'toggle_visibility' && $this->section === 'menu') {
            $row = $this->existing('menu_items', $id);
            $published = 1 - (int) $row['is_visible'];
            $this->execute('UPDATE menu_items SET is_visible=? WHERE id=?', [$published, $id]);
            $info = $this->menuItem($row);
            $this->message = 'Pozycja „' . ($info['pl'] ?: $info['defaults'][0] ?: $info['en'] ?: $info['defaults'][1]) . '” ' . ($published ? 'jest teraz widoczna w menu.' : 'jest teraz ukryta.');
            $this->payload = ['published' => (bool) $published];
            $this->redirect = '/admin/cms?section=menu#item-' . $id;
        } elseif ($action === 'menu_add' && $this->section === 'menu') {
            if (CmsSite::menuRows() === null) { throw new InvalidArgumentException('Menu wymaga aktualizacji bazy (php scripts/migrate.php).'); }
            $menu = $this->menuName($_POST['menu'] ?? null);
            [$kind, $target] = $this->menuTarget($this->text('target', 40));
            [$pl, $en] = $this->menuLabels($kind);
            if ($kind !== 'link' && $this->countRows('SELECT COUNT(*) FROM menu_items WHERE menu=? AND kind=? AND target=?', [$menu, $kind, $target])) { throw new InvalidArgumentException('Ta strona już jest w tym menu.'); }
            $order = (int) $this->execute('SELECT COALESCE(MAX(sort_order),0)+1 FROM menu_items WHERE menu=?', [$menu])->fetchColumn();
            $this->execute('INSERT INTO menu_items (menu,kind,target,label_pl,label_en,sort_order,new_tab) VALUES (?,?,?,?,?,?,?)', [$menu, $kind, $target, $pl, $en, $order, $kind === 'link' ? $this->checked('new_tab') : 0]);
            $newId = (int) $this->pdo->lastInsertId();
            $this->message = 'Pozycja dodana na koniec: ' . CmsSite::MENUS[$menu] . '.';
            $this->redirect = '/admin/cms?section=menu#item-' . $newId;
        } elseif ($action === 'menu_save' && $this->section === 'menu') {
            $row = $this->existing('menu_items', $id);
            [$pl, $en] = $this->menuLabels($row['kind']);
            $target = $row['kind'] === 'link' ? $this->menuTarget('link')[1] : $row['target'];
            $this->execute('UPDATE menu_items SET label_pl=?,label_en=?,target=?,new_tab=? WHERE id=?', [$pl, $en, $target, $row['kind'] === 'link' ? $this->checked('new_tab') : 0, $id]);
            $this->message = 'Pozycja menu zapisana.';
            $this->redirect = '/admin/cms?section=menu#item-' . $id;
        } elseif ($action === 'menu_delete' && $this->section === 'menu') {
            $row = $this->existing('menu_items', $id);
            $this->execute('DELETE FROM menu_items WHERE id=?', [$id]);
            $this->message = 'Pozycja usunięta z menu: ' . (CmsSite::MENUS[$row['menu']] ?? '') . '. Sama strona się nie zmienia.';
            $this->redirect = '/admin/cms?section=menu#menu-' . $row['menu'];
        } elseif ($action === 'move_menu' && $this->section === 'menu') {
            $row = $this->existing('menu_items', $id);
            $this->move('menu_items', 'sort_order', ' AND menu=' . $this->pdo->quote($row['menu']), $id, $this->text('direction', 10));
            $this->message = 'Kolejność menu zmieniona.';
            $this->redirect = '/admin/cms?section=menu#item-' . $id;
        } elseif ($action === 'reorder_menu' && $this->section === 'menu') {
            // One whole menu in its new order, as dragged in the panel.
            $menu = $this->menuName($_POST['menu'] ?? null);
            $order = $_POST['order'] ?? null;
            if (!is_array($order) || count($order) < 2 || count($order) > 100) { throw new InvalidArgumentException('Nieprawidłowa kolejność menu. Odśwież stronę.'); }
            $ids = [];
            foreach ($order as $value) {
                $itemId = $this->id($value, false);
                if (isset($ids[$itemId])) { throw new InvalidArgumentException('Nieprawidłowa kolejność menu. Odśwież stronę.'); }
                $ids[$itemId] = true;
            }
            $ids = array_keys($ids);
            $all = array_map('intval', $this->execute('SELECT id FROM menu_items WHERE menu=?', [$menu])->fetchAll(PDO::FETCH_COLUMN));
            $sorted = $ids; sort($sorted); sort($all);
            if ($sorted !== $all) { throw new OutOfBoundsException('Menu zmieniło się w międzyczasie. Odśwież stronę i spróbuj ponownie.'); }
            $update = $this->pdo->prepare('UPDATE menu_items SET sort_order=? WHERE id=? AND menu=?');
            foreach ($ids as $position => $itemId) { $update->execute([$position + 1, $itemId, $menu]); }
            $this->message = 'Kolejność zapisana: ' . CmsSite::MENUS[$menu] . '.';
            $this->payload = ['order' => $ids];
        } elseif ($action === 'toggle_visibility' && in_array($this->section, ['events', 'pages', 'faq'], true)) {
            // One click on the eye publishes or hides a record without opening its editor.
            if ($this->section === 'events') {
                $row = $this->existing('events', $id);
                $published = 1 - (int) $row['is_published'];
                $this->execute('UPDATE events SET is_published=? WHERE id=?', [$published, $id]);
                $this->message = 'Wydarzenie „' . $row['title'] . '” ' . ($published ? 'jest teraz widoczne na stronie.' : 'jest teraz nieopublikowane.');
            } elseif ($this->section === 'pages') {
                $row = $this->existing('pages', $id, " AND type='subpage'");
                if ($this->isHiddenPage($row)) { throw new OutOfBoundsException('Tej strony nie edytuje się w panelu.'); }
                if (!empty($row['route']) && (self::ROUTE_PAGES[$row['route']][2] ?? '') === 'list') { throw new InvalidArgumentException('Ta lista jest zawsze widoczna na stronie.'); }
                $published = 1 - (int) $row['is_published'];
                $this->execute("UPDATE pages SET is_published=? WHERE id=? AND type='subpage'", [$published, $id]);
                $name = !empty($row['route']) ? self::ROUTE_PAGES[$row['route']][0] . ' (' . strtoupper($this->pageLanguage($row)) . ')' : $row['title'];
                $this->message = 'Strona „' . $name . '” ' . ($published ? 'jest teraz widoczna na stronie.' : 'jest teraz ukryta.');
            } else {
                $row = $this->existing('faq_entries', $id);
                $published = 1 - (int) $row['is_published'];
                $this->execute('UPDATE faq_entries SET is_published=? WHERE id=?', [$published, $id]);
                $this->message = 'Pytanie „' . mb_strimwidth($row['question_pl'], 0, 60, '…') . '” ' . ($published ? 'jest teraz widoczne na stronie.' : 'jest teraz ukryte.');
            }
            $this->payload = ['published' => (bool) $published];
            $this->redirect = '/admin/cms?section=' . $this->section . ($this->section === 'faq' ? '#faq-' : '#row-') . $id;
        } elseif ($action === 'reorder_photos' && $this->section === 'gallery') {
            // Photos dragged into a new order: they take the places they held, in the new order.
            $order = $_POST['order'] ?? null;
            if (!is_array($order) || count($order) < 2 || count($order) > 50) { throw new InvalidArgumentException('Nieprawidłowa kolejność zdjęć. Odśwież galerię.'); }
            $moved = [];
            foreach ($order as $value) {
                $photoId = $this->id($value, false);
                if (isset($moved[$photoId])) { throw new InvalidArgumentException('Nieprawidłowa kolejność zdjęć. Odśwież galerię.'); }
                $moved[$photoId] = true;
            }
            $moved = array_keys($moved);
            $all = array_map('intval', $this->execute('SELECT id FROM images WHERE id_gallery=40 ORDER BY queue,id')->fetchAll(PDO::FETCH_COLUMN));
            $places = [];
            foreach ($moved as $photoId) {
                $place = array_search($photoId, $all, true);
                if ($place === false) { throw new OutOfBoundsException('Część zdjęć już nie istnieje. Odśwież galerię.'); }
                $places[] = $place;
            }
            sort($places);
            foreach ($places as $index => $place) { $all[$place] = $moved[$index]; }
            $update = $this->pdo->prepare('UPDATE images SET queue=? WHERE id=? AND id_gallery=40');
            $positions = [];
            foreach ($all as $index => $photoId) { $update->execute([$index + 1, $photoId]); $positions[$photoId] = $index + 1; }
            $this->message = 'Kolejność zdjęć zapisana.';
            $this->payload = ['positions' => array_intersect_key($positions, array_flip($moved)), 'total' => count($all)];
        } elseif ($action === 'delete_photo' && $this->section === 'gallery') {
            $row = $this->existing('images', $id, ' AND id_gallery=40');
            $this->execute('DELETE FROM images WHERE id=? AND id_gallery=40', [$id]);
            $this->retiredImages[] = '/uploads/' . $row['name'];
            $this->message = 'Zdjęcie usunięte z galerii.';
            $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
            $this->redirect = '/admin/cms?section=gallery&page=' . $page;
        } elseif ($action === 'media_upload' && $this->section === 'media') {
            // The panel script sends one file per request; without it the form sends up to 25 at once.
            $files = $_FILES['files'] ?? null;
            if (!CmsMedia::galleryId($this->pdo)) { throw new InvalidArgumentException('Biblioteka mediów wymaga aktualizacji bazy (php scripts/migrate.php).'); }
            if (!is_array($files) || !is_array($files['name'] ?? null) || count($files['name']) < 1 || count($files['name']) > 25) { throw new InvalidArgumentException('Wybierz od 1 do 25 plików.'); }
            // The library window of an image field accepts only images; a music field only sound.
            $kind = $this->text('kind', 10);
            $kinds = in_array($kind, ['image', 'audio'], true) ? [$kind] : ['image', 'audio'];
            $items = [];
            foreach (array_keys($files['name']) as $i) {
                $file = [];
                foreach (['name', 'tmp_name', 'size', 'error'] as $key) { $file[$key] = $files[$key][$i] ?? null; }
                try { $path = $this->upload($file, $kinds); }
                catch (InvalidArgumentException $e) { throw new InvalidArgumentException((is_string($file['name']) ? $file['name'] . ': ' : '') . $e->getMessage()); }
                $row = $this->execute('SELECT id,name,title FROM images WHERE id_gallery=? AND name=?', [CmsMedia::galleryId($this->pdo), CmsMedia::nameFromUrl($path)])->fetch(PDO::FETCH_ASSOC);
                $items[] = $this->mediaItem($row, []);
            }
            $this->message = $this->plural(count($items), 'plik dodany', 'pliki dodane', 'plików dodanych') . ' do biblioteki.';
            $this->payload = ['items' => $items];
            $this->redirect = '/admin/cms?section=media';
        } elseif ($action === 'media_title' && $this->section === 'media') {
            $this->existing('images', $id, ' AND id_gallery=' . (int) CmsMedia::galleryId($this->pdo));
            $this->execute('UPDATE images SET title=? WHERE id=?', [$this->text('title', 255), $id]);
            $this->message = 'Nazwa pliku zapisana.';
            $this->media = $this->loadMediaFilter();
            $this->redirect = $this->mediaQuery() . '#media-' . $id;
        } elseif ($action === 'media_delete' && $this->section === 'media') {
            $row = $this->existing('images', $id, ' AND id_gallery=' . (int) CmsMedia::galleryId($this->pdo));
            $url = CmsMedia::url($row['name']);
            $usage = $this->mediaUsage()[$url] ?? [];
            if ($usage) { throw new InvalidArgumentException('Ten plik jest używany: ' . implode(', ', array_column($usage, 0)) . '. Najpierw wybierz tam inny plik.'); }
            $this->execute('DELETE FROM images WHERE id=?', [$id]);
            $this->retiredImages[] = $url;
            $this->message = str_starts_with($url, '/uploads/') ? 'Plik „' . ($row['title'] ?: basename($url)) . '” usunięty.' : 'Plik „' . ($row['title'] ?: basename($url)) . '” usunięty z biblioteki. Należy do plików strony, więc zostaje na serwerze.';
            $this->media = $this->loadMediaFilter();
            $this->redirect = $this->mediaQuery();
        } elseif ($action === 'delete' && in_array($this->section, ['events', 'faq'], true)) {
            $table = $this->section === 'events' ? 'events' : 'faq_entries';
            $row = $this->existing($table, $id);
            $this->execute("DELETE FROM $table WHERE id=?", [$id]);
            if ($this->section === 'events') { $this->retiredImages[] = $row['poster']; }
            $this->message = $this->section === 'events' ? 'Wydarzenie „' . $row['title'] . '” usunięte.' : 'Pytanie usunięte.';
        } else { throw new InvalidArgumentException('Nieznana operacja. Odśwież panel.'); }
    }

    // Same rules as the password reset form.
    private function newPassword()
    {
        $password = $_POST['password'] ?? '';
        $confirmation = $_POST['password_confirmation'] ?? '';
        if (!is_string($password) || !is_string($confirmation) || mb_strlen($password) < 12 || mb_strlen($password) > 64 || strlen($password) > 72) {
            throw new InvalidArgumentException('Hasło musi mieć od 12 do 64 znaków.');
        }
        if (!hash_equals($password, $confirmation)) { throw new InvalidArgumentException('Wpisane hasła muszą być takie same.'); }
        return $password;
    }
    private function homePage($lang)
    {
        try {
            return $this->execute("SELECT * FROM pages WHERE route='home' AND category=? LIMIT 1", [CmsContent::languageCategoryId($lang)])->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Before the migration: the start page records the site has always used.
            return $this->execute('SELECT * FROM pages WHERE id=?', [$lang === 'en' ? 93 : 1])->fetch(PDO::FETCH_ASSOC);
        }
    }
    public function isHiddenPage($row)
    {
        return in_array((int) $row['id'], self::HIDDEN_PAGES, true) || in_array($row['route'] ?? null, self::HIDDEN_ROUTES, true);
    }
    public function pageById($id)
    {
        foreach ($this->records as $row) { if ((int) $row['id'] === (int) $id) { return $row; } }
        return null;
    }
    // The record of a site page in one language, from the loaded list of pages.
    public function routeRecord($route, $lang)
    {
        foreach ($this->records as $row) {
            if (($row['route'] ?? null) === $route && CmsContent::languageForCategory((int) $row['category']) === $lang) { return $row; }
        }
        return null;
    }
    public function pageLanguage($row)
    {
        return CmsContent::languageForCategory((int) ($row['category'] ?? 0)) === 'en' ? 'en' : 'pl';
    }
    // Public address of a page, as the site links to it.
    public function pageLink($row)
    {
        $lang = $this->pageLanguage($row);
        if (!empty($row['route'])) {
            $this->routePages ??= CmsSite::routePages();
            return CmsSite::routePath($this->routePages, $row['route'], $lang) ?? '/' . rawurlencode($row['url']);
        }
        if (str_starts_with($row['url'] ?? '', 'sekcja-')) { return '/#' . substr($row['url'],7); }
        return PogbudUrls::pagePath($row) . ($lang === 'en' ? '?lang=en' : '');
    }
    // Address of the events list in a language; event pages live under it.
    public function eventsPath($lang)
    {
        $this->routePages ??= CmsSite::routePages();
        $path = CmsSite::routePath($this->routePages, 'events', $lang) ?? ($lang === 'en' ? '/events' : '/imprezy');
        return explode('?', $path, 2)[0];
    }
    public function eventLink($row, $lang = 'pl')
    {
        $this->routePages ??= CmsSite::routePages();
        $path = CmsSite::routePath($this->routePages, 'events', $lang) ?? ($lang === 'en' ? '/events' : '/imprezy');
        $parts = explode('?', $path, 2);
        return $parts[0] . '/' . rawurlencode((string) $row['slug']) . (isset($parts[1]) ? '?' . $parts[1] : '');
    }
    // What the site shows in search results when the search fields are left empty.
    public function seoDefaults($row)
    {
        $lang = $this->pageLanguage($row);
        $route = $row['route'] ?? 'page';
        return [CmsSite::defaultTitle($route, $lang, $row['title'] ?? ''), CmsSite::defaultDescription($route, $lang, $this->settings)];
    }
    // Own subpages (not club pages), for the menu.
    public function customPages()
    {
        try { $rows = CmsContent::query("SELECT id,title,url,category,is_published,route FROM pages WHERE type='subpage' AND route IS NULL ORDER BY category,title,id"); }
        catch (PDOException $e) { return []; }
        return array_values(array_filter($rows, fn($row) => !$this->isHiddenPage($row) && !str_starts_with($row['url'] ?? '', 'sekcja-')));
    }
    // Which menus link to a club page ('route', route) or an own subpage ('page', id): [menu => visible].
    public function menuPlaces($kind, $target)
    {
        if ($this->menuIndex === null) {
            $this->menuIndex = [];
            foreach (CmsSite::menuRows() ?? [] as $row) { $this->menuIndex[$row['kind'] . ':' . $row['target']][$row['menu']] = ($this->menuIndex[$row['kind'] . ':' . $row['target']][$row['menu']] ?? false) || (int) $row['is_visible'] === 1; }
        }
        return $this->menuIndex[$kind . ':' . $target] ?? [];
    }
    // Badges for page lists: where visitors find the page.
    public function menuBadges($kind, $target)
    {
        $html = '';
        foreach ($this->menuPlaces($kind, $target) as $menu => $visible) {
            $html .= '<a class="pt-badge pt-badge-menu" href="/admin/cms?section=menu#menu-' . $menu . '">' . $this->e(CmsSite::MENUS[$menu]) . ($visible ? '' : ' (ukryta)') . '</a>';
        }
        return $html;
    }
    // How a menu item reads in the panel: names, type, address and anything that keeps it off the site.
    public function menuItem(array $row)
    {
        $kind = $row['kind'];
        $info = ['type' => ['route' => 'Strona serwisu', 'page' => 'Podstrona', 'link' => 'Link'][$kind] ?? $kind, 'pl' => trim($row['label_pl']), 'en' => trim($row['label_en']), 'address' => '', 'notes' => [], 'defaults' => ['', '']];
        if ($kind === 'route') {
            $info['defaults'] = CmsSite::MENU_ROUTES[$row['target']] ?? ['', ''];
            $this->routePages ??= CmsSite::routePages();
            $info['address'] = $row['target'] === 'home' ? '/' : (CmsSite::routePath($this->routePages, $row['target'], 'pl') ?? '');
            foreach (['pl', 'en'] as $lang) {
                $pair = $this->routePages[$row['target']] ?? [];
                $record = $pair[$lang] ?? (reset($pair) ?: null);
                if ($record && (int) $record['is_published'] !== 1) { $info['notes'][] = 'Wersja ' . strtoupper($lang) . ' strony jest ukryta, więc tam pozycja się nie pokazuje.'; }
            }
        } elseif ($kind === 'page') {
            $page = $this->execute("SELECT id,title,url,category,is_published,public_path,route FROM pages WHERE id=? AND type='subpage'", [(int) $row['target']])->fetch(PDO::FETCH_ASSOC);
            if (!$page) { $info['notes'][] = 'Ta podstrona została usunięta.'; }
            else {
                $lang = $this->pageLanguage($page);
                $info['defaults'][$lang === 'en' ? 1 : 0] = $page['title'];
                $info['address'] = $this->pageLink($page);
                $info['page'] = (int) $page['id'];
                if ((int) $page['is_published'] !== 1) { $info['notes'][] = 'Podstrona jest ukryta, więc pozycja się nie pokazuje.'; }
            }
        } else {
            $info['address'] = $row['target'];
        }
        foreach (['pl' => 0, 'en' => 1] as $lang => $index) {
            if ($info[$lang] === '' && $info['defaults'][$index] === '' && !$info['notes']) { $info['notes'][] = 'Bez nazwy ' . ($lang === 'en' ? 'angielskiej' : 'polskiej') . ' pozycja nie pokazuje się w wersji ' . strtoupper($lang) . '.'; }
        }
        return $info;
    }
    // Validates where a new or edited menu item points: [kind, target].
    private function menuTarget($value)
    {
        if ($value === 'link') {
            $link = $this->text('link', 500);
            $safe = CmsContent::safeUrl($link);
            if ($link === '' || $safe === '' || (!str_starts_with($safe, '/') && !str_starts_with($safe, 'https://'))) { throw new InvalidArgumentException('Adres linku: wpisz pełny adres https://… albo adres na tej stronie zaczynający się od /.'); }
            return ['link', $safe];
        }
        if (preg_match('/^route:([a-z]+)$/D', $value, $match) && isset(CmsSite::MENU_ROUTES[$match[1]])) { return ['route', $match[1]]; }
        if (preg_match('/^page:([1-9][0-9]{0,9})$/D', $value, $match)) {
            foreach ($this->customPages() as $page) { if ((int) $page['id'] === (int) $match[1]) { return ['page', (string) (int) $page['id']]; } }
            throw new OutOfBoundsException('Ta podstrona już nie istnieje. Odśwież stronę.');
        }
        throw new InvalidArgumentException('Wybierz, co ma otwierać pozycja menu.');
    }
    // Names of a menu item; a link needs at least one, because it has no name of its own.
    private function menuLabels($kind)
    {
        $labels = [$this->text('label_pl', 100), $this->text('label_en', 100)];
        if ($kind === 'link' && $labels === ['', '']) { throw new InvalidArgumentException('Link potrzebuje nazwy przynajmniej w jednym języku.'); }
        return $labels;
    }
    private function menuName($value)
    {
        if (!is_string($value) || !isset(CmsSite::MENUS[$value])) { throw new InvalidArgumentException('Wybierz menu główne albo stopkę.'); }
        return $value;
    }
    // Adds a page to a menu, or removes it, from the page editor.
    private function placeInMenus($kind, $target)
    {
        foreach (array_keys(CmsSite::MENUS) as $menu) {
            $present = (int) $this->execute('SELECT COUNT(*) FROM menu_items WHERE menu=? AND kind=? AND target=?', [$menu, $kind, $target])->fetchColumn();
            if (isset($_POST['menu_' . $menu]) && !$present) {
                $order = (int) $this->execute('SELECT COALESCE(MAX(sort_order),0)+1 FROM menu_items WHERE menu=?', [$menu])->fetchColumn();
                $this->execute('INSERT INTO menu_items (menu,kind,target,sort_order) VALUES (?,?,?,?)', [$menu, $kind, $target, $order]);
            } elseif (!isset($_POST['menu_' . $menu]) && $present) {
                $this->execute('DELETE FROM menu_items WHERE menu=? AND kind=? AND target=?', [$menu, $kind, $target]);
            }
        }
    }
    // A file field: preview of the current file, "choose from the library" (with JavaScript) and
    // upload from disk (always). The chosen address travels in a hidden field; an upload wins.
    public function mediaField($name, $value, $label, $kind = 'image', $help = '', array $options = [])
    {
        require dirname(__DIR__) . '/admin/templates/panel/media-field.php';
    }
    // The library name of a file, with its file name, for the field that shows it.
    public function mediaTitle($url)
    {
        $library = CmsMedia::galleryId($this->pdo);
        $title = $library ? (string) $this->execute('SELECT title FROM images WHERE id_gallery=? AND name=? LIMIT 1', [$library, CmsMedia::nameFromUrl($url)])->fetchColumn() : '';
        return $title !== '' ? $title . ' (' . basename($url) . ')' : basename($url);
    }
    // A collapsible group of form fields. Groups start open, except the search settings.
    public function groupStart($title, $id, $open = true, $hint = '', $class = '')
    {
        $heading = $this->e($id . '-title');
        echo '<details class="pt-group' . ($class !== '' ? ' ' . $this->e($class) : '') . '" id="' . $this->e($id) . '"' . ($open ? ' open' : '') . '>'
            . '<summary><h3 class="pt-group-title" id="' . $heading . '">' . $this->e($title) . '</h3>'
            . ($hint !== '' ? '<span class="pt-group-hint">' . $this->e($hint) . '</span>' : '') . '</summary>'
            . '<fieldset class="pt-group-body" aria-labelledby="' . $heading . '">';
    }
    public function groupEnd() { echo '</fieldset></details>'; }
    // Renders the search settings block that opens every editor.
    public function seoBlock(array $groups, $help)
    {
        require dirname(__DIR__) . '/admin/templates/panel/seo.php';
    }

    // Renumber a list in its visible order, then swap one item with its neighbour.
    private function move($table, $column, $scope, $id, $direction)
    {
        if (!in_array($direction, ['up', 'down'], true)) { throw new InvalidArgumentException('Nieznany kierunek przesunięcia.'); }
        $ids = $this->execute("SELECT id FROM $table WHERE 1=1$scope ORDER BY $column,id")->fetchAll(PDO::FETCH_COLUMN);
        $index = array_search($id, array_map('intval', $ids), true);
        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($index === false || !isset($ids[$target])) { return; }
        [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];
        $update = $this->pdo->prepare("UPDATE $table SET $column=? WHERE id=?$scope");
        foreach ($ids as $position => $rowId) { $update->execute([$position + 1, $rowId]); }
    }
    private function galleryReturn($id)
    {
        $ids = array_map('intval', $this->execute('SELECT id FROM images WHERE id_gallery=40 ORDER BY queue,id')->fetchAll(PDO::FETCH_COLUMN));
        $position = array_search((int) $id, $ids, true);
        return '/admin/cms?section=gallery&page=' . ($position === false ? 1 : intdiv($position, 50) + 1) . '#photo-' . (int) $id;
    }

    private function removeUnreferencedImage($path)
    {
        if (!is_string($path) || !preg_match('~^/uploads/(?:media|pretzel)/[a-f0-9]{24}\.(?:webp|svg|avif|mp3|opus)$~D', $path)) { return; }
        try {
            $name = substr($path, strlen('/uploads/'));
            if ($this->execute('SELECT id FROM images WHERE name=? LIMIT 1', [$name])->fetchColumn()) { return; }
            if ($this->execute('SELECT id FROM events WHERE poster=? LIMIT 1', [$path])->fetchColumn()) { return; }
            if ($this->execute('SELECT setting_key FROM settings WHERE value LIKE ? LIMIT 1', ['%' . $path . '%'])->fetchColumn()) { return; }
            if ($this->execute('SELECT id FROM pages WHERE content LIKE ? OR img=? LIMIT 1', ['%' . $path . '%',$path])->fetchColumn()) { return; }
            $this->removeOwnedImage($path);
        } catch (Throwable $e) {
            // Saving succeeded. A cleanup problem must not turn it into a failed form.
            error_log('Cms media cleanup postponed: ' . $e->getMessage());
        }
    }
    private function removeOwnedImage($path)
    {
        if (!is_string($path) || !preg_match('~^/uploads/(?:media|pretzel)/[a-f0-9]{24}\.(?:webp|svg|avif|mp3|opus)$~D', $path)) { return; }
        $name = substr($path, strlen('/uploads/'));
        foreach (['/uploads/', '/uploads/thumb/'] as $directory) {
            $file = dirname(__DIR__) . $directory . $name;
            if (is_file($file) && !@unlink($file)) { error_log('Cms media cleanup could not remove an unused generated file.'); }
        }
    }
    public static function cleanHtml($html)
    {
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="cms-editor-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors(); libxml_use_internal_errors($previous);
        $root = $dom->getElementById('cms-editor-root');
        if (!$root) { return ''; }
        $allowed = ['div', 'p', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'sub', 'sup', 'ul', 'ol', 'li', 'br', 'hr', 'blockquote', 'a', 'img', 'figure', 'figcaption', 'aside', 'table', 'caption', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th', 'span'];
        $aligned = ['p', 'h2', 'h3', 'h4', 'div', 'li', 'blockquote', 'td', 'th', 'figure', 'caption'];
        $blocked = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base'];
        foreach (array_reverse(iterator_to_array($root->getElementsByTagName('*'))) as $node) {
            $tag = strtolower($node->nodeName);
            if (in_array($tag, $blocked, true)) { $node->parentNode->removeChild($node); continue; }
            if (!in_array($tag, $allowed, true)) {
                while ($node->firstChild) { $node->parentNode->insertBefore($node->firstChild, $node); }
                $node->parentNode->removeChild($node); continue;
            }
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $name = strtolower($attribute->name); $value = trim($attribute->value); $keep = in_array($name, ['alt', 'title'], true);
                if ($name === 'id' && $tag === 'h2') { $keep = (bool) preg_match('/^ob-[0-9]{1,2}$/D', $value); }
                if ($name === 'class') { $keep = (bool) preg_match('/^(?:price-grid|table-wrap|price-table|aside|steps|num|btn|alt|urgent|services|card|primary-card|seo-article|pdf-subtitle|pdf-faq|pdf-faq-item|pdf-related|content-grid|content-card|source-copy)(?: (?:price-grid|table-wrap|price-table|aside|steps|num|btn|alt|urgent|services|card|primary-card|seo-article|pdf-subtitle|pdf-faq|pdf-faq-item|pdf-related|content-grid|content-card|source-copy))*$/D', $value); }
                if ($name === 'href' && $tag === 'a') { $keep = (bool) CmsContent::safeUrl($value) || (bool) preg_match('/^mailto:[a-z0-9._+\-]+@[a-z0-9.\-]+$/iD', $value); }
                if ($name === 'rel' && $tag === 'a') {
                    $tokens = array_values(array_unique(array_intersect(preg_split('/\s+/', strtolower($value)), ['nofollow','noopener','noreferrer'])));
                    $keep = count($tokens) > 0;
                    if ($keep) { $node->setAttribute('rel', implode(' ', $tokens)); }
                }
                if ($name === 'loading' && $tag === 'img') { $keep = in_array($value, ['lazy','eager'], true); }
                if ($name === 'src' && $tag === 'img') { $keep = CmsContent::image($value, '') !== ''; }
                if ($name === 'target' && $tag === 'a') { $keep = $value === '_blank'; }
                if (in_array($name, ['colspan', 'rowspan'], true) && in_array($tag, ['td', 'th'], true)) { $keep = (bool) preg_match('/^(?:[1-9]|1[0-9]|20)$/D', $value); }
                if ($name === 'scope' && $tag === 'th') { $keep = in_array($value, ['row', 'col'], true); }
                if (in_array($name, ['width', 'height'], true) && $tag === 'img') { $keep = (bool) preg_match('/^[1-9][0-9]{0,3}$/D', $value); }
                // Only text alignment survives from inline styles.
                if ($name === 'style' && in_array($tag, $aligned, true) && preg_match('/(?:^|;)\s*text-align\s*:\s*(left|center|right|justify)\s*(?:;|$)/i', $value, $align)) {
                    $node->setAttribute('style', 'text-align: ' . strtolower($align[1]) . ';');
                    continue;
                }
                if (!$keep) { $node->removeAttribute($attribute->name); }
            }
            // Links that open a new window cannot reach back to the panel or the site.
            if ($tag === 'a' && $node->getAttribute('target') === '_blank') {
                $tokens = preg_split('/\s+/', $node->getAttribute('rel'), -1, PREG_SPLIT_NO_EMPTY);
                $node->setAttribute('rel', implode(' ', array_unique(array_merge($tokens, ['noopener','noreferrer']))));
            }
            if ($tag === 'img' && !$node->hasAttribute('src')) { $node->parentNode->removeChild($node); }
        }
        foreach (iterator_to_array((new DOMXPath($dom))->query('.//processing-instruction()', $root)) as $node) {
            $node->parentNode->removeChild($node);
        }
        if (trim(html_entity_decode($root->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')) === '' && $root->getElementsByTagName('img')->length === 0) { return ''; }
        $result = '';
        foreach ($root->childNodes as $node) { $result .= $dom->saveHTML($node); }
        return trim($result);
    }
    public function render() { require dirname(__DIR__) . '/admin/templates/panel/layout.php'; }
}
