<?php

// The media library: which files the panel accepts, how they are recognised by their content and
// how SVG drawings are cleaned. Library entries are rows of `images` in their own gallery record.
class CmsMedia
{
    public const GALLERY_URL = 'biblioteka-mediow';
    // Extension => [kind, label]. JPG and PNG are stored as WebP.
    public const TYPES = [
        'webp' => ['image', 'WebP'], 'png' => ['image', 'PNG'], 'jpg' => ['image', 'JPG'], 'jpeg' => ['image', 'JPG'],
        'avif' => ['image', 'AVIF'], 'svg' => ['image', 'SVG'], 'mp3' => ['audio', 'MP3'], 'opus' => ['audio', 'Opus'],
    ];
    public const MAX_IMAGE_BYTES = 8 * 1024 * 1024;
    public const MAX_AUDIO_BYTES = 20 * 1024 * 1024;
    private static $galleryId = [];

    public static function galleryId(PDO $pdo)
    {
        $key = spl_object_id($pdo);
        if (!array_key_exists($key, self::$galleryId)) {
            try {
                $stmt = $pdo->prepare("SELECT id FROM pages WHERE type='gallery' AND url=? ORDER BY id LIMIT 1");
                $stmt->execute([self::GALLERY_URL]);
                self::$galleryId[$key] = ($id = $stmt->fetchColumn()) ? (int) $id : null;
            } catch (PDOException $e) { self::$galleryId[$key] = null; }
        }
        return self::$galleryId[$key];
    }
    public static function forgetGallery() { self::$galleryId = []; }

    // `images.name` keeps uploads relative to /uploads/ and built-in files as absolute paths.
    public static function url($name)
    {
        $name = (string) $name;
        return str_starts_with($name, '/') ? $name : '/uploads/' . str_replace('%2F', '/', rawurlencode($name));
    }
    public static function nameFromUrl($url)
    {
        $url = (string) $url;
        return str_starts_with($url, '/uploads/') ? rawurldecode(substr($url, strlen('/uploads/'))) : $url;
    }
    public static function extension($name) { return strtolower(pathinfo((string) $name, PATHINFO_EXTENSION)); }
    public static function kind($name) { return self::TYPES[self::extension($name)][0] ?? 'other'; }
    public static function label($name) { return self::TYPES[self::extension($name)][1] ?? strtoupper(self::extension($name)); }

