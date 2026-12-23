<?php

/** Public rendering only. The CMS keeps editable addresses and mail links. */
final class CmsEmail
{
    private const ADDRESS = '[a-z0-9.!#$%&\'*+/=?^_{}|\x60\-\x7e]+@[a-z0-9.-]+\.[a-z]{2,}';
    public const TRIGGER = 'data-email="" tabindex="0" role="button" aria-label="Pokaż adres e-mail"';

    public static function value(string $email): string
    {
        $reversed = htmlspecialchars(strrev($email), ENT_QUOTES | ENT_XML1, 'UTF-8');
        return '<span class="email-mask"><span class="email-value">' . $reversed . '</span></span>';
    }

    public static function link(string $email): string
    {
        return '<a ' . self::TRIGGER . '>' . self::value($email) . '</a>';
    }

    public static function description(string $description): string
    {
        return trim(preg_replace('~(?:e-?mail\s*:\s*)?' . self::ADDRESS . '\s*~i', '', $description));
    }

    public static function protectHtml(string $html): string
    {
        if (!str_contains($html, '@') && !preg_match('/mailto:|&#(?:0*64|x0*40);/i', $html)) {
            return $html;
        }
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $dom->getElementsByTagName('div')->item(0);
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('.//a[@href]', $root) as $link) {
            $href = $link->getAttribute('href');
            if (stripos($href, 'mailto:') !== 0) { continue; }
            $parts = explode('?', substr($href, 7), 2);
            $address = rawurldecode($parts[0]);
            if (!filter_var($address, FILTER_VALIDATE_EMAIL)) { continue; }
            $replacement = self::fragment($dom, $address);
            $trigger = $replacement->firstChild;
            if (!empty($parts[1])) {
                $trigger->setAttribute('data-email-query', strrev(rawurlencode($parts[1])));
            }
            if (!str_contains($link->textContent, '@') && $link->hasChildNodes()) {
                $trigger->prepend(' ');
                while ($link->lastChild) { $trigger->prepend($link->lastChild); }
            }
            $link->replaceWith($replacement);
        }
        // Plain addresses in imported articles can occur several times in one text node.
        foreach ($xpath->query('.//text()[contains(., "@") and not(ancestor::a or ancestor::script or ancestor::style)]', $root) as $text) {
            $parts = preg_split('~(' . self::ADDRESS . ')~i', $text->data, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (count($parts) === 1) { continue; }
            foreach ($parts as $index => $part) {
                if ($part === '') { continue; }
                $text->before($index % 2 && filter_var($part, FILTER_VALIDATE_EMAIL)
                    ? self::fragment($dom, $part) : $dom->createTextNode($part));
            }
            $text->remove();
        }
        $result = '';
        foreach ($root->childNodes as $node) { $result .= $dom->saveHTML($node); }
        return $result;
    }

    private static function fragment(DOMDocument $dom, string $address): DOMDocumentFragment
    {
        $fragment = $dom->createDocumentFragment();
        $fragment->appendXML(self::link($address));
        return $fragment;
    }
}
