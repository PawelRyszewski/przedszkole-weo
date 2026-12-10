<?php
/** Obfuscation at the public HTML boundary; stored CMS content remains unchanged. */
final class PogbudMailto
{
    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    private static function reverse(string $value): string
    {
        return implode('', array_reverse(preg_split('//u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: []));
    }

    public static function obfuscate(string $html): string
    {
        // Preserve the original markup and skip raw-text elements.
        $tag = <<<'REGEX'
(?:"[^"]*"|'[^']*'|[^'"<>])*+
REGEX;
        $skip = '~<!--.*?-->(*SKIP)(*F)|<(script|style|textarea|title)\b'.$tag.'>.*?</\1\s*>(*SKIP)(*F)|';
        $pattern = $skip.'<a(?=\s|>)(?<attrs>'.$tag.')>(?<body>.*?)</a\s*>|<'.$tag.'>(*SKIP)(*F)~is';
        $result = preg_replace_callback($pattern, static function (array $link): string {
            $attrs = $link['attrs'];
            preg_match_all('~\s+([^\s=/>]+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>]+)))?~', $attrs, $attributes, PREG_SET_ORDER | PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL);
            $href = null;
            $hasLabel = false;
            foreach ($attributes as $attribute) {
                $name = strtolower($attribute[1][0]);
                if ($name === 'data-mailto-reversed') { return $link[0]; }
                if ($name === 'aria-label' || $name === 'aria-labelledby') { $hasLabel = true; }
                if ($name === 'href' && $href === null) { $href = $attribute; }
            }
            if ($href === null) { return $link[0]; }
            $url = trim(html_entity_decode($href[2][0] ?? $href[3][0] ?? $href[4][0] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (strncasecmp($url, 'mailto:', 7) !== 0 || strlen($url) <= 7) { return $link[0]; }
            $payload = substr($url, 7);
            $reversed = self::reverse($payload);
            if ($reversed === '') { return $link[0]; }
            $attrs = substr_replace($attrs, ' href="mailto:'.self::escape($reversed).'"', $href[0][1], strlen($href[0][0]));
            $recipients = array_filter(array_map('rawurldecode', explode(',', explode('?', $payload, 2)[0])), static fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL));
            if (!$hasLabel && count($recipients) === 1 && strcasecmp(trim(html_entity_decode(strip_tags($link['body']), ENT_QUOTES | ENT_HTML5, 'UTF-8')), reset($recipients)) === 0) {
                $attrs .= ' aria-label="Wyślij e-mail"';
            }
            return '<a'.$attrs.' data-mailto-reversed>'.$link['body'].'</a>';
        }, $html);
        if ($result === null) { error_log('PogBud mailto filter: '.preg_last_error_msg()); return $html; }

        // Mask ordinary visible text, even outside mailto links. Skip already masked spans.
        $textPattern = $skip.'<span\s+data-mailto-text\s*>.*?</span\s*>(*SKIP)(*F)|<'.$tag.'>(*SKIP)(*F)|[^<]+~is';
        $masked = preg_replace_callback($textPattern, static function (array $text): string {
            $plain = html_entity_decode($text[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $emails = '~([a-z0-9.!#$%&\'*+/=?^_|\x60{}-]+@[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+)~i';
            if (!preg_match($emails, $plain)) { return $text[0]; }
            $parts = preg_split($emails, $plain, -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($parts as $index => &$part) {
                $part = $index % 2 ? '<span data-mailto-text>'.self::escape(self::reverse($part)).'</span>' : self::escape($part);
            }
            unset($part);
            return implode('', $parts);
        }, $result);
        if ($masked === null) { error_log('PogBud email text filter: '.preg_last_error_msg()); }
        return $masked ?? $result;
    }
}