    // Recognises a file by its content, not by the name it was sent with: [format, extension].
    public static function detect($file, $originalName = '')
    {
        $head = (string) @file_get_contents($file, false, null, 0, 512);
        if ($head === '') { throw new InvalidArgumentException('Plik jest pusty albo nie można go odczytać.'); }
        $size = @getimagesize($file);
        if ($size) {
            $format = [IMAGETYPE_JPEG => 'jpeg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_AVIF => 'avif'][$size[2]] ?? null;
            if (!$format) { throw new InvalidArgumentException('Ten format obrazu nie jest obsługiwany. Wybierz SVG, PNG, JPG, WebP lub AVIF.'); }
            if ($size[0] * $size[1] > 24000000) { throw new InvalidArgumentException('Obraz może mieć najwyżej 24 megapiksele.'); }
            return [$format, $format === 'avif' ? 'avif' : 'webp'];
        }
        if (str_starts_with($head, 'OggS') && str_contains($head, 'OpusHead')) { return ['opus', 'opus']; }
        if (str_starts_with($head, 'ID3') || (strlen($head) > 1 && ord($head[0]) === 0xFF && (ord($head[1]) & 0xE0) === 0xE0)) { return ['mp3', 'mp3']; }
        $text = ltrim(preg_replace('/^\xEF\xBB\xBF/', '', $head));
        if (preg_match('/^(?:<\?xml[^>]*>\s*)?(?:<!--.*?-->\s*)*(?:<!DOCTYPE svg[^>]*>\s*)?<svg[\s>]/is', $text) || (self::extension($originalName) === 'svg' && stripos($text, '<svg') !== false)) {
            return ['svg', 'svg'];
        }
        throw new InvalidArgumentException('Nieobsługiwany plik. Biblioteka przyjmuje SVG, PNG, JPG, WebP, AVIF, MP3 i Opus.');
    }

    // Keeps only drawing elements and presentation attributes. Scripts, event handlers, external
    // links, embedded HTML and remote styles are removed, so the file is safe to serve.
    public static function cleanSvg($svg)
    {
        if (strlen($svg) > 2 * 1024 * 1024) { throw new InvalidArgumentException('Plik SVG może mieć najwyżej 2 MB.'); }
        if (preg_match('/<!ENTITY/i', $svg)) { throw new InvalidArgumentException('Plik SVG zawiera niedozwolone deklaracje.'); }
        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($svg, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors(); libxml_use_internal_errors($previous);
        $root = $dom->documentElement;
        if (!$loaded || !$root || strtolower($root->localName) !== 'svg') { throw new InvalidArgumentException('To nie jest poprawny plik SVG.'); }
        $elements = ['svg', 'g', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'text', 'tspan', 'textpath', 'defs', 'lineargradient', 'radialgradient', 'stop', 'clippath', 'mask', 'pattern', 'symbol', 'use', 'title', 'desc', 'style', 'filter', 'fegaussianblur', 'feoffset', 'feblend', 'fecolormatrix', 'feflood', 'fecomposite', 'femerge', 'femergenode', 'marker'];
        $attributes = ['id', 'class', 'd', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'cx', 'cy', 'r', 'rx', 'ry', 'fx', 'fy', 'width', 'height', 'viewbox', 'preserveaspectratio', 'points', 'transform', 'fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'stroke-dasharray', 'stroke-dashoffset', 'opacity', 'offset', 'stop-color', 'stop-opacity', 'gradientunits', 'gradienttransform', 'spreadmethod', 'patternunits', 'patterntransform', 'clip-path', 'clip-rule', 'clippathunits', 'mask', 'maskunits', 'font-family', 'font-size', 'font-weight', 'font-style', 'letter-spacing', 'text-anchor', 'dominant-baseline', 'dx', 'dy', 'rotate', 'version', 'color', 'display', 'visibility', 'vector-effect', 'stddeviation', 'in', 'in2', 'result', 'mode', 'values', 'type', 'operator', 'flood-color', 'flood-opacity', 'filter', 'markerwidth', 'markerheight', 'refx', 'refy', 'orient', 'marker-start', 'marker-mid', 'marker-end', 'href', 'xml:space', 'style'];
        $safeValue = fn($value) => !preg_match('/javascript:|data:|expression\(|@import|url\(\s*[\'"]?\s*(?!#)/i', $value);
        foreach (array_reverse(iterator_to_array($dom->getElementsByTagName('*'))) as $node) {
            if (!in_array(strtolower($node->localName), $elements, true) || ($node->namespaceURI !== null && $node->namespaceURI !== 'http://www.w3.org/2000/svg')) {
                $node->parentNode->removeChild($node);
                continue;
            }
            if (strtolower($node->localName) === 'style' && !$safeValue($node->textContent)) { $node->parentNode->removeChild($node); continue; }
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $name = strtolower($attribute->nodeName);
                if ($name === 'xlink:href') { $name = 'href'; }
                $keep = in_array($name, $attributes, true) && $safeValue($attribute->value);
                // Links may only point inside the drawing.
                if ($name === 'href') { $keep = str_starts_with(trim($attribute->value), '#'); }
                if (!$keep) { $node->removeAttributeNode($attribute); }
            }
        }
        foreach (iterator_to_array((new DOMXPath($dom))->query('//processing-instruction()|//comment()')) as $node) { $node->parentNode->removeChild($node); }
        $root->setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        return $dom->saveXML($root);
    }

    // Only local files the library can serve.
    public static function localFile($url, array $kinds = ['image', 'audio'])
    {
        if (!is_string($url) || !preg_match('~^/(?:uploads|utils/images|utils/audio)/[A-Za-z0-9._/%-]+$~D', $url) || str_contains($url, '..')) { return ''; }
        if (!in_array(self::kind($url), $kinds, true)) { return ''; }
        $root = realpath(dirname(__DIR__));
        $file = realpath($root . rawurldecode($url));
        return $file && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file) ? $url : '';
    }
}
