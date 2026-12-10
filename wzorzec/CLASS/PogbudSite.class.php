<?php
require_once __DIR__.'/PogbudSchema.class.php';
require_once __DIR__.'/PogbudMailto.class.php';
/** Public presentation of the existing CMS data, using the PogBud design. */
class PogbudSite extends CmsSite
{
    public array $services = [];
    public array $sections = [];
    public ?string $redirectTo = null;
    private ?array $articleLocations = null;
    public ?CmsContact $contactForm = null;

    public function __construct()
    {
        $actualUri=$_SERVER['REQUEST_URI'] ?? '/';
        $requestedPath=parse_url($actualUri,PHP_URL_PATH) ?: '/';
        $resolved=PogbudUrls::resolve($requestedPath);
        if($resolved){$_SERVER['REQUEST_URI']='/'.$resolved['url'];http_response_code(200);}
        try{parent::__construct();}finally{$_SERVER['REQUEST_URI']=$actualUri;}
        if ($this->page) { $this->lang = CmsContent::languageForCategory((int)$this->page['category']) ?? 'pl'; }
        if (str_starts_with($this->page['url'] ?? '', 'sekcja-')) { $this->route = '404'; http_response_code(404); }
        $this->services = CmsContent::query("SELECT * FROM pages WHERE parent_id=(SELECT id FROM pages WHERE url='oferta' LIMIT 1) AND is_published=1 ORDER BY queue,id");
        foreach (CmsContent::query("SELECT * FROM pages WHERE url LIKE 'sekcja-%' AND is_published=1") as $row) {
            $this->sections[substr($row['url'], 7)] = $row;
        }
        // The home page shows the first photos in the order set in the panel, so the owner decides which lead.
        if ($this->route === 'home') { $this->photos = CmsContent::photos(false, 6); }
        // Starter photos from the unrelated CMS are never shown as this company's work.
        $this->photos = array_values(array_filter($this->photos, fn($photo) => (str_starts_with((string) $photo['name'], 'media/') || str_starts_with((string) $photo['name'], 'pretzel/') || str_starts_with((string) $photo['name'], '/utils/images/source/') || str_starts_with((string) $photo['name'], '/utils/images/generated/projects/'))));
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if ($uri === '/sitemap.xml') { $this->route = 'sitemap'; http_response_code(200); return; }
        if ($this->route !== '404') {
            $preferred = $this->path();
            if ($uri !== $preferred && (!$resolved || rtrim($uri,'/')===rtrim($preferred,'/'))) {
                $query = $_GET;
                unset($query['par1'], $query['par2'], $query['par3']);
                if (($query['lang'] ?? '') === 'pl') { unset($query['lang']); }
                $this->redirectTo = $preferred . ($query ? '?' . http_build_query($query) : '');
            }
        }
    }

    public function path(): string
    {
        if ($this->route === 'sitemap') { return '/sitemap.xml'; }
        if ($this->route === 'home') { return $this->lang === 'en' ? '/en' : '/'; }
        if ($this->event) { return $this->eventUrl($this->event); }
        return PogbudUrls::pagePath($this->page);
    }

    public function canonical()
    {
        if ($this->route === '404') { return ''; }
        $base = rtrim((string) getenv('POGBUD_SITE_URL'), '/');
        if (!preg_match('~^https?://[a-z0-9.-]+(?::[0-9]+)?$~iD', $base)) {
            $host = $_SERVER['HTTP_HOST'] ?? '';
            if (!preg_match('/^[a-z0-9.-]+(?::[0-9]{1,5})?$/iD', $host)) { return $this->path(); }
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
            $base = ($https ? 'https://' : 'http://') . $host;
        }
        return $base . $this->path();
    }

    // Scheme and host of the public site, for absolute URLs in structured data.
    public function siteBase(): string
    {
        $canonical = $this->canonical();
        return (string) preg_replace('~^(https?://[^/]+).*$~', '$1', $canonical);
    }

