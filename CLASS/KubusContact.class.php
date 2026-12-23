<?php

final class KubusContact
{
    public static function openingHours(array $settings): string
    {
        // An explicitly empty setting hides both copies, including the imported default.
        if (isset($settings['opening_hours'])) { return trim($settings['opening_hours']); }

        $about = CmsContent::query("SELECT LEFT(content, 2000) AS intro FROM pages
            WHERE public_path IN ('/przedszkole', '/przedszkole/') AND type='subpage' AND is_published=1 LIMIT 1");
        $intro = self::line(html_entity_decode(strip_tags($about[0]['intro'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if (!preg_match('/Nasze przedszkole czynne jest przez 11 miesięcy w ciągu roku \(oprócz miesiąca sierpnia\), ' .
            'od poniedziałku do piątku w godz\. (\d{1,2})[.:](\d{2})\s*\p{Pd}\s*(\d{1,2})[.:](\d{2}), ' .
            'z wyjątkiem dni ustawowo wolnych od pracy\./iu', $intro, $time)) {
            return '';
        }
        return "Poniedziałek - piątek, {$time[1]}:{$time[2]} - {$time[3]}:{$time[4]}\nNieczynne w sierpniu i w dni ustawowo wolne od pracy.";
    }

    /** Site-wide contact fields take priority over the imported contact directory. */
    public static function content(string $html, array $settings): array
    {
        $copy = ['payments' => '', 'directions' => '', 'html' => ''];
        $legacy = ['address' => [], 'brand_name' => '', 'phone' => '', 'mobile_phone' => '', 'email' => ''];
        if (trim($html) !== '') {
            $dom = new DOMDocument();
            $dom->loadHTML('<?xml encoding="UTF-8"><div id="kubus-contact-copy">' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            $root = $dom->getElementById('kubus-contact-copy');
            if ($root) {
                self::readDirectory($dom, $root, $copy, $legacy, $settings);
            } else {
                $copy['html'] = $html;
            }
        }

        $copy['imported'] = [
            'brand_name' => $legacy['brand_name'], 'address' => implode("\n", $legacy['address']),
            'phone' => $legacy['phone'], 'mobile_phone' => $legacy['mobile_phone'],
            'email' => $legacy['email'], 'bank_account' => $copy['payments'],
        ];
        $copy['payments'] = $settings['bank_account'] ?? $copy['payments'];
        $copy['brand'] = trim($settings['brand_name'] ?? $legacy['brand_name']);
        $copy['address'] = trim($settings['address'] ?? implode("\n", $legacy['address']));
        $copy['methods'] = [];
        foreach (['phone' => 'Telefon stacjonarny', 'mobile_phone' => 'Telefon komórkowy'] as $key => $label) {
            $value = trim($settings[$key] ?? $legacy[$key]);
            $number = self::phoneNumber($value);
            if ($number !== '' && !isset($copy['methods'][$number])) {
                $copy['methods'][$number] = ['href' => 'tel:' . $number, 'label' => $label, 'value' => $value, 'icon' => 'phone'];
            }
        }
        $email = trim($settings['email'] ?? $legacy['email']);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $copy['methods']['mail'] = ['href' => 'mailto:' . $email, 'label' => 'E-mail', 'value' => $email, 'icon' => 'mail'];
        }

        $directions = CmsContent::safeUrl($settings['map_url'] ?? '');
        $currentAddress = self::line($copy['address']);
        $importedAddress = self::line(implode(' ', $legacy['address']));
        if (!$directions && !array_key_exists('map_url', $settings) && $currentAddress !== '' && ($importedAddress === '' || $currentAddress === $importedAddress)) {
            $directions = $copy['directions'];
        }
        if (!$directions && $currentAddress !== '') {
            $directions = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($currentAddress);
        }
        $copy['directions'] = $directions;
        if (in_array(parse_url($directions, PHP_URL_HOST), ['www.google.com', 'maps.google.com'], true)) {
            parse_str((string) parse_url($directions, PHP_URL_QUERY), $parameters);
            $destination = $parameters['destination'] ?? '';
            if (is_string($destination)) { $currentAddress = self::line($destination) ?: $currentAddress; }
        }
        $copy['routeDestination'] = $currentAddress;
        return $copy;
    }

    private static function readDirectory(DOMDocument $dom, DOMElement $root, array &$copy, array &$legacy, array $settings): void
    {
        $directory = true;
        $brand = self::brandKey($settings['brand_name'] ?? '');
        foreach ($root->childNodes as $node) {
            $text = self::line($node->textContent);
            if (!($node instanceof DOMElement) && $text === '') { continue; }
            if ($directory && $node instanceof DOMElement && in_array($node->tagName, ['br', 'hr'], true)) { continue; }

            if ($node instanceof DOMElement && $node->tagName === 'p' && $node->getElementsByTagName('img')->length === 0) {
                $links = $node->getElementsByTagName('a');
                if ($links->length === 0) {
                    $directoryName = $node->getElementsByTagName('strong')->length > 0 && mb_strlen($text) <= 120
                        && preg_match('/^(?:Prywatne )?Przedszkole\b/iu', $text);
                    if ($directory && $legacy['brand_name'] === '' && $text !== '' &&
                        (self::brandKey($text) === $brand || $directoryName)) {
                        $legacy['brand_name'] = $text;
                        continue;
                    }
                    if ($directory && mb_strlen($text) <= 120) {
                        if (preg_match('/^(?:ul|al|os|pl)\.\s/u', $text)) {
                            array_unshift($legacy['address'], $text);
                            continue;
                        }
                        if (preg_match('/^\d{2}-\d{3}\s/u', $text)) {
                            $legacy['address'][] = $text;
                            continue;
                        }
                    }
                    if ($copy['payments'] === '' && preg_match('/^Numer konta przedszkola\s*:\s*((?:PL\s*)?[\d\s-]+)$/iu', $text, $match)
                        && strlen(preg_replace('/\D/', '', $match[1])) === 26) {
                        $copy['payments'] = self::line($match[1]);
                        continue;
                    }
                } elseif ($links->length === 1) {
                    $link = $links->item(0);
                    $href = $link->getAttribute('href');
                    $label = self::line($link->textContent);
                    $standalone = $label !== '' && str_ends_with($text, $label);
                    $prefix = $standalone ? trim(substr($text, 0, strlen($text) - strlen($label))) : '';
                    if ($directory && $standalone && preg_match('/^(?:(?:tel|telefon|kom|e-mail)\.?\s*:?\s*)?$/iu', $prefix)) {
                        if (str_starts_with($href, 'tel:') && self::phoneNumber(substr($href, 4)) !== '') {
                            $key = preg_match('/^kom\./iu', $text) ? 'mobile_phone' : 'phone';
                            if ($legacy[$key] === '') {
                                $labelNumber = preg_replace('/^(?:tel|kom)\.\s*/iu', '', $label);
                                $legacy[$key] = self::phoneNumber($labelNumber) === self::phoneNumber(substr($href, 4))
                                    ? $labelNumber : substr($href, 4);
                                continue;
                            }
                        }
                        if (str_starts_with($href, 'mailto:') && $legacy['email'] === '' && filter_var(substr($href, 7), FILTER_VALIDATE_EMAIL)) {
                            $legacy['email'] = substr($href, 7);
                            continue;
                        }
                    }
                    if ($copy['directions'] === '' && $standalone && $prefix === '' &&
                        parse_url($href, PHP_URL_HOST) === 'www.google.com' && str_starts_with(parse_url($href, PHP_URL_PATH) ?? '', '/maps/') &&
                        CmsContent::safeUrl($href)) {
                        $copy['directions'] = $href;
                        continue;
                    }
                }
            }

            $directory = false;
            $copy['html'] .= $dom->saveHTML($node);
        }
    }

    private static function line(string $value): string
    {
        return trim(preg_replace('/\s+/u', ' ', $value));
    }

    private static function brandKey(string $value): string
    {
        $key = trim(preg_replace('/[^\pL\d]+/u', ' ', mb_strtolower($value)));
        return preg_replace('/^prywatne /u', '', $key);
    }

    public static function phonePattern(string $value): string
    {
        $digits = ltrim(self::phoneNumber($value), '+');
        if (strlen($digits) < 7) { return ''; }
        $prefix = '(?:\+|00)?';
        if (strlen($digits) === 11 && str_starts_with($digits, '48')) {
            $digits = substr($digits, 2);
            $prefix = '(?:(?:\+|00)?48[ \x{a0}-]*)?';
        }
        $area = '(?:\((?=\d{2,3}\)))?';
        return '(?<!\d)' . $prefix . $area . implode('[ \x{a0}()-]*', str_split($digits)) . '(?!\d)';
    }

    public static function phoneNumber(string $value): string
    {
        $digits = preg_replace('/\D/', '', $value);
        if ($digits === '') { return ''; }
        if (str_starts_with($value, '+')) { return '+' . $digits; }
        if (str_starts_with($digits, '00')) { return '+' . substr($digits, 2); }
        if (strlen($digits) === 9) { return '+48' . $digits; }
        if (strlen($digits) === 11 && str_starts_with($digits, '48')) { return '+' . $digits; }
        return $digits;
    }
}
