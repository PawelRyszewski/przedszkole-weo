<?php
require_once __DIR__.'/PogbudUrls.class.php';

class CmsSite
{
    public const FX_VERSION = '20261022-start1';
    public $lang = 'pl';
    public $route = 'home';
    public $settings = [];
    public $page = [];
    public $event = null;
    public $events = [];
    public $photos = [];
    public $faq = [];
    public $genre = '';
    public $pagination = null;
    // Pages linked to site routes, by route and language. Their addresses are edited in the panel.
    public $routePages = [];
    // The page whose search settings describe this view (only when its language matches).
    private $seoPage = [];
    // Default names of club pages in menus (Polish, English) and the menus the panel edits.
    public const MENU_ROUTES = [
        'events' => ['Wydarzenia', 'Events'], 'about' => ['O nas', 'About'], 'gallery' => ['Galeria', 'Gallery'], 'faq' => ['FAQ', 'FAQ'],
        'contact' => ['Kontakt', 'Contact'], 'booking' => ['Rezerwacje', 'Reservations'], 'collaboration' => ['Współpraca', 'Collaborate'],
        'rules' => ['Regulamin', 'House rules'], 'privacy' => ['Prywatność', 'Privacy'], 'home' => ['Start', 'Home'],
    ];
    public const MENUS = ['main' => 'Menu główne', 'footer' => 'Stopka'];
    // The menus before the menu table exists.
    private const DEFAULT_MENUS = ['main' => ['events', 'about', 'gallery', 'faq', 'contact'], 'footer' => ['rules', 'privacy']];
    private $menuRows;
    // Records and links the site used before pages were linked to routes (not yet migrated).
    private const LEGACY_ROUTE_PAGES = ['home'=>[1,93], 'events'=>[6], 'news'=>[7], 'about'=>[27,94], 'gallery'=>[30,95], 'contact'=>[31,98], 'booking'=>[28,96], 'collaboration'=>[29,97], 'rules'=>[54,99], 'privacy'=>[55,100]];
    private const LEGACY_URLS = ['home'=>['/','/en'],'events'=>['/wydarzenia','/events'],'about'=>['/o-klubie','/about-us'],'gallery'=>['/galeria/30','/gallery'],'faq'=>['/faq','/faq?lang=en'],'contact'=>['/kontakt/31','/contact'],'booking'=>['/rezerwacje/28','/reservations'],'collaboration'=>['/vip-room/29','/viproom'],'rules'=>['/regulamin','/regulations'],'privacy'=>['/polityka-prywatnosci','/privacy-policy'],'news'=>['/blog/7','/blog/7?lang=en']];

    public static function routeAliases()
    {
        return [
            'home' => ['', 'start', 'en', 'de', 'it', 'sv', 'es', 'fr', 'nor'],
            'events' => ['wydarzenia', 'imprezy', 'events'],
            'about' => ['o-klubie', 'o-nas', 'about-us', 'uber-uns', 'chi-siamo', 'om-oss-sv', 'acerca-de-nosotros', 'a-propos-de-nous', 'om-oss'],
            'gallery' => ['galeria', 'gallery', 'galerie', 'galleria', 'galleri-sv', 'galeria-es', 'galerie-fr', 'galleri'],
            'contact' => ['kontakt', 'contact', 'kontakt-de', 'contatto', 'kontakt-sv', 'contacto', 'contact-fr', 'kontakt-nor'],
            'faq' => ['faq'],
            'booking' => ['rezerwacje', 'reservations', 'reservierungen', 'prenotazioni', 'bokningar', 'reservaciones', 'reservations-fr', 'reservasjoner'],
            'collaboration' => ['vip-room', 'viproom', 'vip-raum', 'sala-vip', 'vip-rum', 'sala-vip-es', 'salle-vip', 'viproom-fr', 'viprom'],
            'rules' => ['regulamin', 'regulations', 'vorschriften', 'regolamento', 'regler', 'reglamento', 'regulaciones', 'reglements', 'reglement', 'regulamin-nor'],
            'privacy' => ['polityka-prywatnosci', 'privacy-policy', 'datenschutzbestimmungen', 'politica-sulla-riservatezza', 'integritetspolicy', 'politica-de-privacidad', 'politique-de-confidentialite', 'politikk-prywatnosci'],
            'news' => ['blog'],
        ];
    }