    // The company as one schema.org node: details are only those set in the CMS.
    public function business(): array
    {
        $base = $this->siteBase();
        // Google expects an address for a local business; until one is set in the CMS the company is an Organization.
        $address = trim($this->setting('address'));
        $node = ['@type' => $address !== '' ? 'HomeAndConstructionBusiness' : 'Organization', '@id' => $base . '/#firma', 'name' => $this->settings['brand_name'] ?? 'Pogotowie Budowlane', 'url' => $base . '/', 'logo' => $base . '/utils/images/apple-touch-icon.png', 'image' => $base . CmsContent::image($this->setting('hero_background'), '/utils/images/fachowiec.webp')];
        if ($description = trim($this->setting('hero_subtitle'))) { $node['description'] = $description; }
        if ($this->telephone()) { $node['telephone'] = $this->telephone(); }
        if ($address !== '') { $node['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $address, 'addressCountry' => 'PL']; }
        $node['areaServed'] = array_map(fn($place) => ['@type' => 'City', 'name' => $place], array_values(array_unique(array_merge(['Warszawa'], $this->localities()))));
        return $node;
    }

    // Structured data of the current view. Everything described here is visible on the page.
    public function schemas(): array
    {
        $canonical = $this->canonical();
        if ($canonical === '' || $this->route === '404' || !str_starts_with($canonical, 'http')) { return []; }
        $base = $this->siteBase();
        $publisher = ['@id' => $base . '/#firma'];
        $schemas = [];
        if ($this->route === 'home') {
            $schemas[] = ['@context' => 'https://schema.org'] + $this->business();
            $schemas[] = ['@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => $base . '/#strona', 'url' => $base . '/', 'name' => $this->settings['brand_name'] ?? 'Pogotowie Budowlane', 'inLanguage' => 'pl', 'publisher' => $publisher];
            return $schemas;
        }
        $image = CmsContent::image($this->page['img'] ?? '', '');
        $publisherNode = ['@type' => 'Organization', '@id' => $base . '/#firma', 'name' => $this->settings['brand_name'] ?? 'Pogotowie Budowlane', 'url' => $base . '/', 'logo' => ['@type' => 'ImageObject', 'url' => $base . '/utils/images/apple-touch-icon.png']];
        $schemas = PogbudSchema::generate($this->page, $canonical, ['image' => $image ? $base . $image : '', 'published' => $this->page['created_at'] ?? '', 'publisher' => $publisherNode]);
        if ($this->route === 'faq' && $this->faq) {
            $faq = PogbudSchema::faq(array_map(fn($row) => [$row['question_pl'], $row['answer_pl']], $this->faq), $canonical);
            if ($faq) { $schemas[] = $faq; }
        }
        // A service page of the offer: what is done, by whom and where.
        if (!empty($this->page['parent_id']) && in_array((int) $this->page['id'], array_map(fn($row) => (int) $row['id'], $this->services), true)) {
            $service = ['@context' => 'https://schema.org', '@type' => 'Service', '@id' => $canonical . '#usluga', 'name' => $this->page['title'], 'serviceType' => $this->page['title'], 'url' => $canonical, 'provider' => $publisherNode, 'areaServed' => ['@type' => 'City', 'name' => 'Warszawa']];
            if ($summary = $this->serviceSummary($this->page)) { $service['description'] = $summary; }
            if ($image) { $service['image'] = $base . $image; }
            $schemas[] = $service;
            // Questions answered in the visible service text.
            if ($faq = PogbudSchema::faq(PogbudSchema::contentQuestions((string) ($this->page['content'] ?? '')), $canonical)) { $schemas[] = $faq; }
        }
        return $schemas;
    }

    public function title()
    {
        if ($this->route === '404') { return 'Nie znaleziono strony | Pogotowie Budowlane'; }
        if ($this->event) { return $this->event['title'] . ' | Pogotowie Budowlane'; }
        return trim($this->page['title_seo'] ?? '') ?: (($this->page['title'] ?? 'Pogotowie Budowlane') . ' | Pogotowie Budowlane');
    }

    public function description()
    {
        return trim($this->page['description'] ?? '') ?: $this->setting('hero_subtitle');
    }

    public function menuTree(string $name): array
    {
        $links = $this->menu($name);
        $roots = [];
        foreach ($links as $i => $link) {
            $parent = (int) ($link['parent_page_id'] ?? 0);
            if ($parent) { continue; }
            $link['children'] = $this->menuChildren($links, (int) ($link['page_id'] ?? 0), []);
            $roots[] = $link;
        }
        return $roots;
    }

    private function menuChildren(array $links, int $parent, array $seen): array
    {
        if (!$parent || isset($seen[$parent])) { return []; }
        $seen[$parent] = true; $children = [];
        foreach ($links as $link) {
            if ((int) ($link['parent_page_id'] ?? 0) !== $parent) { continue; }
            $link['children'] = $this->menuChildren($links, (int) $link['page_id'], $seen);
            $children[] = $link;
        }
        return $children;
    }

    public function navigation(array $items, string $prefix): void
    {
        echo '<ul class="nav-list">';
        foreach ($items as $i => $item) {
            $id = $prefix . '-' . $i;
            echo '<li><div class="nav-item"><a href="' . $this->e($item['href']) . '"' . ($item['current'] ? ' aria-current="page"' : '') . ($item['newTab'] ? ' target="_blank" rel="noopener"' : '') . '>' . $this->e($item['label']) . '</a>';
            if ($item['children']) { echo '<button type="button" class="submenu-toggle" aria-expanded="false" aria-controls="' . $id . '" aria-label="Rozwiń: ' . $this->e($item['label']) . '"><span aria-hidden="true">⌄</span></button>'; }
            echo '</div>';
            if ($item['children']) { echo '<div class="submenu" id="' . $id . '">'; $this->navigation($item['children'], $id); echo '</div>'; }
            echo '</li>';
        }
        echo '</ul>';
    }

    public function breadcrumbs(): array
    {
        $items = []; $row = $this->page; $seen = [];
        while ($row && !isset($seen[(int) $row['id']])) {
            $seen[(int) $row['id']] = true;
            array_unshift($items, ['title'=>$row['title'], 'href'=>PogbudUrls::pagePath($row)]);
            $row = empty($row['parent_id']) ? null : (CmsContent::query('SELECT * FROM pages WHERE id=? AND is_published=1', [(int) $row['parent_id']])[0] ?? null);
        }
        return $items;
    }

    public function telephone(): string
    {
        $phone = trim($this->settings['phone'] ?? '');
        return preg_match('/^\+?[0-9 ()-]{7,24}$/D', $phone) ? preg_replace('/[^+0-9]/', '', $phone) : '';
    }

    // Adds anchors to the section headings of page content and lists them for the "Na tej stronie" box.
    // Question headings inside FAQ blocks are left out of the list.
    public function headingAnchors(string $html): array
    {
        $toc = []; $used = [];
        $html = (string) preg_replace_callback('~<h2>(.*?)</h2>~su', function ($match) use (&$toc, &$used, $html) {
            $before = substr($html, max(0, $match[0][1] - 40), min(40, $match[0][1]));
            $title = trim(html_entity_decode(strip_tags($match[1][0]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($title === '' || preg_match('~pdf-faq-item">\s*$~', $before)) { return $match[0][0]; }
            $slug = strtolower(trim((string) preg_replace('~[^a-z0-9]+~i', '-', strtr($title, ['ą'=>'a','ć'=>'c','ę'=>'e','ł'=>'l','ń'=>'n','ó'=>'o','ś'=>'s','ź'=>'z','ż'=>'z','Ą'=>'a','Ć'=>'c','Ę'=>'e','Ł'=>'l','Ń'=>'n','Ó'=>'o','Ś'=>'s','Ź'=>'z','Ż'=>'z'])), '-')) ?: 'sekcja';
            $id = $slug; $n = 2;
            while (isset($used[$id])) { $id = $slug . '-' . $n++; }
            $used[$id] = true; $toc[] = [$id, $title];
            return '<h2 id="' . $this->e($id) . '">' . $match[1][0] . '</h2>';
        }, $html, -1, $count, PREG_OFFSET_CAPTURE);
        return [$html, $toc];
    }

    // Questions written in content as .pdf-faq-item blocks become collapsible <details>, so long answers
    // do not dominate the page. The question heading stays inside <summary>; stored content is unchanged.
    public function faqAccordion(string $html): string
    {
        if (!str_contains($html, 'pdf-faq-item')) { return $html; }
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="faq-root">' . $html . '</div>', LIBXML_NONET | LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors(); libxml_use_internal_errors($previous);
        $xpath = new DOMXPath($dom);
        $root = $dom->getElementById('faq-root');
        if (!$root) { return $html; }
        foreach (iterator_to_array($xpath->query('.//div[contains(concat(" ",normalize-space(@class)," ")," pdf-faq-item ")]', $root)) as $item) {
            $heading = $xpath->query('./h2|./h3', $item)->item(0);
            if (!$heading) { continue; }
            $details = $dom->createElement('details');
            $details->setAttribute('class', 'pdf-faq-item');
            $summary = $dom->createElement('summary');
            $answer = $dom->createElement('div');
            $answer->setAttribute('class', 'pdf-faq-answer');
            $summary->appendChild($heading->parentNode->removeChild($heading));
            while ($item->firstChild) { $answer->appendChild($item->firstChild); }
            $details->appendChild($summary);
            $details->appendChild($answer);
            $item->parentNode->replaceChild($details, $item);
        }
        foreach ($xpath->query('.//div[contains(concat(" ",normalize-space(@class)," ")," pdf-faq ")]', $root) as $list) {
            $list->setAttribute('class', trim($list->getAttribute('class') . ' faq-accordion'));
        }
        $result = '';
        foreach ($root->childNodes as $node) { $result .= $dom->saveHTML($node); }
        return $result;
    }

    // Visible caption of a page photo: the description from the CMS, without a trailing origin note.
    public function photoCaption(string $image, string $title): string
    {
        if (str_starts_with($image, '/utils/images/source/')) { return 'Zdjęcie z dotychczasowej galerii prac'; }
        $caption = trim((string) preg_replace('/\s*[-–—]\s*ilustracja (?:AI|poglądowa)\s*$/iu', '', $title));
        return $caption !== '' ? $caption : (str_starts_with($image, '/utils/images/generated/') ? '' : 'Zdjęcie poglądowe');
    }

    // Small version of a generated illustration for cards and grids; other images are used as they are.
    public function thumbnail(string $image): string
    {
        if (!preg_match('~^/utils/images/generated/projects/([a-z0-9-]+\.webp)$~D', $image, $match)) { return $image; }
        return CmsContent::image('/utils/images/generated/projects/thumb/' . $match[1], $image);
    }

    // Text of a service card: the short description from the panel, else the SEO description.
    public function serviceSummary(array $service): string
    {
        return trim((string) ($service['content_short'] ?? '')) ?: trim((string) ($service['description'] ?? ''));
    }

    // Both contact variants deliver server-side; this switch keeps the plain contact form available.
    public function contactMode(): string
    {
        return getenv('POGBUD_CONTACT_FORM') === 'mail' ? 'mail' : 'intake';
    }

    // Pages that show the request builder and load its assets.
    public function usesIntake(): bool
    {
        return $this->route === 'home' || (($this->page['url'] ?? '') === 'kontakt' && $this->contactMode() === 'intake');
    }

    public function expandedSubpage(): bool
    {
        return in_array($this->page['url'] ?? '', ['o-nas', 'remonty-biur', 'zasieg-dzialania', 'kontakt', 'oferta'], true);
    }

    // Icons from the Lucide set (ISC), inlined so they follow the text colour.
    public function icon(string $name): string
    {
        static $cache = [];
        if (!preg_match('/^[a-z0-9-]+$/D', $name)) { return ''; }
        if (!isset($cache[$name])) {
            $file = dirname(__DIR__) . '/utils/images/icons/' . $name . '.svg';
            $svg = is_file($file) ? (string) file_get_contents($file) : '';
            $cache[$name] = preg_replace('/<svg\b[^>]*>/', '<svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">', trim($svg), 1) ?? '';
        }
        return $cache[$name];
    }

    // Icon of a service card, chosen from its address; unknown services get the generic tool.
    public function serviceIcon(array $service): string
    {
        $slug = (string) ($service['url'] ?? '');
        foreach (['hydraul|armatur|izolacj' => 'droplets', 'okien|drzwi' => 'door-open', 'budowa|dociepl|elewacj' => 'house', 'biur' => 'building-2', 'malowani|remont|wykoncz|plytek|poddasz' => 'paint-roller', 'napraw' => 'wrench'] as $pattern => $icon) {
            if (preg_match('~' . $pattern . '~', $slug)) { return $this->icon($icon); }
        }
        return $this->icon('hammer');
    }

    // Polish noun form for a number: 1 usługa, 2 usługi, 5 usług.
    public function noun(int $number, string $one, string $few, string $many): string
    {
        $tens = $number % 100;
        return $number === 1 ? $one : (($number % 10 >= 2 && $number % 10 <= 4 && ($tens < 12 || $tens > 14)) ? $few : $many);
    }

    // Localities of the published local articles, one entry per article.
    private function articleLocations(): array
    {
        if ($this->articleLocations === null) {
            try {
                $this->articleLocations = array_column(CmsContent::query('SELECT article_location FROM pages WHERE article_location IS NOT NULL AND is_published=1'), 'article_location');
            } catch (PDOException $error) {
                // Until scripts/restore-public-urls.php adds the column there are no local articles to count.
                $this->articleLocations = [];
            }
        }
        return $this->articleLocations;
    }

    // Numbers shown on the home page are counted from published CMS records, never typed by hand.
    public function homeFacts(): array
    {
        $photos = (int) (CmsContent::query('SELECT COUNT(*) AS photos FROM images WHERE id_gallery=40')[0]['photos'] ?? 0);
        $locations = $this->articleLocations();
        return ['services' => count($this->services), 'photos' => $photos, 'articles' => count($locations), 'places' => count(array_unique($locations))];
    }

    // Suggestions for the locality field of the request form.
    public function localities(): array
    {
        $names = array_values(array_unique($this->articleLocations()));
        $collator = class_exists('Collator') ? new Collator('pl_PL') : null;
        $collator ? $collator->sort($names) : sort($names, SORT_LOCALE_STRING);
        return $names;
    }

    public function section(string $name): void
    {
        $row = $this->sections[$name] ?? null;
        if (!$row) { return; }
        echo '<section id="' . $this->e($name) . '" class="section ' . ($name === 'cennik' ? 'price-section' : ($name === 'zasieg' ? 'area-section' : 'method')) . '"><div class="wrap prose" data-reveal><h2>' . $this->e($row['title']) . '</h2>' . PogbudUrls::rewriteContent($row['content']) . '</div></section>';
    }

    public function render()
    {
        if ($this->redirectTo) { header('Location: ' . $this->redirectTo, true, 301); return; }
        if ($this->usesIntake() || (($this->page['url'] ?? '') === 'kontakt' && $this->contactMode() === 'mail')) {
            require_once __DIR__ . '/CmsContact.class.php';
            if ($this->usesIntake()) {
                require_once __DIR__ . '/CmsIntake.class.php';
                $this->contactForm = new CmsIntake($this->services, $this->setting('contact_sender'));
            } else { $this->contactForm = new CmsContact('contact', $this->setting('contact_sender')); }
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['contact_captcha'])) {
                CmsCaptcha::image($this->usesIntake() ? 'intake_captcha' : 'contact_captcha'); return;
            }
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $this->contactForm->submit($_POST, $this->setting('email'), $this->path())) { return; }
        }
        if ($this->route === 'sitemap') {
            header('Content-Type: application/xml; charset=utf-8');
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
            $base = preg_replace('~/sitemap\.xml$~', '', $this->canonical());
            echo '<url><loc>' . $this->e($base . '/') . '</loc></url>';
            foreach (CmsContent::query("SELECT id,url,public_path,route,category FROM pages WHERE type='subpage' AND is_published=1 AND category=1 AND (route IS NULL OR route<>'home') AND is_hide=0 AND url NOT LIKE 'sekcja-%' ORDER BY id") as $row) { echo '<url><loc>' . $this->e($base . PogbudUrls::pagePath($row)) . '</loc></url>'; }
            echo '</urlset>'; return;
        }
        header('Content-Type: text/html; charset=utf-8');
        ob_start();
        try {
            require dirname(__DIR__) . '/templates/pogbud/header.php';
            require dirname(__DIR__) . '/templates/pogbud/' . ($this->route === 'home' ? 'home' : 'page') . '.php';
            require dirname(__DIR__) . '/templates/pogbud/footer.php';
            $html = ob_get_clean();
        } catch (Throwable $error) {
            ob_end_clean();
            throw $error;
        }
        echo PogbudMailto::obfuscate($html);
        $this->recordView($_SERVER, $_COOKIE);
    }
}
