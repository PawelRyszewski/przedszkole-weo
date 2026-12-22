<?php

class CmsSite
{
    public const MENUS = ['main' => 'Menu główne', 'footer' => 'Stopka'];
    public const MENU_ROUTES = ['home' => ['Strona główna', 'Home']];
    // Languages the public templates render. The panel asks for English menu names only when 'en' is listed.
    public const LANGUAGES = ['pl'];

    public static function menuRows()
    {
        return CmsContent::query('SELECT * FROM menu_items ORDER BY menu,sort_order,id');
    }

    public static function menu(string $menu): array
    {
        $items = CmsContent::query(
            "SELECT m.*, p.title, p.public_path, p.url, p.is_published, p.parent_id FROM menu_items m
             LEFT JOIN pages p ON m.kind='page' AND CAST(m.target AS UNSIGNED)=p.id
             WHERE m.menu=? AND m.is_visible=1 ORDER BY m.sort_order,m.id",
            [$menu]
        );
        $links = [];
        foreach ($items as $item) {
            $url = match ($item['kind']) {
                'page' => $item['is_published'] && self::visibleAncestors($item) ? self::pagePath($item) : '',
                'route' => $item['target'] === 'home' ? '/' : '',
                'link' => CmsContent::safeUrl($item['target']),
                default => '',
            };
            $label = $item['label_pl'] ?: ($item['title'] ?? ($url === '/' ? 'Strona główna' : ''));
            if ($url !== '' && $label !== '') {
                $links[] = ['url' => $url, 'label' => $label, 'external' => (bool) $item['new_tab']];
            }
        }
        return $links;
    }

    public static function pagePath(array $page): string
    {
        return CmsContent::safeUrl($page['public_path'] ?? null) ?: '/' . rawurlencode($page['url']);
    }

    // Imported titles often begin with the name of the parent list.
    public static function cardTitle(string $parent, string $title): string
    {
        return preg_replace('/^' . preg_quote($parent, '/') . '\s*[-:\x{2013}]\s+/u', '', $title) ?: $title;
    }

    public static function find(string $path): ?array
    {
        $page = CmsContent::query(
            "SELECT * FROM pages WHERE category=1 AND type='subpage' AND is_published=1 AND
             (public_path IN (?,?) OR (public_path IS NULL AND url=?)) LIMIT 1",
            [$path, rtrim($path, '/') . '/', ltrim($path, '/')]
        )[0] ?? null;
        return $page && self::visibleAncestors($page) ? $page : null;
    }

    private static function visibleAncestors(array $page): bool
    {
        $seen = [];
        while ($parentId = (int) ($page['parent_id'] ?? 0)) {
            if (isset($seen[$parentId])) {
                return false;
            }
            $seen[$parentId] = true;
            $page = CmsContent::query(
                "SELECT parent_id FROM pages WHERE id=? AND is_published=1 AND type='subpage'",
                [$parentId]
            )[0] ?? null;
            if ($page === null) {
                return false;
            }
        }
        return true;
    }

    public static function indexablePages(): array
    {
        return CmsContent::query(
            "WITH RECURSIVE visible AS (
                SELECT id, url, public_path, is_hide FROM pages
                  WHERE parent_id IS NULL AND is_published=1 AND category=1 AND type='subpage'
                UNION ALL
                SELECT p.id, p.url, p.public_path, p.is_hide FROM pages p JOIN visible v ON p.parent_id=v.id
                  WHERE p.is_published=1 AND p.category=1 AND p.type='subpage'
             ) SELECT url, public_path FROM visible WHERE is_hide=0 ORDER BY id"
        );
    }

    public static function alias(string $source): ?string
    {
        $target = CmsContent::query(
            'SELECT p.* FROM url_aliases a JOIN pages p ON p.id=a.target_page_id AND p.is_published=1 WHERE a.source_path=? LIMIT 1',
            [$source]
        )[0] ?? null;
        return $target && self::visibleAncestors($target) ? self::pagePath($target) : null;
    }

    public static function reservedPageSlugs(): array
    {
        return ['start','index','admin','utils','uploads','database','docs','scripts','templates','szablon','wzorzec','stopka',
            'ramowy-rozklad-dnia','materialy-dla-rodzicow'];
    }
}
