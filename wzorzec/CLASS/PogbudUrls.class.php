<?php
/** Public URLs are stable identifiers; editable CMS slugs are internal identifiers. */
class PogbudUrls
{
    public static function pagePath(array $page): string
    {
        $path=$page['public_path'] ?? '';
        if (is_string($path) && preg_match('~^/[A-Za-z0-9_/,.-]*$~D',$path) && !str_contains($path,'..') && !str_starts_with($path,'//')) { return $path; }
        if (($page['route'] ?? '')==='home') { return (int)($page['category'] ?? 1)===3 ? '/en' : '/'; }
        return '/'.rawurlencode($page['url'] ?? '');
    }

    public static function resolve(string $path): ?array
    {
        $rows=CmsContent::query("SELECT * FROM pages WHERE is_published=1 AND public_path IN (?,?) ORDER BY id LIMIT 1",[$path,rtrim($path,'/').'/']);
        if ($rows) { return $rows[0]; }
        // Preserve secondary historical addresses as 200 aliases, not redirects to new slugs.
        return CmsContent::query("SELECT p.* FROM url_aliases a JOIN pages p ON p.id=a.target_page_id WHERE a.source_path=? AND a.fragment='' AND p.is_published=1 LIMIT 1",[rtrim($path,'/')])[0] ?? null;
    }

    private static function paths(): array
    {
        static $paths;
        if($paths===null){$paths=[];foreach(CmsContent::query('SELECT url,public_path,route,category FROM pages WHERE is_published=1') as $row){$paths['/'.$row['url']]=self::pagePath($row);}}
        return $paths;
    }
    public static function slug(string $slug): string
    {
        return self::paths()['/'.$slug] ?? '/'.rawurlencode($slug);
    }
    public static function rewriteContent(string $html): string
    {
        $paths=self::paths();
        return preg_replace_callback('~href="(/[^"#?]*)([?#][^"]*)?"~',static function($match)use($paths){
            $target=$paths[rtrim($match[1],'/')] ?? null;
            return $target ? 'href="'.htmlspecialchars($target,ENT_QUOTES,'UTF-8').($match[2] ?? '').'"' : $match[0];
        },$html);
    }
}
