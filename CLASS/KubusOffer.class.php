<?php

final class KubusOffer
{
    /** Present the editorial introduction and two lists without changing the saved copy. */
    public static function content(string $html, bool $extractLead): array
    {
        $copy = ['lead' => '', 'topics' => [], 'html' => $html];
        if (trim($html) === '') { return $copy; }

        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="kubus-offer-copy">' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $dom->getElementById('kubus-offer-copy');
        if (!$root) { return $copy; }

        $nodes = array_values(array_filter(iterator_to_array($root->childNodes), fn($node) =>
            $node instanceof DOMElement || trim($node->textContent) !== ''
        ));
        $topics = [
            'W placówce pod kierunkiem specjalistów' => ['title' => 'Zajęcia w przedszkolu', 'icon' => 'speech'],
            'Oprócz wyszczególnionych zajęć' => ['title' => 'Wydarzenia i wyjścia', 'icon' => 'calendar'],
        ];
        $copy['html'] = '';
        foreach ($nodes as $index => $node) {
            if ($node->parentNode !== $root) { continue; }
            $fragment = $dom->saveHTML($node);
            $text = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($index === 0 && $extractLead && $node instanceof DOMElement && $node->tagName === 'p'
                && mb_strlen($text) >= 55 && mb_strlen($text) <= 235 && !preg_match('/<(?:a|br|em|img|strong)\b/i', $fragment)) {
                $copy['lead'] = $text;
                continue;
            }

            $next = $nodes[$index + 1] ?? null;
            if ($node instanceof DOMElement && $node->tagName === 'p' && $next instanceof DOMElement && $next->tagName === 'ul') {
                foreach ($topics as $prefix => $topic) {
                    if (!str_starts_with($text, $prefix)) { continue; }
                    $copy['topics'][] = $topic + ['html' => $fragment . $dom->saveHTML($next)];
                    $root->removeChild($next);
                    continue 2;
                }
            }

            $copy['html'] .= $fragment;
        }
        return $copy;
    }
}
