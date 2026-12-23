<?php

/** Resolve copies of the school's original contact details without rewriting saved articles. */
final class KubusContactReferences
{
    private string $pattern = '';
    private array $values = [];

    public function __construct(array $settings)
    {
        $sources = json_decode($settings['contact_sources'] ?? '[]', true);
        $groups = [];
        foreach (['bank_account', 'phone', 'mobile_phone', 'address', 'email', 'brand_name'] as $key) {
            $variants = [];
            foreach (is_array($sources) ? $sources : [] as $source) {
                $value = trim($source[$key] ?? '');
                if ($value === '') { continue; }
                if ($key === 'brand_name' && $value === ($settings[$key] ?? '')) { continue; }
                if ($key === 'phone' || $key === 'mobile_phone') {
                    $digits = ltrim(KubusContact::phoneNumber($value), '+');
                    if (strlen($digits) < 7) { continue; }
                    $prefix = '';
                    if (strlen($digits) === 11 && str_starts_with($digits, '48')) {
                        $digits = substr($digits, 2);
                        $prefix = '(?:(?:\+|00)?48[ \x{a0}-]*)?';
                    }
                    $variants[] = '(?<!\d)' . $prefix . implode('[ \x{a0}-]*', str_split($digits)) . '(?!\d)';
                } elseif ($key === 'bank_account') {
                    $variants[] = '(?<!\d)(?:PL\s*)?' . implode('[\s-]*', str_split(preg_replace('/\D/', '', $value))) . '(?!\d)';
                } elseif ($key === 'address') {
                    $lines = array_map(fn($line) => preg_quote(trim($line), '~'), preg_split('/\R/u', $value));
                    $variants[] = implode(',?\s+', $lines);
                    $variants[] = implode(',?\s+', array_reverse($lines));
                } elseif ($key === 'email') {
                    $variants[] = '(?<![\w.+-])' . preg_quote($value, '~') . '(?![\w-])';
                } else {
                    $variants[] = preg_quote($value, '~');
                }
            }
            if ($variants) {
                $this->values[$key] = preg_replace('/\R+/u', ', ', $settings[$key] ?? '');
                $label = $this->values[$key] !== '' ? '' : match ($key) {
                    'address' => '(?:,\s*)?',
                    'phone', 'mobile_phone' => '(?:(?:tel|kom)\.?\s*)?',
                    'email' => '(?:e-mail:\s*)?',
                    default => '',
                };
                $groups[] = $label . '(?<' . $key . '>' . implode('|', array_unique($variants)) . ')';
            }
        }
        if ($groups) { $this->pattern = '~' . implode('|', $groups) . '~iu'; }
    }

    public function text(string $text): string
    {
        if (!$this->pattern) { return $text; }
        return preg_replace_callback($this->pattern, function ($match) {
            foreach ($this->values as $key => $value) {
                if (($match[$key] ?? '') !== '') { return $value; }
            }
            return $match[0];
        }, $text);
    }

    public function html(string $html): string
    {
        if (!$this->pattern || !preg_match($this->pattern, $html)) { return $html; }
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $dom->getElementsByTagName('div')->item(0);
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('.//text()[not(ancestor::style or ancestor::script)]', $root) as $text) {
            $updated = $this->text($text->data);
            if ($updated === $text->data) { continue; }
            if (trim($updated) === '.' && $text->previousSibling?->nodeName === 'br') {
                $separator = $text->previousSibling;
                if ($separator->previousSibling instanceof DOMText && trim($separator->previousSibling->data) === ',') {
                    $separator->previousSibling->remove();
                }
                $separator->remove();
                $updated = '.';
            }
            $text->data = $updated;
        }
        foreach ($xpath->query('.//a[@href]', $root) as $link) {
            if (!preg_match('/^(mailto:|tel:)([^?]+)(.*)$/iD', $link->getAttribute('href'), $parts)) { continue; }
            $value = $this->text($parts[2]);
            if ($value === '') {
                if ($link->previousSibling instanceof DOMText) {
                    $before = $link->previousSibling;
                    $before->data = preg_replace('/,?\s*(?:e-mail:|tel\.)\s*$/iu', '', $before->data);
                }
                $link->remove();
                continue;
            }
            if ($parts[1] === 'tel:') { $value = KubusContact::phoneNumber($value); }
            $link->setAttribute('href', $parts[1] . $value . $parts[3]);
        }
        foreach ($xpath->query('.//p', $root) as $paragraph) {
            if (preg_match('/^\s*konto przedszkola nr:\s*$/iu', $paragraph->textContent)) { $paragraph->remove(); }
        }
        $result = '';
        foreach ($root->childNodes as $child) { $result .= $dom->saveHTML($child); }
        return $result;
    }
}