    public static function reservedPageSlugs()
    {
        $groups = array_values(self::routeAliases());
        $groups[] = ['admin', 'weo', 'class', 'lib', 'smarty', 'templates', 'templates_c', 'scripts', 'migrations', 'tests', 'docs', 'utils', 'uploads', 'cache', 'configs', 'index.php', 'env.php', 'mail.php', 'robots.txt', 'baza-danych.sql', 'agent.md', 'agents.md', 'blad404'];
        return array_values(array_unique(array_filter(array_merge(...$groups), 'strlen')));
    }

    // Language of an address when the request does not say it: older Polish addresses, then known aliases.
    public static function defaultLanguage($first)
    {
        $polish = ['', 'start', 'wydarzenia', 'imprezy', 'o-klubie', 'o-nas', 'galeria', 'kontakt', 'faq', 'rezerwacje', 'vip-room', 'regulamin', 'polityka-prywatnosci', 'blog'];
        return in_array($first, $polish, true) ? 'pl' : (in_array($first, self::reservedPageSlugs(), true) ? 'en' : 'pl');
    }

    public static function routePages()
    {
        try {
            $rows = CmsContent::query('SELECT * FROM pages WHERE route IS NOT NULL ORDER BY id');
        } catch (PDOException $e) {
            // Until scripts/migrate.php adds the route column, use the records the site has always used.
            $rows = [];
            foreach (self::LEGACY_ROUTE_PAGES as $route => $ids) {
                foreach (CmsContent::query('SELECT * FROM pages WHERE id IN (' . implode(',', $ids) . ') ORDER BY id') as $row) { $rows[] = ['route' => $route] + $row; }
            }
        }
        $pages = [];
        foreach ($rows as $row) {
            $lang = CmsContent::languageForCategory((int) $row['category']) ?? 'pl';
            $pages[$row['route']][$lang] ??= $row;
        }
        return $pages;
    }

    // Address of a route page in a language, or null when the page has no record yet.
    public static function routePath(array $pages, $route, $lang)
    {
        $row = $pages[$route][$lang] ?? null;
        if (!$row || !is_string($row['url'] ?? null) || $row['url'] === '') { return null; }
        $path = PogbudUrls::pagePath($row);
        $other = $pages[$route][$lang === 'en' ? 'pl' : 'en'] ?? null;
        // Both languages may share one address; the language then travels in the query.
        if ($other && $other['url'] === $row['url'] && self::defaultLanguage($row['url']) !== $lang) { $path .= '?lang=' . $lang; }
        return $path;
    }

    private function routeIds($route)
    {
        return array_values(array_map(fn($row) => (int) $row['id'], $this->routePages[$route] ?? []));
    }

    private function requestSegments()
    {
        $uri = $_SERVER['REQUEST_URI'] ?? null;
        if (is_string($uri)) {
            $path = parse_url($uri, PHP_URL_PATH);
            if (!is_string($path)) { return null; }
            if ($path !== '/index.php') {
                $path = trim($path, '/');
                $segments = $path === '' ? [] : array_map('rawurldecode', explode('/', $path));
                foreach ($segments as $part) {
                    if ($part === '' || !preg_match('/^[a-zA-Z0-9_.\-,]+$/D', $part) || $part === '.' || $part === '..') { return null; }
                }
                return $segments;
            }
        }
        // Compatibility for direct front-controller links and CLI integration tests.
        $segments = [];
        foreach (['par1', 'par2', 'par3'] as $key) {
            if (!isset($_GET[$key])) { continue; }
            $part = $_GET[$key];
            if (!is_string($part) || !preg_match('/^[a-zA-Z0-9_.\-,]+$/D', $part) || $part === '.' || $part === '..') { return null; }
            $segments[] = $part;
        }
        if ((isset($_GET['par2']) && !isset($_GET['par1'])) || (isset($_GET['par3']) && !isset($_GET['par2']))) { return null; }
        return $segments;
    }

