<?php

/** Public rendering only. The CMS keeps editable contact details. */
final class CmsContactLinks
{
    private const ADDRESS = '[a-z0-9.!#$%&\'*+/=?^_{}|\x60\-\x7e]+@[a-z0-9.-]+\.[a-z]{2,}';
    private bool $maskEmail;
    private bool $maskPhone;
    private string $phonePattern;

    public function __construct(array $settings)
    {
        $this->maskEmail = ($settings['protect_email'] ?? '1') === '1';
        $this->maskPhone = ($settings['protect_phone'] ?? '0') === '1';
        $phones = [];
        foreach (['phone', 'mobile_phone'] as $key) {
            $pattern = KubusContact::phonePattern($settings[$key] ?? '');
            if ($pattern !== '') { $phones[] = $pattern; }
        }
        $this->phonePattern = $phones ? '(?:' . implode('|', $phones) . ')' : '';
    }

    private function masked(string $type): bool
    {
        return $type === 'phone' ? $this->maskPhone : $this->maskEmail;
    }

    public function attributes(string $type, string $value): string
    {
        $phone = $type === 'phone';
        $number = $phone ? KubusContact::phoneNumber($value) : '';
        if (!$this->masked($type)) {
            $href = $phone ? 'tel:' . $number : 'mailto:' . strtr($value, ['%' => '%25', '?' => '%3F', '#' => '%23']);
            return 'href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"';
        }
        $trigger = $phone ? 'data-phone="' . strrev($number) . '" aria-label="Pokaż numer telefonu"'
            : 'data-email="" aria-label="Pokaż adres e-mail"';
        return $trigger . ' tabindex="0" role="button"';
    }

    public function value(string $type, string $value): string
    {
        if (!$this->masked($type)) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
        $reverse = implode('', array_reverse(mb_str_split($value)));
        return '<span class="' . $type . '-mask"><span class="' . $type . '-value">'
            . htmlspecialchars($reverse, ENT_QUOTES | ENT_XML1, 'UTF-8') . '</span></span>';
    }

    public function link(string $type, string $value): string
    {
        return '<a ' . $this->attributes($type, $value) . '>' . $this->value($type, $value) . '</a>';
    }

    public function description(string $description): string
    {
        if ($this->maskEmail) {
            $description = preg_replace('~(?:e-?mail\s*:\s*)?' . self::ADDRESS . '\s*~i', '', $description);
        }
        if ($this->maskPhone && $this->phonePattern !== '') {
            $description = preg_replace('~(?:(?:tel|kom)\.?\s*)?' . $this->phonePattern . '\s*~iu', '', $description);
        }
        return trim($description);
    }

    public function protectHtml(string $html): string
    {
        $patterns = [];
        if ($this->maskEmail && (str_contains($html, '@') || preg_match('/mailto:|&#(?:0*64|x0*40);/i', $html))) {
            $patterns[] = self::ADDRESS;
        }
        if ($this->maskPhone && $this->phonePattern !== '' &&
            preg_match('~' . $this->phonePattern . '~u', html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) {
            $patterns[] = $this->phonePattern;
        }
        if (!$patterns && !($this->maskPhone && stripos($html, 'tel:') !== false)) { return $html; }
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div>' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $dom->getElementsByTagName('div')->item(0);
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('.//a[@href]', $root) as $link) {
            $href = $link->getAttribute('href');
            if ($this->maskPhone && preg_match('/^tel:(\+?[\d ()-]+)$/iD', $href, $phone)) {
                $label = trim($link->textContent);
                $number = KubusContact::phoneNumber($phone[1]);
                $display = KubusContact::phoneNumber($label) === $number ? $label : $phone[1];
                $link->replaceWith($this->fragment($dom, 'phone', $display));
                continue;
            }
            if (!$this->maskEmail || stripos($href, 'mailto:') !== 0) { continue; }
            $parts = explode('?', substr($href, 7), 2);
            $address = rawurldecode($parts[0]);
            if (!filter_var($address, FILTER_VALIDATE_EMAIL)) { continue; }
            $replacement = $this->fragment($dom, 'email', $address);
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
        // A text node can contain multiple contact details. Leave unrelated numbers alone.
        if ($patterns) {
            $pattern = '~(' . implode('|', $patterns) . ')~iu';
            foreach ($xpath->query('.//text()[not(ancestor::a or ancestor::script or ancestor::style)]', $root) as $text) {
                $parts = preg_split($pattern, $text->data, -1, PREG_SPLIT_DELIM_CAPTURE);
                if (count($parts) === 1) { continue; }
                foreach ($parts as $index => $part) {
                    if ($part === '') { continue; }
                    $type = str_contains($part, '@') ? 'email' : 'phone';
                    $match = $index % 2 && ($type === 'phone' || filter_var($part, FILTER_VALIDATE_EMAIL));
                    $text->before($match ? $this->fragment($dom, $type, $part) : $dom->createTextNode($part));
                }
                $text->remove();
            }
        }
        $result = '';
        foreach ($root->childNodes as $node) { $result .= $dom->saveHTML($node); }
        return $result;
    }

    private function fragment(DOMDocument $dom, string $type, string $value): DOMDocumentFragment
    {
        $fragment = $dom->createDocumentFragment();
        $fragment->appendXML($this->link($type, $value));
        return $fragment;
    }
}
