<?php

require_once __DIR__ . '/CmsMedia.class.php';
require_once __DIR__ . '/CmsAlbum.class.php';
require_once __DIR__ . '/KubusOffer.class.php';
require_once __DIR__ . '/KubusAbout.class.php';
require_once __DIR__ . '/KubusContact.class.php';

class CmsAdmin
{
    // Sections shown in the panel menu: label and a one-line explanation.
    public const SECTIONS = [
        'dashboard' => ['Pulpit', 'Zarządzaj stroną przedszkola.'],
        'settings' => ['Strona główna', 'Zmieniaj powitanie, ważne informacje i widoczność poszczególnych bloków.'],
        'meals' => ['Jadłospis', 'Wybierz grafikę lub tabelę i ustaw daty obowiązywania.'],
        'activity-plan' => ['Plan zajęć', 'Ustaw rok i opublikuj tygodniowy plan zajęć.'],
        'daily-routine' => ['Ramowy rozkład dnia', 'Dodawaj i publikuj rozkłady dnia dla grup przedszkolnych.'],
        'staff' => ['Kadra', 'Zarządzaj profilami pracowników oraz zdjęciem i opisem strony kadry.'],
        'pages' => ['Podstrony', 'Treść, publikacja oraz metadane podstron.'],
        'media' => ['Media', 'Zdjęcia i grafiki dostępne w edytorze oraz na podstronach.'],
        'galleries' => ['Galerie', 'Twórz albumy i zarządzaj zdjęciami w publicznej galerii.'],
        'menu' => ['Menu', 'Ustaw kolejność i widoczność odnośników w nawigacji i stopce.'],
        'contact' => ['Ustawienia', 'Dane przedszkola widoczne na stronie.'],
        'users' => ['Konta', 'Osoby z dostępem do panelu i ich hasła.'],
    ];
    // Human names for fields in validation messages.
    private const FIELD_LABELS = [
        'staff_name' => 'Imię i nazwisko', 'content_short' => 'Krótki opis na liście', 'page_image_alt' => 'Tekst alternatywny zdjęcia',
        'button_label' => 'Nazwa przycisku', 'offer_icon' => 'Ikona na liście ofert', 'routine_title' => 'Tytuł rozkładu',
        'about_activities_image' => 'Zdjęcie w treści', 'about_activities_alt' => 'Tekst alternatywny zdjęcia w treści',
        'subtitle' => 'Podpis grup',
        'category_name' => 'Nazwa kategorii', 'page_group_new' => 'Nazwa kategorii', 'notice_title' => 'Tytuł karty', 'notice_content' => 'Treść karty',
        'notice_visible_from' => 'Widoczna od', 'notice_visible_to' => 'Widoczna do',
        'title' => 'Nazwa', 'slug' => 'Adres strony', 'starts_at' => 'Data i godzina', 'lineup' => 'Lineup',
        'description_pl' => 'Opis po polsku', 'description_en' => 'Opis po angielsku', 'ticket_url' => 'Link do biletów', 'poster' => 'Plakat',
        'question_pl' => 'Pytanie po polsku', 'answer_pl' => 'Odpowiedź po polsku', 'question_en' => 'Pytanie po angielsku', 'answer_en' => 'Odpowiedź po angielsku',
        'sort_order' => 'Kolejność', 'queue' => 'Kolejność', 'photo_title' => 'Podpis', 'url' => 'Adres strony', 'content' => 'Treść',
        'title_seo' => 'Tytuł (title)', 'description' => 'Opis (meta description)', 'keywords' => 'Słowa kluczowe', 'language' => 'Język',
        'seo_title' => 'Tytuł (title)', 'seo_description' => 'Opis (meta description)', 'seo_keywords' => 'Słowa kluczowe',
        'hero_title' => 'Nagłówek', 'hero_accent' => 'Wyróżnienie nagłówka', 'hero_subtitle' => 'Podpis pod nagłówkiem', 'hero_location' => 'Lokalizacja',
        'about_title' => 'Nagłówek „O nas”', 'about_accent' => 'Wyróżnienie „O nas”', 'about_summary' => 'Opis „O nas”',
        'brand_name' => 'Nazwa placówki', 'phone' => 'Telefon stacjonarny', 'mobile_phone' => 'Telefon komórkowy', 'bank_account' => 'Numer konta',
        'address' => 'Adres przedszkola', 'opening_hours' => 'Godziny otwarcia', 'email' => 'E-mail kontaktowy', 'contact_sender' => 'Nadawca wiadomości', 'booking_email' => 'E-mail do bookingu', 'map_url' => 'Link do mapy',
        'login' => 'Login (e-mail)', 'password' => 'Hasło', 'password_confirmation' => 'Powtórzone hasło', 'instagram_url' => 'Instagram', 'facebook_url' => 'Facebook', 'tiktok_url' => 'TikTok', 'youtube_url' => 'YouTube', 'soundcloud_url' => 'SoundCloud',
        'soundtrack_opus' => 'Utwór w formacie Opus', 'soundtrack_mp3' => 'Utwór w formacie MP3',
        'label_pl' => 'Nazwa po polsku', 'label_en' => 'Nazwa po angielsku', 'link' => 'Adres linku', 'target' => 'Co ma otwierać', 'menu' => 'Gdzie',
    ];
    public const VERSION = '20261223-data-wydarzenia';
    private const STAFF_PATH = '/kadra-pedagogiczna/kadra-pedagogiczna';
    public const HIDDEN_ROUTES = ['home'];
    private const MAX_IMAGE_WIDTH = 1920;
    public $section;
    public $flash = '';
    public $editing = false;
    private $message = '';
    private $redirect = '';
    public $stats = [];
    public $error = '';
    public $settings;
    public $record = [];
    public $records = [];
    // The list of own subpages: one page of rows, the chosen group, search and counts.
    public $pageList = [];
    public array $pageDeletion = [];
    public array $pageGroups = [];
    // Direct children of these pages have their own admin sections.
    private array $pageRoots = [];
    public const PAGE_LIMITS = ['25' => '25', '50' => '50', '100' => '100', 'all' => 'Wszystkie'];
    private const PAGE_SORTS = [
        'default' => ['Domyślnie', 'p.category, p.id'],
        'date_desc' => ['Data od najnowszej', 'list_date DESC, p.id DESC'],
        'date_asc' => ['Data od najstarszej', 'list_date, p.id'],
        'name_asc' => ['Nazwa A-Z', 'p.title, p.id'],
        'name_desc' => ['Nazwa Z-A', 'p.title DESC, p.id DESC'],
    ];
    public const PAGE_GROUPS = ['all' => 'Wszystkie', 'offer' => 'Oferta edukacyjna', 'articles' => 'Aktualności i kronika', 'other' => 'Pozostałe'];
    // The media library view: files on this page, filter, search and counts.
    public $media = [];
    public array $albums = [];
    public array $staffPage = [];
    private const MEDIA_PICKER_PER_PAGE = 40;
    public const MEDIA_LIMITS = ['24' => '24', '48' => '48', '96' => '96', 'all' => 'Wszystkie'];
    private $mediaUsage;
    private ?array $mediaCategories = null;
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
    private string $newDocument = '';
    private string $retiredDocument = '';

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
        $section = $_GET['section'] ?? 'dashboard';
        $this->section = is_string($section) && isset(self::SECTIONS[$section]) ? $section : 'dashboard';
        if (!is_string($_SESSION['cms_csrf'] ?? null)) { $_SESSION['cms_csrf'] = bin2hex(random_bytes(32)); }
        $this->settings = CmsContent::settings();
        if ($this->section === 'contact') {
            $html = $this->execute("SELECT content FROM pages WHERE public_path IN ('/kontakt','/kontakt/') AND type='subpage' LIMIT 1")->fetchColumn();
            $this->record = KubusContact::content((string) $html, [])['imported'];
            $this->settings += $this->record;
            $this->settings['opening_hours'] = KubusContact::openingHours($this->settings);
        }
        if ($this->section === 'pages') {
            $this->pageRoots = ['galleries' => $this->albumRoot(), 'staff' => (int) ($this->staffRoot()['id'] ?? 0)];
        }
        if (in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true) && isset($_GET['document'])) {
            $this->previewResource();
        }
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            // Scripts that save in the background get JSON instead of a redirect.
            $background = ($_SERVER['HTTP_X_CMS_AJAX'] ?? '') === '1';
            try {
                if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                    http_response_code(413);
                    throw new InvalidArgumentException('Przesłane pliki przekraczają limit serwera. Wybierz mniejsze pliki i spróbuj ponownie.');
                }
                if (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['cms_csrf'], $_POST['csrf'])) {
                    http_response_code(403);
                    throw new InvalidArgumentException('Sesja formularza wygasła. Odśwież stronę i spróbuj ponownie.');
                }
                if ($this->section === 'pages' && ($_POST['action'] ?? '') === 'delete_page') {
                    $this->pageDeletion = $this->pagesForDeletion(false);
                    return;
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
                $this->error = 'Nie udało się zapisać zmian. Sprawdź dostęp do katalogu plików lub spróbuj ponownie.';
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
        if ($this->error && $this->editorAvailable && $this->section === 'pages' && ($_POST['action'] ?? '') === 'page') {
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
            $this->stats['pages'] = $this->countRows("SELECT COUNT(*) FROM pages WHERE type='subpage' AND is_published=1");
            $this->stats['drafts'] = $this->countRows("SELECT COUNT(*) FROM pages WHERE type='subpage' AND is_published=0 AND COALESCE(url,'')<>'biblioteka-mediow'");
            $this->stats['photos'] = $this->countRows('SELECT COUNT(*) FROM images WHERE id_gallery=?', [CmsMedia::galleryId($this->pdo)]);
            $this->stats['categories'] = $this->countRows('SELECT COUNT(*) FROM media_categories');
            $this->stats['traffic'] = CmsPageStats::dashboard();
        } elseif ($this->section === 'staff') {
            $this->loadStaff($id);
        } elseif ($this->section === 'pages') {
            $this->pageGroups = $this->execute('SELECT id,name FROM page_groups ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
            $sort = $_GET['sort'] ?? 'default';
            if ($this->editing || !is_string($sort) || !isset(self::PAGE_SORTS[$sort])) { $sort = 'default'; }
            $order = self::PAGE_SORTS[$sort][1];
            $this->records = CmsContent::query(
                "SELECT p.*,a.group_id AS page_group_id,COALESCE(DATE(NULLIF(p.event_date,'')),DATE(p.created_at)) AS list_date
                 FROM pages p LEFT JOIN page_group_assignments a ON a.page_id=p.id
                 WHERE p.type='subpage' AND (p.parent_id IS NULL OR p.parent_id=0 OR p.parent_id NOT IN (?,?)) ORDER BY $order",
                array_values($this->pageRoots)
            );
            $this->record = $id ? ($this->pageById($id) ?? []) : [];
            if ($id && !$this->record && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                $parent = (int) $this->execute("SELECT parent_id FROM pages WHERE id=? AND type='subpage'", [$id])->fetchColumn();
                $section = $this->childSection($parent);
                if ($section) {
                    header('Location: /admin/cms?section=' . $section . '&id=' . $id);
                    exit;
                }
            }
            if (!$this->editing) { $this->pageList = $this->loadPageList($sort); }
            if ($this->record && $this->isHiddenPage($this->record)) { $hiddenRoute = $this->record['route'] ?? 'retired'; $this->record = []; }
        } elseif ($this->section === 'users') {
            // Password hashes never leave the database.
            $this->records = CmsContent::query('SELECT id,login,created_at FROM users ORDER BY login,id');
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
        } elseif ($this->section === 'galleries') {
            $this->loadAlbums($id);
        } elseif ($this->section === 'activity-plan') {
            $this->record = $this->activityPlanPage();
        }
        if ($id && in_array($this->section, ['pages'], true) && !$this->record) {
            http_response_code(404); $this->editorAvailable = false;
            $this->error = match (true) {
                ($hiddenRoute ?? null) === 'home' => 'Stronę główną, także jej ustawienia SEO, edytujesz w sekcji „Strona główna”.',
                isset($hiddenRoute) => 'Tej strony nie edytuje się w panelu: jej tekst nie jest wyświetlany na stronie serwisu.',
                default => 'Ten rekord już nie istnieje. Wybierz inny z listy lub dodaj nowy.',
            };
        }
    }

    private function countRows($sql, $args = [])
    {
        return (int) $this->execute($sql, $args)->fetchColumn();
    }

    private function childSection(int $parent): ?string
    {
        return $parent ? (array_search($parent, $this->pageRoots, true) ?: null) : null;
    }

    private function albumRoot(): int
    {
        return (int) $this->execute("SELECT id FROM pages WHERE public_path='/galeria' AND type='subpage'")->fetchColumn();
    }

    public function albumUrl(array $changes = []): string
    {
        $query = ['section' => 'galleries'] + array_filter(array_replace($this->albums['query'] ?? [], $changes), fn($value) => $value !== '' && $value !== null && $value !== 0);
        return '/admin/cms?' . http_build_query($query);
    }

    private function loadAlbums(int $id): void
    {
        $root = $this->albumRoot();
        $this->albums = ['available' => $root > 0];
        if (!$root || !$this->editorAvailable) { return; }
        $filter = $this->loadMediaFilter('cms_gallery_limit');
        $this->albums['query'] = ['id' => $id, 'q' => $filter['q'], 'view' => $filter['view'] === 'list' ? 'list' : '', 'per_page' => $filter['per_page']];
        if ($this->editing && !$id) { return; }

        if ($id) {
            $this->record = $this->execute("SELECT * FROM pages WHERE id=? AND parent_id=? AND type='subpage'", [$id, $root])->fetch(PDO::FETCH_ASSOC) ?: [];
            if (!$this->record) {
                http_response_code(404);
                $this->error = 'To nie jest album galerii albo został już usunięty.';
                $this->editorAvailable = false;
                return;
            }
            $photos = (new CmsAlbum($this->record['content']))->photos();
            if ($filter['q'] !== '') {
                $photos = array_filter($photos, fn($photo) => mb_stripos($photo['caption'] . ' ' . $photo['alt'] . ' ' . basename($photo['url']), $filter['q']) !== false);
            }
            $found = count($photos);
        } else {
            $where = "FROM pages WHERE parent_id=? AND type='subpage'";
            $args = [$root];
            if ($filter['q'] !== '') {
                $where .= ' AND LOCATE(?,title)>0';
                $args[] = $filter['q'];
            }
            $found = $this->countRows('SELECT COUNT(*) ' . $where, $args);
        }
        $limit = $filter['per_page'] === 'all' ? max(1, $found) : (int) $filter['per_page'];
        $pages = max(1, (int) ceil($found / $limit));
        $page = min($filter['page'], $pages);
        $offset = ($page - 1) * $limit;
        $items = $id ? array_slice($photos, $offset, $limit, true) : $this->execute(
            'SELECT id,title,img,public_path,event_date,is_published ' . $where . " ORDER BY queue,id LIMIT $limit OFFSET $offset", $args
        )->fetchAll(PDO::FETCH_ASSOC);
        $this->albums += ['items' => $items, 'found' => $found, 'page' => $page, 'pages' => $pages] + $filter;
        $this->albums['query']['page'] = $page > 1 ? $page : null;

        if ($id && !$this->flash && !$this->error) {
            $added = filter_var($_GET['added'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 25]]);
            if ($added) { $this->flash = 'Zdjęcia dodane do albumu: ' . $added . '.'; }
        }
        if ($id && $this->error && ($_POST['action'] ?? '') === 'gallery_save') {
            foreach (['title', 'event_date'] as $field) {
                if (is_string($_POST[$field] ?? null)) { $this->record[$field] = $_POST[$field]; }
            }
            $this->record['is_published'] = isset($_POST['is_published']);
        }
    }

    public function icon($name)
    {
        static $cache = [];
        if (!preg_match('/^[a-z0-9-]+$/D', $name)) { return ''; }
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

    public function pageCategoryKey(int $id): string
    {
        $name = $this->pageGroups[$id] ?? '';
        if ($name === '') { return 'auto'; }
        foreach (array_diff_key(self::PAGE_GROUPS, ['all' => true]) as $key => $label) {
            if (mb_strtolower($name) === mb_strtolower($label)) { return $key; }
        }
        return 'custom-' . $id;
    }

    public function pageCategoryLabels(): array
    {
        $labels = self::PAGE_GROUPS;
        foreach ($this->pageGroups as $id => $name) {
            $key = $this->pageCategoryKey((int) $id);
            $labels[$key] ??= $name;
        }
        return $labels;
    }

    private function loadPageList(string $sort)
    {
        $rows = array_values(array_filter($this->records, fn($row) => empty($row['route']) && !$this->isHiddenPage($row)));
        $offer = 0;
        foreach ($this->records as $row) {
            if (($row['url'] ?? '') === 'oferta-edukacyjna' && empty($row['route'])) { $offer = (int) $row['id']; break; }
        }
        $groupOf = function ($row) use ($offer) {
            $assigned = $this->pageCategoryKey((int) $row['page_group_id']);
            if ($assigned !== 'auto') { return $assigned; }
            $parent = (int) ($row['parent_id'] ?? 0);
            return match (true) {
                (bool) preg_match('~^/(?:aktualnosci|kronika)/.+~', $row['public_path'] ?? '') => 'articles',
                $offer && ((int) $row['id'] === $offer || $parent === $offer) => 'offer',
                default => 'other',
            };
        };
        $labels = $this->pageCategoryLabels();
        $legacy = (int) (filter_var($_GET['page_group'] ?? null, FILTER_VALIDATE_INT) ?: 0);
        $selected = $legacy ? $this->pageCategoryKey($legacy) : ($_GET['group'] ?? 'all');
        $group = is_string($selected) && isset($labels[$selected]) ? $selected : 'all';
        $search = is_string($_GET['q'] ?? null) ? trim(mb_substr($_GET['q'], 0, 100)) : '';
        $counts = array_fill_keys(array_keys($labels), 0);
        $found = [];
        foreach ($rows as $row) {
            if ($search !== '' && mb_stripos($row['title'] . ' ' . $row['url'] . ' ' . ($row['public_path'] ?? ''), $search) === false) { continue; }
            $key = $groupOf($row);
            $counts['all']++; $counts[$key]++;
            if ($group === 'all' || $group === $key) {
                $row['page_category_label'] = $labels[$key];
                $found[] = $row;
            }
        }
        $perPage = $this->listLimit('cms_pages_limit', self::PAGE_LIMITS);
        $limit = $perPage === 'all' ? max(1, count($found)) : (int) $perPage;
        $pages = max(1, (int) ceil(count($found) / $limit));
        $page = min($pages, filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1);
        return ['rows' => array_slice($found, ($page - 1) * $limit, $limit), 'group' => $group, 'q' => $search, 'counts' => $counts, 'found' => count($found), 'total' => count($rows), 'page' => $page, 'pages' => $pages, 'per_page' => $perPage, 'sort' => $sort];
    }
    // Address of the subpage list with the current group, search and page, changed as given.
    public function pageListQuery(array $change = [])
    {
        $list = $this->pageList ?: array_filter($_GET, 'is_string');
        $filters = array_intersect_key($list, array_flip(['group', 'page_group', 'q', 'page', 'per_page', 'sort']));
        $query = array_replace($filters, $change);
        if (($query['group'] ?? '') === 'all') { unset($query['group']); }
        if ((int) ($query['page'] ?? 0) === 1) { unset($query['page']); }
        if (($query['sort'] ?? '') === 'default') { unset($query['sort']); }
        return '/admin/cms?' . http_build_query(['section' => 'pages'] + array_filter($query, fn($value) => $value !== null && $value !== ''));
    }
    public function plural($number, $one, $few, $many)
    {
        $tens = $number % 100;
        $form = $number === 1 ? $one : (($number % 10 >= 2 && $number % 10 <= 4 && ($tens < 12 || $tens > 14)) ? $few : $many);
        return $number . ' ' . $form;
    }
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
        $data = $this->loadMediaFilter() + [
            'available' => false, 'items' => [], 'pages' => 1, 'found' => 0, 'details' => null,
            'counts' => ['all' => 0, 'image' => 0, 'audio' => 0, 'unused' => 0], 'category_counts' => [],
        ];
        ['filter' => $filter, 'q' => $search, 'category' => $category, 'page' => $requested] = $data;
        $picker = ($_GET['format'] ?? '') === 'json';
        $gallery = CmsMedia::galleryId($this->pdo);
        if (!$gallery) { return $data; }
        $data['available'] = true;
        $usage = $this->mediaUsage();
        $detailId = !$picker && filter_var($_GET['details'] ?? null, FILTER_VALIDATE_INT) ? (int) $_GET['details'] : 0;
        $matching = [];
        foreach ($this->execute('SELECT i.id,i.name,i.title,a.category_id,c.name AS category_name FROM images i LEFT JOIN media_assignments a ON a.image_id=i.id LEFT JOIN media_categories c ON c.id=a.category_id WHERE i.id_gallery=? ORDER BY i.id DESC', [$gallery]) as $row) {
            $kind = CmsMedia::kind($row['name']);
            $unused = empty($usage[CmsMedia::url($row['name'])]);
            $categoryId = (int) $row['category_id'];
            $inCategory = $category === '' || $categoryId === (int) $category;
            if ($detailId === (int) $row['id']) { $data['details'] = $this->mediaItem($row, $usage); }
            if ($search !== '' && mb_stripos($row['title'] . ' ' . basename((string) $row['name']), $search) === false) { continue; }
            if ($inCategory) {
                $data['counts']['all']++;
                if (isset($data['counts'][$kind])) { $data['counts'][$kind]++; }
                if ($unused) { $data['counts']['unused']++; }
            }
            if (($filter === 'unused' && !$unused) || (in_array($filter, ['image', 'audio'], true) && $kind !== $filter)) { continue; }
            $data['category_counts'][$categoryId] = ($data['category_counts'][$categoryId] ?? 0) + 1;
            if ($inCategory) { $matching[] = $row; }
        }
        $data['found'] = count($matching);
        $limit = $picker ? self::MEDIA_PICKER_PER_PAGE : ($data['per_page'] === 'all' ? max(1, count($matching)) : (int) $data['per_page']);
        $data['pages'] = max(1, (int) ceil($data['found'] / $limit));
        $data['page'] = min($data['pages'], $requested);
        foreach (array_slice($matching, ($data['page'] - 1) * $limit, $limit) as $row) {
            $data['items'][] = $this->mediaItem($row, $usage, $picker);
        }
        return $data;
    }

    private function listLimit(string $cookie, array $choices): string
    {
        $limit = $_GET['per_page'] ?? $_COOKIE[$cookie] ?? null;
        if (!is_string($limit) || !isset($choices[$limit])) { return (string) array_key_first($choices); }
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && ($_GET['format'] ?? '') !== 'json'
            && isset($_GET['per_page']) && ($_COOKIE[$cookie] ?? '') !== $limit) {
            setcookie($cookie, $limit, [
                'expires' => time() + 31536000, 'path' => '/admin', 'httponly' => true,
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax',
            ]);
        }
        return $limit;
    }

    private function loadMediaFilter(string $cookie = 'cms_media_limit')
    {
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
        $category = $_GET['category'] ?? '';
        $limit = $this->listLimit($cookie, self::MEDIA_LIMITS);
        return [
            'filter' => in_array($_GET['type'] ?? '', ['image', 'audio', 'unused'], true) ? $_GET['type'] : 'all',
            'q' => is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '',
            'page' => $page, 'category' => is_string($category) && preg_match('/^[0-9]{1,10}$/D', $category) ? $category : '',
            'view' => ($_GET['view'] ?? '') === 'list' ? 'list' : 'grid', 'per_page' => $limit,
        ];
    }

    public function mediaCategories(): array
    {
        return $this->mediaCategories ??= $this->execute('SELECT id,name,system_key FROM media_categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mealCategory(): int
    {
        return $this->systemMediaCategory('meals');
    }

    public function systemMediaCategory(string $key): int
    {
        foreach ($this->mediaCategories() as $category) {
            if ($category['system_key'] === $key) { return (int) $category['id']; }
        }
        return 0;
    }

    public function categoryOptions($selected = null): void
    {
        foreach ($this->mediaCategories() as $category) {
            $id = (int) $category['id'];
            echo '<option value="' . $id . '"' . ((int) $selected === $id ? ' selected' : '') . '>' . $this->e($category['name']) . '</option>';
        }
    }

    private function uploadCategory(string $field, int $default = 0): int
    {
        $category = $this->id($_POST[$field] ?? (string) $default);
        if ($category) { $this->existing('media_categories', $category); }
        return $category;
    }

    private function assignMedia(int $id, int $category): void
    {
        if (!$category) {
            $this->execute('DELETE FROM media_assignments WHERE image_id=?', [$id]);
            return;
        }
        $this->execute('INSERT INTO media_assignments (image_id,category_id) VALUES (?,?) ON DUPLICATE KEY UPDATE category_id=?', [$id, $category, $category]);
    }

    private function manageMediaCategories(string $action, int $id): void
    {
        $this->media = $this->loadMediaFilter();
        if ($action === 'media_category_remove' || $action === 'media_category_save') {
            $row = $id ? $this->existing('media_categories', $id, ' FOR UPDATE') : null;
            if ($row && $row['system_key'] !== null) {
                throw new InvalidArgumentException('Kategorie systemowe mają stałe nazwy i są potrzebne do działania panelu.');
            }
            if ($action === 'media_category_remove') {
                if (!$row) { throw new InvalidArgumentException('Wybierz kategorię do usunięcia.'); }
                $this->execute('DELETE FROM media_categories WHERE id=?', [$id]);
                if ((int) $this->media['category'] === $id) { $this->media['category'] = ''; }
                $this->message = 'Kategoria usunięta. Jej pliki są teraz bez kategorii.';
            } else {
                $name = $this->required('category_name', 100);
                if ($this->countRows('SELECT COUNT(*) FROM media_categories WHERE name=? AND id<>?', [$name, $id])) { throw new InvalidArgumentException('Kategoria o tej nazwie już istnieje.'); }
                if ($id) { $this->execute('UPDATE media_categories SET name=? WHERE id=?', [$name, $id]); }
                else { $this->execute('INSERT INTO media_categories (name) VALUES (?)', [$name]); }
                $this->message = $id ? 'Zapisano nazwę kategorii.' : 'Dodano kategorię.';
            }
            $this->redirect = $this->mediaQuery(['manage' => 'categories']) . '#media-categories';
            return;
        }

        $encoded = $_POST['media_ids_json'] ?? '';
        $ids = is_string($encoded) && $encoded !== '' ? json_decode($encoded, true, 2) : ($_POST['media_ids'] ?? null);
        if (!is_array($ids) || !$ids || !array_is_list($ids)) {
            throw new InvalidArgumentException('Zaznacz pliki, których kategoria ma się zmienić.');
        }
        if ($encoded === '' && $this->media['per_page'] === 'all' && !isset($_POST['media_complete'])) {
            throw new InvalidArgumentException('W przeglądarce bez JavaScript wybierz mniejszą liczbę rekordów na stronie.');
        }
        $ids = array_unique(array_map(fn($id) => $this->id($id, false), $ids));
        sort($ids, SORT_NUMERIC);
        $category = $this->uploadCategory('media_category');
        $gallery = (int) CmsMedia::galleryId($this->pdo);
        foreach (array_chunk($ids, 500) as $batch) {
            $placeholders = implode(',', array_fill(0, count($batch), '?'));
            $rows = $this->execute("SELECT id FROM images WHERE id_gallery=? AND id IN ($placeholders) ORDER BY id FOR UPDATE", [$gallery, ...$batch])->fetchAll(PDO::FETCH_COLUMN);
            if (count($rows) !== count($batch)) { throw new OutOfBoundsException('Lista mediów się zmieniła. Odśwież stronę i spróbuj ponownie.'); }
            if ($category) {
                $this->execute(
                    "INSERT INTO media_assignments (image_id,category_id) SELECT id,? FROM images WHERE id IN ($placeholders) ON DUPLICATE KEY UPDATE category_id=?",
                    [$category, ...$batch, $category]
                );
            } else {
                $this->execute("DELETE FROM media_assignments WHERE image_id IN ($placeholders)", $batch);
            }
        }
        $this->message = 'Zapisano kategorię dla zaznaczonych plików: ' . count($ids) . '.';
        $this->redirect = $this->mediaQuery();
    }

    // Everything the panel shows about one library file.
    public function mediaItem(array $row, ?array $usage = null, bool $metadata = true)
    {
        $url = CmsMedia::url($row['name']);
        $kind = CmsMedia::kind($url);
        $exists = CmsMedia::localFile($url) !== '';
        $file = dirname(__DIR__) . rawurldecode($url);
        $size = $metadata && $exists && $kind === 'image' && CmsMedia::extension($url) !== 'svg' ? @getimagesize($file) : false;
        return [
            'id' => (int) $row['id'], 'title' => (string) $row['title'], 'category' => $row['category_name'] ?? '', 'url' => $url, 'kind' => $kind, 'label' => CmsMedia::label($url),
            'file' => basename($url), 'exists' => $exists, 'builtin' => !str_starts_with($url, '/uploads/'),
            'thumb' => $exists && $kind === 'image' ? $this->mediaThumb($url, $row['name']) : '',
            'bytes' => $metadata && $exists ? (int) filesize($file) : 0, 'width' => $size[0] ?? null, 'height' => $size[1] ?? null,
            'usage' => ($usage ?? $this->mediaUsage())[$url] ?? [],
        ];
    }
    private function mediaThumb(string $url, string $name): string
    {
        if (str_starts_with($url, '/uploads/import/images/galeria/')) {
            return CmsContent::image(dirname($url) . '/thumb/' . basename($url), $url);
        }
        return CmsContent::photoImage($name, true);
    }

    // Where each file is used, by address: [[description, panel link or ''], ...].
    private function mediaUsage()
    {
        if ($this->mediaUsage !== null) { return $this->mediaUsage; }
        $usage = [];
        $add = function ($url, $label, $link) use (&$usage) { if (is_string($url) && $url !== '') { $usage[$url][] = [$label, $link]; } };
        $add(KubusHome::menuData($this->settings)['image'], 'Grafika jadłospisu', '/admin/cms?section=meals');
        $aboutImage = KubusAbout::activitiesImage($this->settings);
        if ($aboutImage['src'] !== '') {
            $aboutId = $this->execute("SELECT id FROM pages WHERE category=? AND type='subpage' AND (public_path=? OR (public_path IS NULL AND url=?)) LIMIT 1",
                [CmsContent::languageCategoryId('pl'), KubusAbout::PATH, ltrim(KubusAbout::PATH, '/')])->fetchColumn();
            if ($aboutId) {
                $add($aboutImage['src'], 'Zdjęcie w treści strony „O przedszkolu”', '/admin/cms?section=pages&id=' . (int) $aboutId . '#about-activities-photo');
            }
        }
        $albumRoot = $this->albumRoot();
        foreach ($this->execute("SELECT id,title,img,parent_id FROM pages WHERE img<>''")->fetchAll(PDO::FETCH_ASSOC) as $pageImage) {
            $section = $albumRoot && (int) $pageImage['parent_id'] === $albumRoot ? 'galleries' : 'pages';
            $add($pageImage['img'], 'Zdjęcie strony „' . $pageImage['title'] . '”', '/admin/cms?section=' . $section . '&id=' . (int) $pageImage['id']);
        }
        $library = CmsMedia::galleryId($this->pdo);
        if ($library) {
            $pages = $this->execute("SELECT id,title,parent_id,content FROM pages WHERE type='subpage' AND (content LIKE '%/uploads/%' OR parent_id=?)", [$albumRoot]);
            foreach ($pages as $row) {
                $isAlbum = $albumRoot && (int) $row['parent_id'] === $albumRoot;
                $pattern = $isAlbum ? '~(?:src|href)="(/(?:uploads|utils)/[^"<> ]+)"~' : '~(?:src|href)="(/uploads/[^"<> ]+)"~';
                preg_match_all($pattern, $row['content'], $references);
                foreach (array_unique($references[1]) as $url) {
                    $add($url, ($isAlbum ? 'Album „' : 'Treść strony „') . $row['title'] . '”', $isAlbum
                        ? $this->albumUrl(['id' => (int) $row['id']]) . '#album-photos'
                        : '/admin/cms?section=pages&id=' . (int) $row['id'] . '#editor');
                }
            }
        }
        return $this->mediaUsage = $usage;
    }
    // The current library view (filter, search, page) for links and returns after saving.
    public function mediaQuery(array $change = [])
    {
        $query = array_filter(['section' => 'media', 'type' => $this->media['filter'] ?? 'all', 'q' => $this->media['q'] ?? '', 'page' => $this->media['page'] ?? 1, 'category' => $this->media['category'] ?? '', 'view' => ($this->media['view'] ?? '') === 'list' ? 'list' : '', 'per_page' => $this->media['per_page'] ?? ''], fn($value, $key) => !($key === 'type' && $value === 'all') && $value !== '' && !($key === 'page' && (int) $value === 1), ARRAY_FILTER_USE_BOTH);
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
    private function upload($file, array $kinds = ['image'], int $category = 0)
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
        $id = $this->registerMedia($path, $original);
        if ($id && $category) { $this->assignMedia($id, $category); }
        return $path;
    }

    private function uploadMediaFiles(array $kinds, int $category): array
    {
        $library = CmsMedia::galleryId($this->pdo);
        if (!$library) { throw new InvalidArgumentException('Biblioteka mediów wymaga aktualizacji bazy.'); }
        $files = $_FILES['files'] ?? null;
        if (!is_array($files) || !is_array($files['name'] ?? null) || count($files['name']) < 1 || count($files['name']) > 25) {
            throw new InvalidArgumentException('Wybierz od 1 do 25 plików.');
        }
        $rows = [];
        foreach (array_keys($files['name']) as $index) {
            $file = [];
            foreach (['name', 'tmp_name', 'size', 'error'] as $field) { $file[$field] = $files[$field][$index] ?? null; }
            try { $path = $this->upload($file, $kinds, $category); }
            catch (InvalidArgumentException $error) { throw new InvalidArgumentException((is_string($file['name']) ? $file['name'] . ': ' : '') . $error->getMessage()); }
            $rows[] = $this->execute('SELECT id,name,title FROM images WHERE id_gallery=? AND name=?', [$library, CmsMedia::nameFromUrl($path)])->fetch(PDO::FETCH_ASSOC);
        }
        return $rows;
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
    private function optionalUpload($name, $fallback, int $defaultCategory = 0)
    {
        if (isset($_FILES[$name]) && ($_FILES[$name]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) { return $this->upload($_FILES[$name], ['image'], $this->uploadCategory($name . '_category', $defaultCategory)); }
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
            KubusResources::removeUpload($this->newDocument);
            throw $e;
        }
        foreach (array_unique($this->retiredImages) as $path) { $this->removeUnreferencedImage($path); }
        KubusResources::removeUpload($this->retiredDocument);
        $this->newImages = [];
    }

    private function applyAction()
    {
        $action = $this->text('action', 40);
        $id = $this->id($_POST['id'] ?? '0');
        if ($action === 'settings' && $this->section === 'settings') {
            $this->saveHomeSettings();
        } elseif ($action === 'contact' && $this->section === 'contact') {
            $this->saveContactSettings();
        } elseif ($action === 'home_news' && $this->section === 'settings') {
            $this->saveHomeNews();
        } elseif ($action === 'parent_procedure' && $this->section === 'pages') {
            $this->saveResource(false);
        } elseif ($action === 'parent_schedule' && isset(KubusResources::SCHEDULES[$this->section])) {
            $this->saveResource(true);
        } elseif ($action === 'delete_routine' && $this->section === 'daily-routine') {
            $this->deleteRoutine();
        } elseif (in_array($action, ['reorder_routines', 'move_routine'], true) && $this->section === 'daily-routine') {
            $this->saveRoutineOrder($action === 'move_routine');
        } elseif ($this->section === 'settings' && in_array($action, ['reorder_notices', 'move_notice'], true)) {
            $this->saveNoticeOrder($action === 'move_notice');
        } elseif ($this->section === 'settings' && in_array($action, ['notice_save', 'notice_visibility', 'notice_delete'], true)) {
            $this->manageNotice($action, $id);
        } elseif ($action === 'meal_menu' && $this->section === 'meals') {
            $this->lockWeeklyMenu();
            $data = KubusHome::validateMenu($_POST, KubusHome::menuData($this->settings));
            if ($data['mode'] === 'image') {
                $imageAlt = $this->text('image_alt', 350);
                $image = $this->optionalUpload('meal_image_file', $this->text('meal_image', 255), $this->mealCategory());
                if (CmsMedia::localFile($image, ['image']) === '') {
                    throw new InvalidArgumentException('Wgraj grafikę jadłospisu albo wybierz ją z biblioteki.');
                }
                $data['image'] = $image;
                $data['image_alt'] = $imageAlt;
            }
            $this->setting('weekly_menu', json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $this->message = 'Jadłospis został zapisany.';
        } elseif ($action === 'page' && $this->section === 'pages') {
            $existing = $id ? $this->editableSubpage($id) : null;
            if ($existing && $this->isHiddenPage($existing)) { throw new OutOfBoundsException('Tej strony nie edytuje się w panelu.'); }
            $title = $this->required('title', 255);
            $url = !empty($existing['public_path']) ? $existing['url'] : $this->required('url', 160);
            if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $url)) { throw new InvalidArgumentException('Adres strony: użyj małych liter, cyfr i myślników.'); }
            if ((!$existing || $url !== $existing['url']) && (in_array($url, [...CmsSite::reservedPageSlugs(), 'jadlospis'], true) || CmsSite::alias('/' . $url) || CmsSite::find('/' . $url))) { throw new InvalidArgumentException('Ten adres jest zarezerwowany dla innej sekcji strony. Wybierz inny.'); }
            if ($this->execute('SELECT id FROM pages WHERE url=? AND id<>? LIMIT 1', [$url, $id])->fetchColumn()) {
                throw new InvalidArgumentException('Ten adres strony jest już zajęty.');
            }
            $content = $this->submittedPageContent($existing);
            $category = CmsContent::languageCategoryId('pl');
            $published = $this->checked('is_published');
            $values = [$title, $this->text('title_seo', 255), $content, $url, $this->text('description', 1500), $this->keywords('keywords'), $published, $category];
            if ($id) { $values[] = $id; $this->execute("UPDATE pages SET title=?,title_seo=?,content=?,url=?,description=?,keywords=?,is_published=?,category=? WHERE id=? AND type='subpage'", $values); }
            else { $this->execute("INSERT INTO pages (title,title_seo,content,url,description,keywords,is_published,category,show_in_menu,who_fill,type) VALUES (?,?,?,?,?,?,?,?,0,1,'subpage')", $values); }
            $pageId = $id ?: (int) $this->pdo->lastInsertId();
            $this->savePageGroup($pageId);
            if ($existing && !$existing['public_path'] && $existing['url'] !== $url) {
                $this->execute('INSERT INTO url_aliases (source_path,target_page_id,fragment) VALUES (?,?,?)',
                    ['/' . $existing['url'], $pageId, '']);
            }
            $parent = $this->id($_POST['parent_id'] ?? (string) ($existing['parent_id'] ?? 0));
            $changedParent = $parent !== (int) ($existing['parent_id'] ?? 0);
            $seen = [$pageId => true]; $ancestor = $parent;
            $offerChild = false;
            while ($ancestor) {
                if (isset($seen[$ancestor])) { throw new InvalidArgumentException('Strona nie może być własnym przodkiem.'); }
                $seen[$ancestor] = true;
                $parentRow = $this->existing('pages', $ancestor, " AND type='subpage'");
                if ($ancestor === $parent) {
                    $offerChild = KubusOffer::isRoot($parentRow);
                    $section = $this->childSection($parent) ?? $this->childSection((int) $parentRow['parent_id']);
                    if ($changedParent && $section) {
                        throw new InvalidArgumentException('Tymi wpisami zarządzasz w sekcji „' . self::SECTIONS[$section][0] . '”. Wybierz inną stronę nadrzędną.');
                    }
                }
                if (str_starts_with($parentRow['url'], 'sekcja-')) { throw new InvalidArgumentException('Sekcja strony głównej nie może być stroną nadrzędną.'); }
                if ((int) $parentRow['category'] !== $category) { throw new InvalidArgumentException('Strona nadrzędna musi mieć ten sam język.'); }
                $ancestor = (int) ($parentRow['parent_id'] ?? 0);
            }
            if ($offerChild && isset($_POST['offer_icon'])) {
                $icon = $this->text('offer_icon', 32);
                $iconKey = KubusOffer::iconSetting($pageId);
                if ($icon === 'auto') {
                    $this->execute('DELETE FROM settings WHERE setting_key=?', [$iconKey]);
                } elseif (isset(KubusOffer::ICONS[$icon])) {
                    $this->setting($iconKey, $icon);
                } else {
                    throw new InvalidArgumentException('Wybierz ikonę z listy.');
                }
            }
            $image = $this->submittedPageImage($existing);
            if (isset($_POST['noindex_fields'])) { $this->execute('UPDATE pages SET is_hide=? WHERE id=?', [$this->checked('noindex'),$pageId]); }
            // Short description: the lead under the heading of main subpages and the text of offer cards.
            if (array_key_exists('content_short', $_POST)) { $short = $this->text('content_short', 400); $this->execute('UPDATE pages SET content_short=? WHERE id=?', [$short === '' ? null : $short, $pageId]); }
            $this->execute('UPDATE pages SET parent_id=?,img=?,img_title=? WHERE id=?', [$parent ?: null,$image,array_key_exists('page_image_alt', $_POST) ? $this->text('page_image_alt',255) : (string) ($existing['img_title'] ?? ''),$pageId]);
            if ($existing && CmsSite::pagePath($existing) === KubusAbout::PATH && isset($_POST['about_activities_image'])) {
                $this->saveAboutActivitiesImage();
            }

            $this->message = 'Strona „' . $title . '” zapisana' . ($published ? '.' : ' jako ukryta.');
            $this->redirect = $this->pageListQuery(['id' => $pageId]);
        } elseif ($action === 'editor_image' && $this->section === 'pages') {
            // Images added in the content editor: the same WebP conversion and size rules as other uploads.
            if (!isset($_FILES['file'])) { throw new InvalidArgumentException('Wybierz zdjęcie do wstawienia.'); }
            $this->payload = ['location' => $this->upload($_FILES['file'], ['image'], $this->uploadCategory('media_category'))];
            $this->message = 'Zdjęcie dodane do treści.';
        } elseif ($action === 'delete_pages' && $this->section === 'pages') {
            $this->deletePages();
        } elseif ($action === 'user_add' && $this->section === 'users') {
            $login = $this->required('login', 255);
            if (!filter_var($login, FILTER_VALIDATE_EMAIL)) { throw new InvalidArgumentException('Login musi być adresem e-mail. Dzięki temu można samodzielnie odzyskać hasło.'); }
            if ($this->countRows('SELECT COUNT(*) FROM users WHERE login=?', [$login])) { throw new InvalidArgumentException('Konto z tym adresem już istnieje.'); }
            $this->execute('INSERT INTO users (login,password) VALUES (?,?)', [$login, password_hash($this->newPassword(), PASSWORD_DEFAULT)]);
            $this->message = 'Konto ' . $login . ' utworzone. Przekaż hasło tej osobie bezpiecznym kanałem.';
        } elseif ($action === 'user_password' && $this->section === 'users') {
            $row = $this->existing('users', $id);
            $hash = password_hash($this->newPassword(), PASSWORD_DEFAULT);
            $this->execute('UPDATE users SET password=?,password_hash_link=NULL,hash_expire=NULL WHERE id=?', [$hash, $id]);
            // The new password ends every session of the account; keep only the one that changed it.
            if ($id === $_SESSION['user_id']) { CmsAuth::openSession(['password' => $hash] + $row); }
            $this->message = 'Hasło konta ' . $row['login'] . ' zmienione. Pozostałe sesje tego konta zostały zakończone.';
        } elseif ($action === 'user_delete' && $this->section === 'users') {
            $row = $this->existing('users', $id);
            if (hash_equals((string) $row['login'], (string) ($_SESSION['login'] ?? ''))) { throw new InvalidArgumentException('Nie możesz usunąć konta, na którym jesteś zalogowany.'); }
            if ($this->countRows('SELECT COUNT(*) FROM users') <= 1) { throw new InvalidArgumentException('To ostatnie konto. Panel musi mieć przynajmniej jedno.'); }
            $this->execute('DELETE FROM users WHERE id=?', [$id]);
            $this->message = 'Konto ' . $row['login'] . ' usunięte.';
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
            [$pl, $en] = $this->menuLabels($row['kind'], $row);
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
        } elseif ($this->section === 'staff') {
            $this->manageStaff($action, $id);
        } elseif ($action === 'toggle_visibility' && $this->section === 'pages') {
            $page = $this->editableSubpage($id);
            if ($this->isHiddenPage($page)) { throw new OutOfBoundsException('Tej strony nie edytuje się na liście podstron.'); }
            $this->togglePageVisibility($page);
            $this->redirect = $this->pageListQuery();
        } elseif ($this->section === 'media' && in_array($action, ['media_category_save', 'media_category_remove', 'media_assign'], true)) {
            $this->manageMediaCategories($action, $id);
        } elseif ($action === 'media_upload' && $this->section === 'media') {
            // The library window of an image field accepts only images; a music field only sound.
            $kind = $this->text('kind', 10);
            $kinds = in_array($kind, ['image', 'audio'], true) ? [$kind] : ['image', 'audio'];
            $category = $this->uploadCategory('media_category');
            $items = array_map(fn($row) => $this->mediaItem($row, []), $this->uploadMediaFiles($kinds, $category));
            $this->message = $this->plural(count($items), 'plik dodany', 'pliki dodane', 'plików dodanych') . ' do biblioteki.';
            $this->payload = ['items' => $items];
            $this->redirect = '/admin/cms?section=media' . ($category ? '&category=' . $category : '');
        } elseif ($action === 'media_title' && $this->section === 'media') {
            $this->existing('images', $id, ' AND id_gallery=' . (int) CmsMedia::galleryId($this->pdo));
            $this->execute('UPDATE images SET title=? WHERE id=?', [$this->text('title', 255), $id]);
            $this->message = 'Nazwa pliku zapisana.';
            $this->media = $this->loadMediaFilter();
            $this->redirect = $this->mediaQuery(['details' => $id]) . '#media-details';
        } elseif ($action === 'media_delete' && $this->section === 'media') {
            $this->lockWeeklyMenu();
            $row = $this->existing('images', $id, ' AND id_gallery=' . (int) CmsMedia::galleryId($this->pdo) . ' FOR UPDATE');
            $this->settings[KubusAbout::ACTIVITIES_IMAGE_SETTING] = (string) $this->execute(
                'SELECT value FROM settings WHERE setting_key=? FOR UPDATE', [KubusAbout::ACTIVITIES_IMAGE_SETTING]
            )->fetchColumn();
            $url = CmsMedia::url($row['name']);
            $usage = $this->mediaUsage()[$url] ?? [];
            if ($usage) { throw new InvalidArgumentException('Ten plik jest używany: ' . implode(', ', array_column($usage, 0)) . '. Najpierw wybierz tam inny plik.'); }
            $this->execute('DELETE FROM images WHERE id=?', [$id]);
            $this->retiredImages[] = $url;
            $this->message = str_starts_with($url, '/uploads/') ? 'Plik „' . ($row['title'] ?: basename($url)) . '” usunięty.' : 'Plik „' . ($row['title'] ?: basename($url)) . '” usunięty z biblioteki. Należy do plików strony, więc zostaje na serwerze.';
            $this->media = $this->loadMediaFilter();
            $this->redirect = $this->mediaQuery();
        } elseif ($this->section === 'galleries') {
            $this->manageAlbum($action, $id);
        } else {
            throw new InvalidArgumentException('Nieznana operacja.');
        }
    }

    private function submittedPageImage(?array $existing): string
    {
        $image = array_key_exists('page_image', $_POST) ? $this->text('page_image', 255) : (string) ($existing['img'] ?? '');
        $image = $this->optionalUpload('page_image_file', $image);
        if ($image !== '' && CmsContent::image($image) === '') { throw new InvalidArgumentException('Wybierz istniejące zdjęcie.'); }
        return $image;
    }

    private function togglePageVisibility(array $page): void
    {
        $published = !(bool) $page['is_published'];
        $this->execute('UPDATE pages SET is_published=? WHERE id=?', [(int) $published, $page['id']]);
        $this->message = $this->section === 'staff'
            ? ($published ? 'Opublikowano profil pracownika.' : 'Ukryto profil pracownika.')
            : ($published ? 'Podstrona jest widoczna.' : 'Podstrona została ukryta.');
        $this->payload = ['published' => $published];
    }

    public function canDeletePage(array $row): bool
    {
        // These pages supply the public lists and activity plan.
        return empty($row['route']) && $row['type'] === 'subpage'
            && !in_array(rtrim($this->pageLink($row), '/'), [
                '', '/galeria', '/aktualnosci', self::STAFF_PATH, rtrim(KubusResources::SCHEDULES['activity-plan']['url'], '/'),
            ], true);
    }

    private function pagesForDeletion(bool $lock): array
    {
        if (!$lock && isset($_POST['single_page'])) {
            $ids = [$_POST['single_page']];
        } elseif (isset($_POST['page_ids_json'])) {
            $ids = json_decode($this->text('page_ids_json', 200000), true, 2);
        } else {
            $ids = isset($_POST['pages_complete']) ? ($_POST['page_ids'] ?? []) : [];
        }
        if (!is_array($ids) || !array_is_list($ids) || !$ids || count($ids) > 10000) {
            throw new InvalidArgumentException('Zaznacz podstrony do usunięcia. Jeśli lista jest zbyt długa, wybierz mniej pozycji.');
        }
        $ids = array_values(array_unique(array_map(fn($id) => $this->id($id, false), $ids)));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->execute(
            "SELECT id, title, type, route, url, public_path, parent_id, is_published, SHA2(content,256) AS content_hash
             FROM pages WHERE id IN ($marks) ORDER BY id" . ($lock ? ' FOR UPDATE' : ''), $ids
        )->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) !== count($ids)) {
            throw new InvalidArgumentException('Lista podstron zmieniła się. Sprawdź zaznaczenie i spróbuj ponownie.');
        }
        foreach ($rows as $row) {
            if (!$this->canDeletePage($row) || $this->childSection((int) $row['parent_id'])) {
                throw new InvalidArgumentException('Wśród wybranych pozycji jest strona systemowa, album lub profil pracownika. Nie usunięto żadnej podstrony.');
            }
        }
        return $rows;
    }

    private function deletePages(): void
    {
        $rows = $this->pagesForDeletion(true);
        if (($_POST['selection_version'] ?? '') !== hash('sha256', serialize($rows))) {
            throw new InvalidArgumentException('Wybrane podstrony zmieniły się od czasu potwierdzenia. Sprawdź je ponownie.');
        }
        $ids = array_column($rows, 'id');
        $this->deletePageRows($ids);
        $this->message = 'Usunięto ' . $this->plural(count($ids), 'podstronę', 'podstrony', 'podstron') . '.';
        $this->redirect = $this->pageListQuery();
    }

    private function deletePageRows(array $ids): void
    {
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $this->execute("UPDATE pages SET parent_id=NULL WHERE parent_id IN ($marks)", $ids);
        $this->execute("DELETE FROM menu_items WHERE kind='page' AND target IN ($marks)", $ids);
        $this->execute("DELETE FROM url_aliases WHERE target_page_id IN ($marks)", $ids);
        $this->execute("DELETE FROM settings WHERE setting_key IN ($marks)", array_map(KubusOffer::iconSetting(...), $ids));
        $selection = $this->execute("SELECT value FROM settings WHERE setting_key='home_news_selection' FOR UPDATE")->fetchColumn();
        $news = json_decode($selection ?: '', true);
        if (is_array($news['articles'] ?? null) && array_intersect($news['articles'], $ids)) {
            $news['articles'] = array_values(array_diff($news['articles'], $ids));
            $this->setting('home_news_selection', json_encode($news, JSON_THROW_ON_ERROR));
        }
        $this->execute("DELETE FROM pages WHERE type='subpage' AND id IN ($marks)", $ids);
    }

    private function staffRoot(bool $lock = false): array
    {
        return $this->execute(
            "SELECT * FROM pages WHERE public_path IN (?,?) AND type='subpage' AND category=? AND route IS NULL LIMIT 1"
            . ($lock ? ' FOR UPDATE' : ''),
            [self::STAFF_PATH, self::STAFF_PATH . '/', CmsContent::languageCategoryId('pl')]
        )->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    private function loadStaff(int $id): void
    {
        $this->staffPage = $this->staffRoot();
        if (!$this->staffPage) {
            $this->error = 'Brakuje strony z listą pracowników. Sprawdź podstronę kadry w panelu.';
            return;
        }
        $root = (int) $this->staffPage['id'];
        if (!$this->editing) {
            $this->records = CmsContent::query(
                "SELECT id,title,img,content_short,is_published FROM pages
                 WHERE parent_id=? AND type='subpage' AND route IS NULL ORDER BY queue,id", [$root]
            );
        } elseif ($id === $root && !isset($_GET['remove'])) {
            $this->record = $this->staffPage;
        } elseif (isset($_GET['id']) || isset($_GET['remove'])) {
            $this->record = CmsContent::query(
                "SELECT * FROM pages WHERE id=? AND parent_id=? AND type='subpage' AND route IS NULL", [$id, $root]
            )[0] ?? [];
            if (!$this->record) {
                http_response_code(404);
                $this->editorAvailable = false;
                $this->error = 'Nie znaleziono takiego pracownika na liście kadry.';
            }
        }
    }

    private function staffSummary(string $content): string
    {
        $spaced = preg_replace('~<(?:br\b[^>]*|/(?:p|div|li|h[2-4]|td|th))>~i', ' ', $content);
        $text = html_entity_decode(strip_tags($spaced), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if (mb_strlen($text) <= 200) { return $text; }
        return rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($text, 0, 199))) . '…';
    }

    private function staffVersion(array $row): string
    {
        // Reordering does not change any field in the profile editor.
        unset($row['queue']);
        return hash('sha256', serialize($row));
    }

    private function saveStaffOrder(int $parent, bool $singleMove): void
    {
        // The parent is already locked by manageStaff, including for additions and deletions.
        $current = array_map('strval', $this->execute(
            "SELECT id FROM pages WHERE parent_id=? AND type='subpage' AND route IS NULL ORDER BY queue,id FOR UPDATE",
            [$parent]
        )->fetchAll(PDO::FETCH_COLUMN));
        if (($_POST['staff_order_version'] ?? null) !== implode(',', $current)) {
            throw new InvalidArgumentException('Lista pracowników zmieniła się. Odśwież panel i spróbuj ponownie.');
        }

        $order = $this->requestedOrder($current, 'staff', $singleMove);
        $update = $this->pdo->prepare('UPDATE pages SET queue=? WHERE id=? AND parent_id=?');
        foreach ($order as $index => $id) {
            $update->execute([$index + 1, $id, $parent]);
        }
        $this->payload['version'] = implode(',', $order);
        $this->message = 'Kolejność pracowników została zapisana.';
        $this->redirect = '/admin/cms?section=staff#staff-title';
    }

    private function manageStaff(string $action, int $id): void
    {
        $root = $this->staffRoot(true);
        if (!$root) { throw new OutOfBoundsException('Brakuje strony z listą pracowników.'); }
        $parent = (int) $root['id'];
        if (in_array($action, ['reorder_staff', 'move_staff'], true)) {
            $this->saveStaffOrder($parent, $action === 'move_staff');
            return;
        }
        $intro = $action === 'staff_intro';
        if ($intro && $id !== $parent) { throw new OutOfBoundsException('Nie znaleziono strony kadry.'); }
        $row = $intro ? $root : ($id ? $this->existing('pages', $id, " AND parent_id=$parent AND type='subpage' AND route IS NULL FOR UPDATE") : null);
        if ($action === 'toggle_visibility' && $row) {
            $this->togglePageVisibility($row);
            return;
        }
        if ($row && ($_POST['version'] ?? '') !== $this->staffVersion($row)) {
            throw new InvalidArgumentException('Dane zmieniły się w innym oknie. Skopiuj poprawki i otwórz formularz ponownie.');
        }
        if ($action === 'staff_delete' && $row && $this->canDeletePage($row)) {
            if ($this->countRows('SELECT COUNT(*) FROM pages WHERE parent_id=?', [$id])) {
                throw new InvalidArgumentException('Profil ma podstrony. Przenieś je przed usunięciem pracownika.');
            }
            $this->deletePageRows([$id]);
            $this->message = 'Usunięto profil pracownika. Pliki pozostały w Mediach.';
            return;
        }
        if (!$intro && $action !== 'staff_save') { throw new InvalidArgumentException('Nieznana operacja.'); }
        $name = $intro ? '' : $this->required('staff_name', 255);
        $content = $this->submittedPageContent($row);
        $image = $this->submittedPageImage($row);
        $alt = $image !== '' ? $this->text('page_image_alt', 255) : '';
        if ($intro) {
            $this->execute('UPDATE pages SET content=?,img=?,img_title=? WHERE id=?', [$content, $image, $alt, $parent]);
            $this->message = 'Zapisano zdjęcie i opis strony kadry.';
            return;
        }

        $short = $this->text('content_short', 400);
        if ($short === '') { $short = $this->staffSummary($content); }
        if ($content === '' && $short !== '') { $content = '<p>' . $this->e($short) . '</p>'; }
        $published = $this->checked('is_published');
        if ($row) {
            // Preserve imported title prefixes, permanent links and any hand-edited metadata.
            $oldName = CmsSite::cardTitle($root['title'], $row['title']);
            $title = substr($row['title'], 0, -strlen($oldName)) . $name;
            if (mb_strlen($title) > 255) { throw new InvalidArgumentException('Skróć imię i nazwisko pracownika.'); }
            [$oldSeo, $oldDescription] = $this->seoDefaults($row);
            $seo = $row['title_seo'] === $oldSeo && $title !== $row['title'] ? '' : $row['title_seo'];
            $description = $row['description'] === $oldDescription ? $short : $row['description'];
            $this->execute('UPDATE pages SET title=?,title_seo=?,description=?,content=?,content_short=?,img=?,img_title=?,is_published=? WHERE id=?',
                [$title, $seo, $description, $content, $short, $image, $alt, $published, $id]);
        } else {
            $queue = 1 + (int) $this->execute('SELECT MAX(queue) FROM pages WHERE parent_id=?', [$parent])->fetchColumn();
            $this->execute("INSERT INTO pages (title,title_seo,url,description,keywords,content,content_short,img,img_title,is_published,category,parent_id,queue,show_in_menu,who_fill)
                VALUES (?,'','',?,'',?,?,?,?,?,?,?,?,0,1)", [$name, $short, $content, $short, $image, $alt, $published, $root['category'], $parent, $queue]);
            $id = (int) $this->pdo->lastInsertId();
            $slug = 'pracownik-' . $id;
            $this->execute('UPDATE pages SET url=?,public_path=? WHERE id=?', [$slug, self::STAFF_PATH . '/' . $slug . '/', $id]);
        }
        $this->message = $published ? 'Zapisano profil pracownika.' : 'Zapisano ukryty profil pracownika.';
    }

    private function savePageGroup(int $pageId): void
    {
        if (!isset($_POST['page_group_id'])) { return; }
        $selection = $_POST['page_group_id'];
        $name = $this->text('page_group_new', 100);
        $group = 0;
        if ($name === '' && is_string($selection) && $selection !== 'all') {
            $name = self::PAGE_GROUPS[$selection] ?? '';
        }
        if ($name !== '') {
            if (mb_strtolower($name) === mb_strtolower(self::PAGE_GROUPS['all'])) {
                throw new InvalidArgumentException('Wpisz inną nazwę kategorii niż „Wszystkie”.');
            }
            $this->execute('INSERT INTO page_groups (name) VALUES (?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)', [$name]);
            $group = (int) $this->pdo->lastInsertId();
        } elseif ($selection !== 'auto' && $selection !== '0') {
            $group = $this->id($selection, false);
            $this->existing('page_groups', $group);
        }

        if ($group) {
            $this->execute('INSERT INTO page_group_assignments (page_id,group_id) VALUES (?,?) ON DUPLICATE KEY UPDATE group_id=?', [$pageId, $group, $group]);
        } else {
            $this->execute('DELETE FROM page_group_assignments WHERE page_id=?', [$pageId]);
        }
    }

    private function manageAlbum(string $action, int $id): void
    {
        $root = $this->albumRoot();
        if (!$root) { throw new OutOfBoundsException('Brakuje podstrony Galeria.'); }
        $album = $id ? $this->existing('pages', $id, " AND parent_id=$root AND type='subpage' FOR UPDATE") : null;
        if ($action === 'gallery_save') {
            $title = $this->required('title', 255);
            $date = $this->text('event_date', 20);
            if ($date !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
                || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))) {
                throw new InvalidArgumentException('Podaj poprawną datę albumu.');
            }
            $published = (int) $this->checked('is_published');
            if ($album) {
                $this->execute('UPDATE pages SET title=?,event_date=?,is_published=? WHERE id=?', [$title, $date ?: null, $published, $id]);
            } else {
                $this->existing('pages', $root, ' FOR UPDATE');
                $queue = (int) $this->execute('SELECT queue FROM pages WHERE parent_id=? ORDER BY queue LIMIT 1 FOR UPDATE', [$root])->fetchColumn() - 1;
                $this->execute("INSERT INTO pages (url,title,title_seo,content,description,keywords,show_in_menu,who_fill,is_published,category,parent_id,event_date,queue)
                    VALUES ('',?,'','','','',0,1,?,?,?,?,?)", [$title, $published, CmsContent::languageCategoryId('pl'), $root, $date ?: null, $queue]);
                $id = (int) $this->pdo->lastInsertId();
                $slug = 'album-' . $id;
                $this->execute('UPDATE pages SET url=?,public_path=? WHERE id=?', [$slug, '/galeria/' . $slug, $id]);
            }
            $this->message = $album ? 'Zmiany w albumie zapisane.' : 'Album utworzony. Możesz dodać zdjęcia.';
            $this->redirect = $this->albumUrl(['id' => $id]);
            return;
        }
        if (!$album) { throw new OutOfBoundsException('Wybierz album.'); }
        if ($action === 'gallery_delete') {
            if ($this->countRows('SELECT COUNT(*) FROM pages WHERE parent_id=?', [$id])) {
                throw new InvalidArgumentException('Album ma podstrony. Przenieś je przed usunięciem albumu.');
            }
            $this->execute("DELETE FROM menu_items WHERE kind='page' AND target=?", [(string) $id]);
            $this->execute('DELETE FROM url_aliases WHERE target_page_id=?', [$id]);
            $this->execute('DELETE FROM pages WHERE id=?', [$id]);
            $this->message = 'Album usunięty. Zdjęcia pozostały w Mediach.';
            $this->redirect = $this->albumUrl();
            return;
        }

        $content = new CmsAlbum($album['content']);
        $cover = $album['img'];
        $coverAlt = $album['img_title'];
        if ($action === 'gallery_remove_photos') {
            if (isset($_POST['single_photo'])) {
                $keys = [$_POST['single_photo']];
            } else {
                $encoded = $_POST['photo_keys_json'] ?? '';
                $keys = is_string($encoded) && $encoded !== '' ? json_decode($encoded, true, 2) : ($_POST['photo_keys'] ?? []);
                if (!isset($_POST['photo_complete'])) { $keys = []; }
            }
            if (!is_array($keys) || !$keys || !array_is_list($keys) || array_filter($keys, fn($key) => !is_string($key) || !preg_match('/^[a-f0-9]{64}$/D', $key))) {
                throw new InvalidArgumentException('Zaznacz zdjęcia do usunięcia z albumu.');
            }
            $removed = $content->remove(array_unique($keys));
            if (!$removed) { throw new OutOfBoundsException('Zdjęcia zostały już usunięte z albumu.'); }
            foreach ($removed as $photo) {
                if ($cover === $photo['thumb'] || $cover === $photo['url']) { $cover = null; break; }
            }
            $this->message = 'Usunięto zdjęcia z albumu: ' . count($removed) . '. Pliki pozostały w Mediach.';
        } elseif (in_array($action, ['gallery_upload', 'gallery_add_photos'], true)) {
            $category = $this->systemMediaCategory('galleries');
            if (!$category) { throw new InvalidArgumentException('Zaimportuj aktualizację bazy, aby utworzyć kategorię Galerie w Mediach.'); }
            $rows = $action === 'gallery_upload' ? $this->uploadMediaFiles(['image'], $category) : $this->albumLibrarySelection($category);
            $photos = array_map(fn($row) => [
                'url' => CmsMedia::url($row['name']),
                'thumb' => $this->mediaThumb(CmsMedia::url($row['name']), $row['name']),
                'title' => $row['title'] ?: basename($row['name']),
            ], $rows);
            $added = $content->add($photos);
            $this->message = $added ? 'Zdjęcia dodane do albumu: ' . $added . '.' : 'Wybrane zdjęcia są już w tym albumie.';
            if (!$added) { $this->redirect = $this->albumUrl(['id' => $id]) . '#album-photos'; return; }
        } else {
            throw new InvalidArgumentException('Nieznana operacja.');
        }
        if (!$cover) {
            $photos = $content->photos();
            $first = reset($photos);
            $cover = $first['thumb'] ?? null;
            $coverAlt = $first['alt'] ?? null;
        }
        $this->execute('UPDATE pages SET content=?,img=?,img_title=? WHERE id=?', [$content->html(), $cover, $coverAlt, $id]);
        $filters = $action === 'gallery_remove_photos' ? $this->loadMediaFilter('cms_gallery_limit') : [];
        $this->redirect = $this->albumUrl(['id' => $id, 'q' => $filters['q'] ?? '', 'view' => $filters['view'] ?? '', 'per_page' => $filters['per_page'] ?? '', 'page' => $filters['page'] ?? null]) . '#album-photos';
    }

    private function albumLibrarySelection(int $category): array
    {
        $raw = $_POST['photo_ids'] ?? [];
        if (!is_array($raw) || !$raw || count($raw) > 500) { throw new InvalidArgumentException('Wybierz od 1 do 500 zdjęć z biblioteki.'); }
        $ids = array_values(array_unique(array_map(fn($id) => $this->id($id, false), $raw)));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->execute("SELECT id,name,title FROM images WHERE id_gallery=? AND id IN ($placeholders) ORDER BY id FOR UPDATE",
            [CmsMedia::galleryId($this->pdo), ...$ids])->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
        if (count($rows) !== count($ids)) { throw new OutOfBoundsException('Lista mediów się zmieniła. Wybierz zdjęcia ponownie.'); }
        foreach ($rows as $id => $row) {
            if (CmsMedia::localFile(CmsMedia::url($row['name']), ['image']) === '') { throw new InvalidArgumentException('Wybierz dostępne obrazy z biblioteki.'); }
            $this->assignMedia($id, $category);
        }
        return array_map(fn($id) => $rows[$id], $ids);
    }

    private function lockWeeklyMenu(): void
    {
        $this->settings['weekly_menu'] = (string) $this->execute(
            "SELECT value FROM settings WHERE setting_key='weekly_menu' FOR UPDATE"
        )->fetchColumn();
    }

    private function setting(string $key, string $value): void
    {
        $this->execute('INSERT INTO settings (setting_key,value) VALUES (?,?) ON DUPLICATE KEY UPDATE value=?', [$key, $value, $value]);
    }

    private function saveAboutActivitiesImage(): void
    {
        $src = $this->optionalUpload('about_activities_image_file', $this->text('about_activities_image', 255));
        if ($src !== '' && $src !== KubusAbout::DEFAULT_ACTIVITIES_IMAGE) {
            $imageId = $this->execute('SELECT id FROM images WHERE name=? AND id_gallery=? FOR UPDATE',
                [CmsMedia::nameFromUrl($src), CmsMedia::galleryId($this->pdo)])->fetchColumn();
            if (!$imageId || CmsContent::image($src) === '') {
                throw new InvalidArgumentException('Wybierz dostępne zdjęcie do treści z biblioteki Mediów.');
            }
        }
        $image = ['src' => $src, 'alt' => $src !== '' ? $this->text('about_activities_alt', 255) : ''];
        $this->setting(KubusAbout::ACTIVITIES_IMAGE_SETTING, json_encode($image, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public function routineSelection(): ?string
    {
        $key = $_GET['routine'] ?? 'daily-routine';
        return is_string($key) && ($key === 'new' || in_array($key, KubusResources::routineKeys($this->settings), true))
            ? $key : null;
    }

    public function routineAdminUrl(string $key = 'daily-routine'): string
    {
        return '/admin/cms?section=daily-routine' . ($key === 'daily-routine' ? '' : '&routine=' . rawurlencode($key));
    }

    private function procedurePageId(): ?int
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$id) { return null; }
        $page = $this->execute("SELECT url,public_path FROM pages WHERE id=? AND category=? AND type='subpage'",
            [$id, CmsContent::languageCategoryId('pl')])->fetch(PDO::FETCH_ASSOC);
        return $page && CmsSite::pagePath($page) === KubusAbout::PATH ? $id : null;
    }

    private function previewResource(): void
    {
        $slug = $_GET['document'];
        if (is_string($slug) && $this->section === 'pages' && isset(KubusResources::PROCEDURES[$slug]) && $this->procedurePageId() !== null) {
            $data = KubusResources::procedure($this->settings, $slug);
        } elseif (isset(KubusResources::SCHEDULES[$this->section])) {
            $key = $this->section === 'daily-routine' ? $this->routineSelection() : $this->section;
            if ($key === null || $key === 'new' || $slug !== KubusResources::scheduleType($key)['slug']) { return; }
            $data = KubusResources::schedule($this->settings, $key);
        } else {
            return;
        }
        // The panel's HTML buffer adds tokens to forms. Keep document bytes intact.
        ob_end_clean();
        KubusResources::serve($slug, $data['file'], false);
    }

    private function activityPlanPage(bool $lock = false): array
    {
        return $this->execute(
            "SELECT id,content FROM pages WHERE category=? AND type='subpage' AND public_path=?" . ($lock ? ' FOR UPDATE' : ''),
            [CmsContent::languageCategoryId('pl'), KubusResources::SCHEDULES['activity-plan']['url']]
        )->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    private function submittedPageContent(?array $existing): string
    {
        if ($existing && !isset($_POST['content'])) { return (string) $existing['content']; }
        if ($existing && isset($_POST['content_version']) && $_POST['content_version'] !== hash('sha256', (string) $existing['content'])) {
            throw new InvalidArgumentException('Opis planu zmienił się w innym oknie. Skopiuj swoje poprawki i odśwież stronę przed ponownym zapisem.');
        }
        $submitted = $this->text('content', 400000);
        $content = $existing && trim($existing['content']) === $submitted
            ? $existing['content'] : self::cleanHtml($submitted);
        if (strlen($content) > 500000) {
            throw new InvalidArgumentException('Treść jest zbyt obszerna. Skróć ją lub podziel na kilka podstron.');
        }
        return $content;
    }

    private function saveResource(bool $isSchedule): void
    {
        $key = $isSchedule ? $this->section : $this->text('resource', 80);
        $procedurePageId = $isSchedule ? null : $this->procedurePageId();
        $newRoutine = false;
        if ($isSchedule && $key === 'daily-routine') {
            $selection = $this->routineSelection();
            if ($selection === null) { throw new OutOfBoundsException('Ten rozkład dnia już nie istnieje.'); }
            $newRoutine = $selection === 'new';
            $key = $newRoutine ? KubusResources::newRoutineKey() : $selection;
        }
        if (!$isSchedule && (!isset(KubusResources::PROCEDURES[$key]) || $procedurePageId === null)) {
            throw new InvalidArgumentException('Procedury edytujesz w podstronie „O przedszkolu”.');
        }
        $setting = KubusResources::settingKey($key);
        if ($newRoutine) {
            $this->lockRoutineOrder();
            $this->execute("INSERT INTO settings (setting_key,value) VALUES (?,'')", [$setting]);
        } elseif (!KubusResources::isAdditionalRoutine($key)) {
            $this->execute("INSERT IGNORE INTO settings (setting_key,value) VALUES (?,'')", [$setting]);
        }
        $stored = $this->execute('SELECT value FROM settings WHERE setting_key=? FOR UPDATE', [$setting])->fetchColumn();
        if ($stored === false) { throw new OutOfBoundsException('Ten rozkład dnia już nie istnieje.'); }
        if (!$newRoutine) { $this->settings[$setting] = (string) $stored; }
        $data = $isSchedule ? KubusResources::schedule($this->settings, $key) : KubusResources::procedure($this->settings, $key);
        $type = $isSchedule ? KubusResources::scheduleType($key) : null;
        $slug = $type['slug'] ?? $key;
        $data['visible'] = $this->checked('resource_visible') === 1;
        if (isset($_POST['button_label'])) {
            $data['button_label'] = $this->text('button_label', KubusResources::MAX_BUTTON_LABEL);
        }
        if ($isSchedule) {
            $mode = $_POST['mode'] ?? null;
            if (!in_array($mode, ['table', 'file'], true)) {
                throw new InvalidArgumentException('Wybierz format tabeli lub dokumentu.');
            }
            $data['mode'] = $mode;
            if ($key === 'activity-plan') {
                $year = $this->text('year', 9);
                if (!preg_match('~^(20[0-9]{2})(?:/([0-9]{4}))?$~D', $year, $parts)
                    || (isset($parts[2]) && (int) $parts[2] !== (int) $parts[1] + 1)) {
                    throw new InvalidArgumentException('Podaj rok lub dwa kolejne lata, np. 2026 lub 2026/2027.');
                }
                $data['year'] = $year;
                if (isset($_POST['content'])) {
                    $page = $this->activityPlanPage(true);
                    if (!$page) { throw new InvalidArgumentException('Brakuje podstrony „Plan zajęć”. Odśwież panel.'); }
                    $content = $this->submittedPageContent($page);
                    if ($content !== $page['content']) {
                        $this->execute('UPDATE pages SET content=? WHERE id=?', [$content, $page['id']]);
                    }
                }
            } else {
                if (isset($_POST['subtitle'])) { $data['subtitle'] = $this->text('subtitle', KubusResources::MAX_SUBTITLE); }
                if (KubusResources::isAdditionalRoutine($key)) {
                    $data['title'] = $this->required('routine_title', KubusResources::MAX_ROUTINE_TITLE);
                }
            }
            if ($mode === 'table') {
                $data['rows'] = KubusResources::validateRows($_POST['rows'] ?? [], count($type['columns']));
                if ($data['visible'] && !$data['rows']) {
                    throw new InvalidArgumentException('Dodaj co najmniej jeden wiersz przed wyświetleniem tabeli na stronie.');
                }
            }
        }
        if (!$isSchedule || $data['mode'] === 'file') {
            $file = $_FILES['resource_file'] ?? [];
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $this->newDocument = KubusResources::upload($file);
                $this->retiredDocument = $data['file'];
                $data['file'] = $this->newDocument;
            }
            if ($data['visible'] && KubusResources::filePath($slug, $data['file']) === '') {
                throw new InvalidArgumentException('Wgraj dokument przed wyświetleniem go na stronie.');
            }
        }
        $value = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (strlen($value) > 60000) {
            throw new InvalidArgumentException('Tabela jest za obszerna. Skróć treść lub wgraj dokument.');
        }
        $this->setting($setting, $value);
        $this->message = !$isSchedule ? 'Procedura została zapisana.'
            : ($key === 'activity-plan' ? 'Plan zajęć został zapisany.' : 'Rozkład został zapisany.');
        if (!$isSchedule) {
            $this->redirect = $this->pageListQuery(['id' => $procedurePageId]) . '#about-procedures';
        } elseif ($this->section === 'daily-routine') {
            $this->redirect = $this->routineAdminUrl($key);
        }
    }

    private function deleteRoutine(): void
    {
        $key = $this->routineSelection();
        if ($key === null || !KubusResources::isAdditionalRoutine($key)) {
            throw new InvalidArgumentException('Wybierz dodatkowy rozkład do usunięcia.');
        }
        $this->lockRoutineOrder();
        $setting = KubusResources::settingKey($key);
        $stored = $this->execute('SELECT value FROM settings WHERE setting_key=? FOR UPDATE', [$setting])->fetchColumn();
        if ($stored === false) { throw new OutOfBoundsException('Ten rozkład dnia już nie istnieje.'); }
        $this->settings[$setting] = (string) $stored;
        $this->retiredDocument = KubusResources::schedule($this->settings, $key)['file'];
        $this->execute('DELETE FROM settings WHERE setting_key=?', [$setting]);
        $this->message = 'Rozkład dnia został usunięty.';
        $this->redirect = $this->routineAdminUrl();
    }

    private function lockRoutineOrder(): void
    {
        // Adding and deleting share this lock with reordering so the list can be validated as a whole.
        $key = KubusResources::ROUTINE_ORDER_SETTING;
        $this->execute("INSERT IGNORE INTO settings (setting_key,value) VALUES (?,'[]')", [$key]);
        $this->execute('SELECT value FROM settings WHERE setting_key=? FOR UPDATE', [$key])->fetchColumn();
    }

    private function saveRoutineOrder(bool $singleMove): void
    {
        $this->lockRoutineOrder();
        $current = KubusResources::routineKeys(CmsContent::settings());
        if (($_POST['routine_order_version'] ?? null) !== KubusResources::routineOrderVersion($current)) {
            throw new InvalidArgumentException('Lista rozkładów zmieniła się. Odśwież panel i spróbuj ponownie.');
        }

        $order = $this->requestedOrder($current, 'routine', $singleMove);
        $this->setting(KubusResources::ROUTINE_ORDER_SETTING, json_encode($order, JSON_THROW_ON_ERROR));
        $this->payload['version'] = KubusResources::routineOrderVersion($order);
        $this->message = 'Kolejność rozkładów została zapisana.';
        $this->redirect = $this->routineAdminUrl($this->routineSelection() ?? 'daily-routine') . '#routine-list-title';
    }

    private function requestedOrder(array $current, string $kind, bool $singleMove): array
    {
        if ($singleMove) {
            [$direction, $key] = array_pad(explode(':', $this->text($kind . '_move', 80), 2), 2, '');
            $index = array_search($key, $current, true);
            if ($index === false || !in_array($direction, ['up', 'down'], true)) {
                throw new InvalidArgumentException('Wskaż pozycję i kierunek przesunięcia.');
            }
            $order = $current;
            $other = $index + ($direction === 'up' ? -1 : 1);
            if (isset($order[$other])) {
                [$order[$other], $order[$index]] = [$order[$index], $order[$other]];
            }
        } else {
            $order = json_decode($this->text($kind . '_order', 60000), true, 2);
            if (!is_array($order) || !array_is_list($order)
                || count($order) !== count($current) || count(array_filter($order, 'is_string')) !== count($order)
                || array_diff($current, $order)) {
                throw new InvalidArgumentException('Prześlij bieżącą listę pozycji w wybranej kolejności.');
            }
        }

        return $order;
    }

    private function saveHomeNews(): void
    {
        $mode = $_POST['news_mode'] ?? '';
        $count = filter_var($_POST['news_count'] ?? null, FILTER_VALIDATE_INT);
        $rawIds = $_POST['news_articles'] ?? [];
        if (!in_array($mode, ['latest', 'manual'], true) || !in_array($count, [2, 3, 4, 5], true) || !is_array($rawIds)) {
            throw new InvalidArgumentException('Wybierz tryb i liczbę wyświetlanych aktualności.');
        }

        $ids = array_values(array_unique(array_map(fn($id) => $this->id($id, false), $rawIds)));
        $available = array_map(fn($article) => (int) $article['id'], KubusHome::newsArticles($ids));
        if ($mode === 'manual' && (!$available || count($ids) !== count($available))) {
            throw new InvalidArgumentException('Wybierz co najmniej jedną aktualność dostępną na stronie.');
        }
        $this->setting('home_news_selection', json_encode(['mode' => $mode, 'count' => $count, 'articles' => $available], JSON_THROW_ON_ERROR));
        $this->message = 'Zapisano wybór aktualności.';
        $this->redirect = '/admin/cms?section=settings#home-news';
    }

    private function saveContactSettings(): void
    {
        $values = [];
        $fields = ['brand_name' => 255, 'address' => 500, 'phone' => 32, 'mobile_phone' => 32,
            'email' => 254, 'bank_account' => 50, 'map_url' => 2000];
        foreach ($fields as $key => $limit) {
            if (!array_key_exists($key, $_POST)) {
                throw new InvalidArgumentException('Formularz jest niepełny. Odśwież ustawienia i spróbuj ponownie.');
            }
            $values[$key] = $key === 'brand_name' ? $this->required($key, $limit) : $this->text($key, $limit);
        }
        foreach (['phone', 'mobile_phone'] as $key) {
            if ($values[$key] !== '' && (!preg_match('/^\+?[\d ()-]+$/D', $values[$key])
                || !preg_match('/^\+?\d{7,15}$/D', KubusContact::phoneNumber($values[$key])))) {
                throw new InvalidArgumentException('Sprawdź numer w polu „' . $this->label($key) . '”.');
            }
        }
        if ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Podaj poprawny adres e-mail.');
        }
        if ($values['bank_account'] !== '') {
            $account = strtoupper(preg_replace('/[\s-]+/u', '', $values['bank_account']));
            if (!preg_match('/^(PL)?\d{26}$/D', $account)) {
                throw new InvalidArgumentException('Numer konta powinien zawierać 26 cyfr. Możesz dodać przedrostek PL.');
            }
            $values['bank_account'] = substr($account, 0, -24) . ' ' . implode(' ', str_split(substr($account, -24), 4));
        }
        if ($values['map_url'] !== '' && (!str_starts_with($values['map_url'], 'https://') || !CmsContent::safeUrl($values['map_url']))) {
            throw new InvalidArgumentException('Link do mapy musi być poprawnym adresem HTTPS.');
        }
        if (array_key_exists('opening_hours', $_POST)) {
            $values['opening_hours'] = $this->text('opening_hours', 500);
        }
        if (isset($_POST['contact_protection'])) {
            foreach (['protect_email', 'protect_phone'] as $key) {
                $values[$key] = (string) $this->checked($key);
            }
        }
        // Keep the original directory as a reference for copies in imported articles.
        if (!isset($this->settings['contact_sources'])) {
            $sources = [$this->record, array_intersect_key($this->settings, $this->record)];
            $this->setting('contact_sources', json_encode($sources, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
        }
        foreach ($values as $key => $value) { $this->setting($key, $value); }
        $this->message = 'Ustawienia zostały zapisane.';
    }

    private function saveHomeSettings(): void
    {
        foreach (KubusHome::BLOCKS as $key => $label) {
            $this->setting('home_' . $key, (string) $this->checked('home_' . $key));
        }
        foreach (['hero_title','hero_lead','about_title','about_summary','recruitment'] as $key) {
            $this->setting($key, $key === 'hero_title' ? $this->required($key, 2000) : $this->text($key, 2000));
        }
        $this->setting('site_ready', (string) $this->checked('site_ready'));
        $this->execute("UPDATE pages SET title_seo=?,description=? WHERE route='home'", [
            $this->text('seo_title_pl', 255), $this->text('seo_description_pl', 500),
        ]);

        $this->message = 'Strona główna została zapisana.';
    }

    private function lockNoticeOrder(): void
    {
        // Adding, deleting and reordering share the same transaction lock.
        $this->execute("INSERT INTO settings (setting_key,value) VALUES ('home_notice_order_lock','')
            ON DUPLICATE KEY UPDATE setting_key=setting_key");
    }

    private function noticeOrderVersion(array $ids): string
    {
        return hash('sha256', implode(',', $ids));
    }

    private function saveNoticeOrder(bool $singleMove): void
    {
        $this->lockNoticeOrder();
        $current = array_map('strval', $this->execute('SELECT id FROM home_notices ORDER BY sort_order,id')->fetchAll(PDO::FETCH_COLUMN));
        if (($_POST['notice_order_version'] ?? null) !== $this->noticeOrderVersion($current)) {
            throw new InvalidArgumentException('Lista kart zmieniła się. Odśwież panel i spróbuj ponownie.');
        }

        $order = $this->requestedOrder($current, 'notice', $singleMove);
        $update = $this->pdo->prepare('UPDATE home_notices SET sort_order=? WHERE id=?');
        foreach ($order as $index => $id) {
            $update->execute([$index + 1, $id]);
        }
        $this->payload['version'] = $this->noticeOrderVersion($order);
        $this->message = 'Kolejność kart została zapisana.';
        $this->redirect = '/admin/cms?section=settings#notices-heading';
    }

    private function manageNotice(string $action, int $id): void
    {
        if ($action === 'notice_delete' || ($action === 'notice_save' && $id === 0)) {
            $this->lockNoticeOrder();
        }
        $notice = $id || $action !== 'notice_save' ? $this->existing('home_notices', $id, ' FOR UPDATE') : null;
        $this->redirect = '/admin/cms?section=settings#notices-heading';

        if ($action === 'notice_delete') {
            $this->execute('DELETE FROM home_notices WHERE id=?', [$id]);
            $this->message = 'Karta została usunięta.';
            return;
        }

        if ($action === 'notice_visibility') {
            $visible = $_POST['notice_visible'] ?? null;
            if (!in_array($visible, ['0', '1'], true)) {
                throw new InvalidArgumentException('Wybierz prawidłowy stan widoczności karty.');
            }
            $this->execute('UPDATE home_notices SET is_visible=? WHERE id=?', [(int) $visible, $id]);
            $notice['is_visible'] = (int) $visible;
            $this->message = match (KubusHome::noticeStatus($notice, date('Y-m-d'))) {
                'scheduled' => 'Karta została włączona i pojawi się w ustalonym terminie.',
                'expired' => 'Karta została włączona. Zmień datę końcową, aby pojawiła się na stronie.',
                'hidden' => 'Karta została ukryta.',
                default => 'Karta jest widoczna na stronie.',
            };
            return;
        }

        $title = $this->text('notice_title', 160);
        $submittedContent = $this->text('notice_content', 22000);
        // Keep the original markup of imported cards when only their titles change.
        $contentUntouched = $notice && (($submittedContent === trim($notice['content'])) || ($_POST['notice_content_edited'] ?? '') === '0');
        $content = $contentUntouched ? $notice['content'] : self::cleanHtml($submittedContent, true);
        if ($title === '' && $content === '') {
            throw new InvalidArgumentException('Wpisz tytuł lub treść karty.');
        }

        $dates = null;
        if (isset($_POST['notice_visible_from']) || isset($_POST['notice_visible_to'])) {
            if (!KubusHome::noticeDatesAvailable()) {
                throw new InvalidArgumentException('Aby zapisać daty widoczności, zaktualizuj bazę danych.');
            }
            $from = isset($_POST['notice_visible_from']) ? $this->text('notice_visible_from', 10) : ($notice['visible_from'] ?? '');
            $to = isset($_POST['notice_visible_to']) ? $this->text('notice_visible_to', 10) : ($notice['visible_to'] ?? '');
            $dates = KubusHome::validateNoticeDates($from, $to);
        }

        if ($notice) {
            $this->execute('UPDATE home_notices SET title=?,content=? WHERE id=?', [$title, $content, $id]);
        } else {
            $sortOrder = (int) $this->execute('SELECT COALESCE(MAX(sort_order),0)+1 FROM home_notices')->fetchColumn();
            $this->execute(
                "INSERT INTO home_notices (block_key,title,content,icon,sort_order,is_visible) VALUES (?,?,?,'',?,?)",
                ['notice-' . bin2hex(random_bytes(16)), $title, $content, $sortOrder, $this->checked('notice_visible')]
            );
            $id = (int) $this->pdo->lastInsertId();
        }
        if ($dates !== null) {
            [$from, $to] = $dates;
            $this->execute('UPDATE home_notices SET visible_from=?,visible_to=? WHERE id=?', [$from, $to, $id]);
        }

        if (isset($_POST['notice_icon'], $_POST['notice_layout'])) {
            $icon = $this->text('notice_icon', 32);
            $layout = $this->text('notice_layout', 16);
            if (!isset(KubusHome::NOTICE_ICONS[$icon], KubusHome::NOTICE_LAYOUTS[$layout])) {
                throw new InvalidArgumentException('Wybierz ikonę i szablon z listy.');
            }
            $this->execute(
                'INSERT INTO home_notice_styles (notice_id,icon,layout) VALUES (?,?,?) ON DUPLICATE KEY UPDATE icon=?,layout=?',
                [$id, $icon, $layout, $icon, $layout]
            );
        }
        $this->message = $notice ? 'Karta została zapisana.' : 'Karta została dodana.';
    }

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
    public function isHiddenPage($row)
    {
        return in_array($row['route'] ?? null, self::HIDDEN_ROUTES, true);
    }
    private function editableSubpage(int $id): array
    {
        $page = $this->existing('pages', $id, " AND type='subpage' FOR UPDATE");
        $section = $this->childSection((int) $page['parent_id']);
        if ($section) {
            throw new InvalidArgumentException('Tym wpisem zarządzasz w sekcji „' . self::SECTIONS[$section][0] . '”.');
        }
        return $page;
    }
    public function pageById($id)
    {
        foreach ($this->records as $row) { if ((int) $row['id'] === (int) $id) { return $row; } }
        return null;
    }
    // The record of a site page in one language, from the loaded list of pages.
    public function pageLanguage($row)
    {
        return CmsContent::languageForCategory((int) ($row['category'] ?? 0)) === 'en' ? 'en' : 'pl';
    }
    // Public address of a page, as the site links to it.
    public function pageLink($row)
    {
        return CmsSite::pagePath($row);
    }

    public function seoDefaults($row)
    {
        return [($row['title'] ?? '') . ' | Kubuś Puchatek', $row['content_short'] ?? ''];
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
            $info['address'] = $row['target'] === 'home' ? '/' : '';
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
        foreach (array_intersect_key(['pl' => 0, 'en' => 1], array_flip(CmsSite::LANGUAGES)) as $lang => $index) {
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
    // Names of a menu item; a link needs one, because it has no name of its own.
    // Without an English site the stored English name is kept as it is.
    private function menuLabels($kind, array $row = [])
    {
        $english = in_array('en', CmsSite::LANGUAGES, true);
        $labels = [$this->text('label_pl', 100), $english ? $this->text('label_en', 100) : trim((string) ($row['label_en'] ?? ''))];
        if ($kind === 'link' && ($english ? $labels === ['', ''] : $labels[0] === '')) { throw new InvalidArgumentException($english ? 'Link potrzebuje nazwy przynajmniej w jednym języku.' : 'Link potrzebuje nazwy.'); }
        return $labels;
    }
    private function menuName($value)
    {
        if (!is_string($value) || !isset(CmsSite::MENUS[$value])) { throw new InvalidArgumentException('Wybierz menu główne albo stopkę.'); }
        return $value;
    }
    // Adds a page to a menu, or removes it, from the page editor.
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
    private function removeUnreferencedImage($path)
    {
        if (!is_string($path) || !preg_match('~^/uploads/(?:media|pretzel)/[a-f0-9]{24}\.(?:webp|svg|avif|mp3|opus)$~D', $path)) { return; }
        try {
            $name = substr($path, strlen('/uploads/'));
            if ($this->execute('SELECT id FROM images WHERE name=? LIMIT 1', [$name])->fetchColumn()) { return; }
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
    public static function cleanHtml($html, bool $notice = false)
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
            if ($tag === 'iframe' && preg_match('~^https://www\.youtube-nocookie\.com/embed/[A-Za-z0-9_-]{11}$~D', $node->getAttribute('src'))) {
                $src = $node->getAttribute('src');
                foreach (iterator_to_array($node->attributes) as $attr) { $node->removeAttribute($attr->name); }
                $node->setAttribute('src', $src);
                $node->setAttribute('title', 'Film z serwisu YouTube');
                $node->setAttribute('loading', 'lazy');
                $node->setAttribute('allowfullscreen', '');
                continue;
            }
            if (in_array($tag, $blocked, true)) { $node->parentNode->removeChild($node); continue; }
            if (!in_array($tag, $allowed, true)) {
                while ($node->firstChild) { $node->parentNode->insertBefore($node->firstChild, $node); }
                $node->parentNode->removeChild($node); continue;
            }
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $name = strtolower($attribute->name); $value = trim($attribute->value); $keep = in_array($name, ['alt', 'title'], true);
                if ($name === 'id' && $tag === 'h2') { $keep = (bool) preg_match('/^ob-[0-9]{1,2}$/D', $value); }
                if ($name === 'class') { $keep = (bool) preg_match('/^(?:price-grid|table-wrap|price-table|aside|steps|num|btn|alt|urgent|services|card|primary-card|seo-article|pdf-subtitle|pdf-faq|pdf-faq-item|pdf-related|content-grid|content-card|source-copy|activity-list|activity|activity__by|facts|chip-list|pcard__lead|pcard__note)(?: (?:price-grid|table-wrap|price-table|aside|steps|num|btn|alt|urgent|services|card|primary-card|seo-article|pdf-subtitle|pdf-faq|pdf-faq-item|pdf-related|content-grid|content-card|source-copy|activity-list|activity|activity__by|facts|chip-list|pcard__lead|pcard__note))*$/D', $value); }
                if ($name === 'href' && $tag === 'a') { $keep = (bool) preg_match('/^#[A-Za-z0-9_-]+$/D', $value) || (bool) CmsContent::safeUrl($value) || (bool) preg_match('/^tel:\+?[0-9]{7,16}$/D', $value) || (bool) preg_match('/^mailto:[a-z0-9._+\-]+@[a-z0-9.\-]+$/iD', $value); }
                if ($notice && $tag === 'div') {
                    if ($name === 'class' && in_array($value, ['pcard__date', 'pcard__body'], true)) { $keep = true; }
                    if ($name === 'data-event-date' && $node->getAttribute('class') === 'pcard__date') {
                        $keep = KubusHome::parseDate($value) !== null;
                    }
                }
                if ($name === 'rel' && $tag === 'a') {
                    $tokens = array_values(array_unique(array_intersect(preg_split('/\s+/', strtolower($value)), ['nofollow','noopener','noreferrer'])));
                    $keep = count($tokens) > 0;
                    if ($keep) { $node->setAttribute('rel', implode(' ', $tokens)); }
                }
                if ($name === 'tabindex' && $tag === 'div' && $node->getAttribute('class') === 'table-wrap') { $keep = $value === '0'; }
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
        if (trim(html_entity_decode($root->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')) === '' && $root->getElementsByTagName('img')->length === 0 && $root->getElementsByTagName('iframe')->length === 0) { return ''; }
        $result = '';
        foreach ($root->childNodes as $node) { $result .= $dom->saveHTML($node); }
        return trim($result);
    }
    public function render() { require dirname(__DIR__) . '/admin/templates/panel/layout.php'; }
}