    private function assignPage($page, $explicitLanguage = null)
    {
        $this->page = $page;
        $this->seoPage = $page;
        if ($explicitLanguage === null && $page['type'] === 'subpage') {
            $this->lang = CmsContent::languageForCategory($page['category']) ?? $this->lang;
        }
    }

    public function __construct()
    {
        $this->settings = CmsContent::settings();
        $this->faq = CmsContent::query('SELECT * FROM faq_entries WHERE is_published=1 ORDER BY sort_order,id');
        $this->routePages = self::routePages();
        $segments = $this->requestSegments();
        $first = $segments[0] ?? '';
        $second = $segments[1] ?? '';
        $third = $segments[2] ?? '';
        $explicitLanguage = is_string($_GET['lang'] ?? null) && in_array($_GET['lang'], ['pl', 'en'], true) ? $_GET['lang'] : null;
        $this->lang = $explicitLanguage ?? self::defaultLanguage($first);
        $this->route = '404';
        if ($segments !== null && count($segments) <= 3) {
            // Addresses chosen in the panel come first, then every older address of a route.
            foreach ($this->routePages as $route => $pair) {
                if ($first === '' || in_array($route, ['home', 'news'], true)) { continue; }
                $matches = array_keys(array_filter($pair, fn($row) => $row['url'] === $first));
                if ($matches) {
                    $this->route = $route;
                    if ($explicitLanguage === null && count($matches) === 1) { $this->lang = $matches[0]; }
                    break;
                }
            }
            if ($this->route === '404') {
                foreach (self::routeAliases() as $route => $names) {
                    if (in_array($first, $names, true)) { $this->route = $route; break; }
                }
            }
        }
        if ($this->route === 'events' && $second !== '' && $second !== '6') {
            $this->event = count($segments) === 2 ? (CmsContent::query('SELECT * FROM events WHERE slug=? AND is_published=1 LIMIT 1', [$second])[0] ?? null) : null;
            $this->route = $this->event ? 'event' : '404';
        } elseif ($this->route === 'news' && ($third !== '' || ($second !== '' && $second !== '7'))) {
            $rows = [];
            if ($third !== '' && preg_match('/^[0-9]+$/D', $second)) {
                $rows = CmsContent::query("SELECT * FROM pages WHERE url=? AND category=? AND type='news' AND is_published=1 LIMIT 1", [$third, (int) $second]);
            } elseif ($third === '' && preg_match('/^[0-9]+$/D', $second)) {
                $rows = CmsContent::query("SELECT * FROM pages WHERE category=? AND type='news' AND is_published=1 ORDER BY created_at DESC,id DESC LIMIT 1", [(int) $second]);
            } elseif ($third === '') {
                $rows = CmsContent::query("SELECT * FROM pages WHERE url=? AND type='news' AND is_published=1 LIMIT 1", [$second]);
            }
            $this->route = $rows ? 'page' : '404';
            if ($rows) { $this->assignPage($rows[0], $explicitLanguage); }
        } elseif ($this->route !== '404') {
            // Older links may end with the record number, e.g. /kontakt/31.
            $validSuffix = !$third && ($second === '' || (preg_match('/^[0-9]+$/D', $second) && in_array((int) $second, $this->routeIds($this->route), true)));
            if (!$validSuffix) { $this->route = '404'; }
        }
        if (!in_array($this->route, ['404', 'event', 'page'], true)) {
            $pair = $this->routePages[$this->route] ?? [];
            $exact = $pair[$this->lang] ?? null;
            $row = $exact ?? (reset($pair) ?: null);
            if ($row && (int) $row['is_published'] === 1) {
                $this->page = $row;
                $this->seoPage = $exact ? $row : [];
            } elseif ($row || $this->route !== 'faq') {
                $this->route = '404';
            }
        }
        // Unknown one-segment URLs are editable custom pages, never an event fallback.
        if ($this->route === '404' && $segments !== null && count($segments) <= 2 && !in_array($first, self::reservedPageSlugs(), true)) {
            $rows = CmsContent::query("SELECT * FROM pages WHERE url=? AND is_published=1 AND type IN ('subpage','news') LIMIT 1", [$first]);
            $routed = [];
            foreach (array_keys($this->routePages) as $route) { $routed = array_merge($routed, $this->routeIds($route)); }
            if ($rows && !in_array((int) $rows[0]['id'], $routed, true) && ($second === '' || (preg_match('/^[0-9]+$/D', $second) && (int) $second === (int) $rows[0]['id']))) {
                $this->assignPage($rows[0], $explicitLanguage);
                $this->route = 'page';
            }
        }
        if ($this->route === '404') { http_response_code(404); }
        $rawGenre = $_GET['genre'] ?? '';
        $this->genre = is_string($rawGenre) && in_array($rawGenre, CmsContent::GENRES, true) ? $rawGenre : '';
        if (in_array($this->route, ['home', 'events'], true)) {
            $this->events = CmsContent::events($this->genre, $this->route === 'home' ? 4 : null, $this->route === 'home');
        }
        if ($this->route === 'home') {
            $this->photos = CmsContent::photos(true);
            if (!$this->photos) { $this->photos = CmsContent::demoPhotos(); }
        }
        if ($this->route === 'gallery') {
            $data = GalleryPagination::load(40, $_GET['page'] ?? 1);
            $this->photos = $data['images'];
            $this->pagination = $data['pagination'];
            if (!$this->photos) { $this->photos = CmsContent::demoPhotos(); }
        }
    }

