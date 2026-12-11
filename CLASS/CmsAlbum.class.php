<?php

/** An album is a public subpage. Keep its original photo links, captions and surrounding content. */
final class CmsAlbum
{
    private DOMDocument $document;
    private DOMElement $body;

    public function __construct(string $html)
    {
        $this->document = new DOMDocument();
        $this->document->loadHTML('<?xml encoding="UTF-8"><!doctype html><html><body>' . $html . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $this->body = $this->document->getElementsByTagName('body')->item(0);
    }

    /** A URL key remains stable across searches and pagination. All copies of the same photo share it. */
    private function entries(): array
    {
        $entries = [];
        foreach ($this->body->getElementsByTagName('img') as $image) {
            $thumb = $image->getAttribute('src');
            if (!CmsContent::safeUrl($thumb)) { continue; }
            $link = $image->parentNode;
            while ($link instanceof DOMElement && !in_array($link->tagName, ['a', 'body'], true)) { $link = $link->parentNode; }
            $isLink = $link instanceof DOMElement && $link->tagName === 'a';
            $url = $isLink && CmsMedia::kind($link->getAttribute('href')) === 'image' ? $link->getAttribute('href') : $thumb;
            if (!CmsContent::safeUrl($url)) { $url = $thumb; }
            $key = hash('sha256', $url);
            $caption = $isLink ? trim($link->textContent) : '';
            $alt = trim($image->getAttribute('alt'));
            $entries[$key] ??= ['url' => $url, 'thumb' => $thumb, 'caption' => $caption, 'alt' => $alt, 'nodes' => []];
            $entries[$key]['nodes'][] = $isLink && $link->getElementsByTagName('img')->length === 1 && $url === $link->getAttribute('href') ? $link : $image;
        }
        return $entries;
    }

    public function photos(): array
    {
        return array_map(static function (array $photo): array {
            unset($photo['nodes']);
            return $photo;
        }, $this->entries());
    }

    public function add(array $photos): int
    {
        $present = $this->entries();
        $added = 0;
        foreach ($photos as $photo) {
            $key = hash('sha256', $photo['url']);
            if (isset($present[$key])) { continue; }
            $anchor = $this->document->createElement('a');
            $anchor->setAttribute('href', $photo['url']);
            $image = $this->document->createElement('img');
            $image->setAttribute('src', $photo['thumb'] ?: $photo['url']);
            $image->setAttribute('alt', $photo['title']);
            $image->setAttribute('loading', 'lazy');
            $image->setAttribute('decoding', 'async');
            $anchor->appendChild($image);
            $this->body->appendChild($this->document->createTextNode("\n"));
            $this->body->appendChild($anchor);
            $present[$key] = true;
            $added++;
        }
        return $added;
    }

    public function remove(array $keys): array
    {
        $entries = $this->entries();
        $removed = [];
        foreach ($keys as $key) {
            if (!isset($entries[$key])) { continue; }
            $photo = $entries[$key];
            foreach ($photo['nodes'] as $node) { $node->parentNode?->removeChild($node); }
            unset($photo['nodes']);
            $removed[] = $photo;
        }
        return $removed;
    }

    public function html(): string
    {
        $html = '';
        foreach ($this->body->childNodes as $node) { $html .= $this->document->saveHTML($node); }
        return trim($html);
    }
}
