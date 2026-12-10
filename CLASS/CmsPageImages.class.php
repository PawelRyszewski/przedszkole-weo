<?php

final class CmsPageImages
{
    /** Sizes of the full photos, determined without downloading the originals in the browser. */
    public static function gallery(string $html): array
    {
        if (stripos($html, '<img') === false) { return []; }
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $sizes = [];
        foreach ($dom->getElementsByTagName('img') as $image) {
            $url = $image->getAttribute('src');
            for ($parent = $image->parentNode; $parent instanceof DOMElement; $parent = $parent->parentNode) {
                if ($parent->tagName !== 'a') { continue; }
                $url = $parent->getAttribute('href');
                break;
            }
            if (isset($sizes[$url]) || !CmsContent::image($url) || str_ends_with(strtolower($url), '.svg')) {
                continue;
            }
            $size = @getimagesize(dirname(__DIR__) . $url);
            if ($size && $size[0] > 0 && $size[1] > 0) {
                $sizes[$url] = [$size[0], $size[1]];
            }
        }
        return $sizes;
    }
}