    public function e($value) { return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    public function t($pl, $en) { return $this->lang === 'en' ? $en : $pl; }
    public function setting($key) { return $this->settings[$key . '_' . $this->lang] ?? $this->settings[$key] ?? ''; }
    // The soundtrack chosen in the panel, by format; built-in files until the setting exists.
    // An emptied or missing file is left out; without any file the sound button is not shown.
    public function soundtrack()
    {
        $tracks = [];
        foreach (['opus' => 'audio/ogg; codecs="opus"', 'mp3' => 'audio/mpeg'] as $format => $type) {
            $url = CmsContent::audio($this->settings['soundtrack_' . $format] ?? '/utils/audio/podklad.' . $format);
            if ($url !== '' && strtolower(pathinfo($url, PATHINFO_EXTENSION)) === $format) { $tracks[$format] = [$url . (str_starts_with($url, '/utils/') ? '?v=' . self::FX_VERSION : ''), $type]; }
        }
        return $tracks;
    }
    // Menu items in their order, or null until scripts/migrate.php creates the menu table.
    public static function menuRows()
    {
        try { return CmsContent::query('SELECT * FROM menu_items ORDER BY menu,sort_order,id'); }
        catch (PDOException $e) { return null; }
    }
    // Links of a menu in the current language: label, address, current page, new tab.
    // Hidden items, hidden or deleted pages and items without a name in this language are left out.
    public function menu($menu)
    {
        $this->menuRows ??= self::menuRows() ?? false;
        $rows = $this->menuRows === false
            ? array_map(fn($route) => ['kind' => 'route', 'target' => $route, 'label_pl' => '', 'label_en' => '', 'is_visible' => 1, 'new_tab' => 0], self::DEFAULT_MENUS[$menu] ?? [])
            : array_values(array_filter($this->menuRows, fn($row) => $row['menu'] === $menu));
        $pageIds = array_map(fn($row) => (int) $row['target'], array_filter($rows, fn($row) => $row['kind'] === 'page'));
        $pages = [];
        if ($pageIds) {
            foreach (CmsContent::query("SELECT id,title,url,category,parent_id,public_path,route FROM pages WHERE type='subpage' AND is_published=1 AND id IN (" . implode(',', array_unique($pageIds)) . ')') as $page) { $pages[(int) $page['id']] = $page; }
        }
        $links = [];
        foreach ($rows as $row) {
            if (!(int) $row['is_visible']) { continue; }
            $label = trim((string) ($row['label_' . $this->lang] ?? ''));
            $current = false;
            if ($row['kind'] === 'route') {
                $route = (string) $row['target'];
                if (!isset(self::MENU_ROUTES[$route])) { continue; }
                if ($route !== 'home') {
                    $pair = $this->routePages[$route] ?? [];
                    $record = $pair[$this->lang] ?? (reset($pair) ?: null);
                    if ($record ? (int) $record['is_published'] !== 1 : $route !== 'faq') { continue; }
                }
                $label = $label !== '' ? $label : $this->t(...self::MENU_ROUTES[$route]);
                $href = $this->url($route);
                $current = $this->route === $route || ($route === 'events' && $this->route === 'event');
            } elseif ($row['kind'] === 'page') {
                $page = $pages[(int) $row['target']] ?? null;
                if (!$page) { continue; }
                $pageLang = CmsContent::languageForCategory((int) $page['category']) ?? 'pl';
                if ($label === '' && $pageLang === $this->lang) { $label = (string) $page['title']; }
                $href = PogbudUrls::pagePath($page) . ($pageLang === 'en' ? '?lang=en' : '');
                $current = (int) ($this->page['id'] ?? 0) === (int) $page['id'];
            } else {
                $href = CmsContent::safeUrl((string) $row['target']);
            }
            if ($label === '' || $href === '') { continue; }
            $links[] = ['label' => $label, 'href' => $href, 'current' => $current, 'newTab' => (bool) (int) $row['new_tab'], 'page_id' => $row['kind'] === 'page' ? (int) $page['id'] : 0, 'parent_page_id' => $row['kind'] === 'page' ? (int) ($page['parent_id'] ?? 0) : 0];
        }
        return $links;
    }
    public function url($route, $lang = null)
    {
        $lang = ($lang ?? $this->lang) === 'en' ? 'en' : 'pl';
        if ($route === 'event' && $this->event) { return $this->eventUrl($this->event, $lang); }
        if ($route === 'page' && $this->page) { return PogbudUrls::pagePath($this->page) . '?lang=' . $lang; }
        if (!in_array($route, ['home', 'news'], true) && ($path = self::routePath($this->routePages, $route, $lang)) !== null) { return $path; }
        return self::LEGACY_URLS[$route][$lang === 'en' ? 1 : 0] ?? ($lang === 'en' ? '/en' : '/');
    }
    // Adds query parameters to a site address that may already carry the language.
    public function withQuery($url, array $parameters)
    {
        return $url . (str_contains($url, '?') ? '&' : '?') . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    }
    public function paginationUrl($page)
    {
        return $this->withQuery($this->url('gallery'), ['page' => max(1, (int) $page)]);
    }
    // Event pages live under the address of the events list.
    public function eventUrl($event, $lang = null)
    {
        $lang = ($lang ?? $this->lang) === 'en' ? 'en' : 'pl';
        $base = self::routePath($this->routePages, 'events', $lang) ?? ($lang === 'en' ? '/events' : '/imprezy');
        $parts = explode('?', $base, 2);
        return $parts[0] . '/' . rawurlencode($event['slug']) . (isset($parts[1]) ? '?' . $parts[1] : '');
    }
    public function photoUrl($photo, $thumb = false)
    {
        return CmsContent::photoImage($photo['name'] ?? null, $thumb);
    }

    public function dateParts($date)
    {
        $day = new DateTimeImmutable($date, new DateTimeZone('Europe/Warsaw'));
        $days = $this->lang === 'en' ? ['MON.','TUE.','WED.','THU.','FRI.','SAT.','SUN.'] : ['PON.','WT.','ŚR.','CZW.','PT.','SOB.','ND.'];
        $months = $this->lang === 'en' ? ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'] : ['STY','LUT','MAR','KWI','MAJ','CZE','LIP','SIE','WRZ','PAŹ','LIS','GRU'];
        return [$days[(int) $day->format('N')-1], $day->format('j'), $months[(int) $day->format('n')-1]];
    }
    // When an event starts, for the highlighted start block: date parts, time, ISO time and a relative label.
    public function eventStart($event, ?DateTimeImmutable $now = null)
    {
        $zone = new DateTimeZone('Europe/Warsaw');
        $start = new DateTimeImmutable($event['starts_at'], $zone);
        $now = $now ?? new DateTimeImmutable('now', $zone);
        $days = (int) $now->setTime(0, 0)->diff($start->setTime(0, 0))->format('%r%a');
        $time = $start->format('H:i');
        if ($now < $start) {
            $state = $days === 0 ? 'today' : 'upcoming';
            $label = match (true) {
                $days === 0 => $this->t('Dziś o ' . $time, 'Tonight at ' . $time),
                $days === 1 => $this->t('Jutro o ' . $time, 'Tomorrow at ' . $time),
                default => $this->t('Za ' . $days . ' dni', 'In ' . $days . ' days'),
            };
        } elseif ($now < $start->modify('+8 hours')) {
            [$state, $label] = ['live', $this->t('Trwa teraz', 'Happening now')];
        } else {
            [$state, $label] = ['past', $this->t('To wydarzenie już się odbyło', 'This event has ended')];
        }
        [$weekday, $day, $month] = $this->dateParts($event['starts_at']);
        return ['weekday' => $weekday, 'day' => $day, 'month' => $month, 'year' => $start->format('Y'), 'time' => $time, 'iso' => $start->format(DATE_ATOM), 'state' => $state, 'label' => $label];
    }
    public function dateBadge($date)
    {
        [$day, $number, $month] = $this->dateParts($date);
        echo '<div class="date-badge"><span>' . $day . '</span><strong>' . $number . '</strong><span>' . $month . '</span></div>';
    }
    // Text the site shows in search results when a page has no title or description of its own.
    public static function defaultTitle($route, $lang, $pageTitle = '')
    {
        $en = $lang === 'en';
        return match ($route) {
            'home' => $en ? 'Pogotowie Budowlane' : 'Pogotowie Budowlane',
            'events' => ($en ? 'Events' : 'Wydarzenia') . ' | Pogotowie Budowlane',
            'faq' => 'FAQ | Pogotowie Budowlane',
            default => ((string) $pageTitle !== '' ? $pageTitle : 'Pogotowie Budowlane') . ' | Pogotowie Budowlane',
        };
    }
    public static function defaultDescription($route, $lang, array $settings)
    {
        $en = $lang === 'en';
        return match ($route) {
            'events' => $en ? 'Events at Pogotowie Budowlane. Discover lineups, sounds and upcoming nights.' : 'Wydarzenia w Pogotowie Budowlane. Sprawdź lineup, brzmienia i nadchodzące noce.',
            'faq' => $en ? 'Answers to questions about our services.' : 'Odpowiedzi na pytania dotyczące usług.',
            default => $settings['hero_subtitle_' . ($en ? 'en' : 'pl')] ?? $settings['hero_subtitle'] ?? '',
        };
    }
    public function title()
    {
        if ($this->event) { return trim($this->event['seo_title_' . $this->lang] ?? '') ?: $this->event['title'] . ' | Pogotowie Budowlane'; }
        if ($this->route === '404') { return '404 | Pogotowie Budowlane'; }
        if ($this->route === 'news') { return $this->t('Z życia klubu','From the club') . ' | Pogotowie Budowlane'; }
        $seo = trim($this->seoPage['title_seo'] ?? '');
        return $seo !== '' ? $seo : self::defaultTitle($this->route, $this->lang, ($this->seoPage['title'] ?? '') ?: ($this->page['title'] ?? ''));
    }
    public function description()
    {
        if ($this->event) { return trim($this->event['seo_description_' . $this->lang] ?? '') ?: $this->event['description_' . $this->lang]; }
        if ($this->route === '404') { return $this->t('Ta strona nie istnieje.','This page does not exist.'); }
        if ($this->route === 'news' && $this->lang === 'en') { return 'News and information.'; }
        $seo = trim($this->seoPage['description'] ?? '');
        return $seo !== '' ? $seo : self::defaultDescription($this->route, $this->lang, $this->settings);
    }
    public function keywords()
    {
        if ($this->event) { return trim($this->event['seo_keywords_' . $this->lang] ?? ''); }
        return $this->route === '404' ? '' : trim($this->seoPage['keywords'] ?? '');
    }
    // One preferred address for each view; older aliases of the same page point here.
    public function canonical()
    {
        if ($this->route === '404') { return ''; }
        if ($this->route === 'event') { $path = $this->eventUrl($this->event); }
        elseif ($this->route === 'page') {
            $path = '/' . rawurlencode($this->page['url']);
            if ($this->lang !== (CmsContent::languageForCategory((int) $this->page['category']) ?? $this->lang)) { $path .= '?lang=' . $this->lang; }
        } elseif ($this->route === 'gallery' && $this->pagination && $this->pagination['current'] > 1) { $path = $this->paginationUrl($this->pagination['current']); }
        else { $path = $this->url($this->route); }
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if (!is_string($host) || !preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/iD', $host)) { return $path; }
        $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        return ($https ? 'https' : 'http') . '://' . strtolower($host) . $path;
    }
    // Local copies of the effect libraries and the effect modules, in load order.
    public function fxScripts()
    {
        $home = $this->route === 'home';
        $vendor = ['gsap/gsap.min.js', 'gsap/ScrollTrigger.min.js', 'gsap/SplitText.min.js', 'gsap/ScrambleTextPlugin.min.js', 'lenis/lenis.min.js', 'ogl/ogl.min.js'];
        // Every route has a laser stage: the hero on the homepage, the page heading elsewhere.
        $effects = array_merge(['fx-core'], $home ? ['fx-intro'] : [], ['fx-laser'], $home ? ['fx-tapes', 'fx-sound'] : [], ['fx-type', 'fx-cursor', 'fx-scenes']);
        if (in_array($this->route, ['home', 'events'], true)) { $effects[] = 'fx-cards'; }
        $scripts = array_map(fn($file) => '/utils/vendor/' . $file, $vendor);
        foreach ($effects as $name) { $scripts[] = '/utils/js/fx/' . $name . '.js'; }
        $scripts[] = '/utils/js/cms.js';
        return array_map(fn($file) => $file . '?v=' . self::FX_VERSION, $scripts);
    }
    public function render()
    {
        header('Content-Type: text/html; charset=utf-8');
        require dirname(__DIR__) . '/templates/pogbud/header.php';
        $template = $this->route === 'home' ? 'home' : 'page';
        require dirname(__DIR__) . '/templates/pogbud/' . $template . '.php';
        require dirname(__DIR__) . '/templates/pogbud/footer.php';
        $this->recordView($_SERVER, $_COOKIE);
    }

    // Visits from robots, link previews, prefetching and the club's own panel browsers are not counted.
    public static function countableRequest(array $server, array $cookies = [])
    {
        if (($server['REQUEST_METHOD'] ?? 'GET') !== 'GET' || !empty($cookies['cms_staff'])) { return false; }
        $agent = (string) ($server['HTTP_USER_AGENT'] ?? '');
        if ($agent === '' || preg_match('~bot|crawl|spider|slurp|mediapartners|facebookexternalhit|embedly|preview|headless|lighthouse|pagespeed|python|curl|wget|httpclient|java/|go-http|okhttp|axios|node-fetch|monitor|uptime|scanner|validator|feed~i', $agent)) { return false; }
        $purpose = strtolower(implode(' ', array_map(fn($key) => (string) ($server[$key] ?? ''), ['HTTP_SEC_PURPOSE', 'HTTP_PURPOSE', 'HTTP_X_PURPOSE', 'HTTP_X_MOZ'])));
        return !str_contains($purpose, 'prefetch') && !str_contains($purpose, 'preview');
    }
    // Counts one page view per request: the day, the page or event and its language. No cookies are
    // set and no IP address or other visitor data is stored.
    public function recordView(array $server, array $cookies = [])
    {
        if ($this->route === '404' || http_response_code() !== 200 || !self::countableRequest($server, $cookies)) { return false; }
        [$kind, $id] = $this->event ? ['event', (int) $this->event['id']] : ['page', (int) ($this->page['id'] ?? 0)];
        if ($id < 1) { [$kind, $id] = ['other', 0]; }
        try {
            $day = (new DateTimeImmutable('now', new DateTimeZone('Europe/Warsaw')))->format('Y-m-d');
            CmsContent::db()->prepare('INSERT INTO page_views (day,kind,item_id,lang,views) VALUES (?,?,?,?,1) ON DUPLICATE KEY UPDATE views=views+1')->execute([$day, $kind, $id, $this->lang === 'en' ? 'en' : 'pl']);
            return true;
        } catch (Throwable $e) {
            // Statistics never break a page; the table appears with scripts/migrate.php.
            return false;
        }
    }
}
