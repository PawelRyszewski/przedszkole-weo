<?php

final class KubusAbout
{
    public const PATH = '/przedszkole';
    public const ACTIVITIES_IMAGE_SETTING = 'about_activities_image';
    public const DEFAULT_ACTIVITIES_IMAGE = '/utils/images/przedszkole/zajecia-900.webp';
    public const DEFAULT_ACTIVITIES_ALT = 'Ilustracja stołu do zajęć z ksylofonem i papierowym kolażem';

    public static function activitiesImage(array $settings): array
    {
        $image = json_decode($settings[self::ACTIVITIES_IMAGE_SETTING] ?? '', true);
        return [
            'src' => is_string($image['src'] ?? null) ? $image['src'] : self::DEFAULT_ACTIVITIES_IMAGE,
            'alt' => is_string($image['alt'] ?? null) ? $image['alt'] : '',
        ];
    }

    /** Arrange the imported text without replacing the editor's saved content. */
    public static function content(string $html, bool $extractLead): array
    {
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="kubus-about-copy">' . $html . '</div>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $root = $dom->getElementById('kubus-about-copy');
        if (!$root) { return ['lead' => '', 'sections' => [['id' => 'o-placowce', 'title' => 'O placówce', 'html' => $html]]]; }

        $markers = [
            'posilki' => ['/^Oferujemy cztery posiłki\b/u', 'Posiłki w przedszkolu', false],
            'przestrzen' => ['/^Budynek przedszkolny\b/u', 'Przestrzeń i zabawa', false],
            'zajecia' => ['/^Placówka nasza jest przedszkolem\b/u', 'Zajęcia i wsparcie dzieci', false],
            'oplaty' => ['/^(?:Opłaty za przedszkole|Opłaty przedszkolne)\b/u', 'Opłaty', true],
            'komitet' => ['/^(?:Komitet rodzicielski|Rada rodziców)$/iu', 'Komitet rodzicielski', true],
            'rodo' => ['/^(?:RODO|Ochrona danych osobowych)$/iu', 'RODO', true],
            'standardy' => ['/^Standardy Ochrony Małoletnich(?: przed krzywdzeniem)?$/iu', 'Standardy ochrony małoletnich', true],
        ];
        $sections = ['o-placowce' => ['id' => 'o-placowce', 'title' => 'O placówce', 'html' => '']];
        $current = 'o-placowce';
        $lead = '';
        $first = true;
        foreach ($root->childNodes as $node) {
            if ($node instanceof DOMElement && in_array($node->tagName, ['p', 'h2', 'h3'], true)) {
                $text = trim(preg_replace('/\s+/u', ' ', $node->textContent));
                if ($extractLead && $first && $node->tagName === 'p' && mb_strlen($text) >= 60 && mb_strlen($text) <= 235 &&
                    !preg_match('/<(?:a|br|em|img|strong)\b/i', $dom->saveHTML($node))) {
                    $lead = $text;
                    $first = false;
                    continue;
                }
                foreach ($markers as $id => [$pattern, $label, $isHeading]) {
                    if ($node->childNodes->length === 0 || !preg_match($pattern, $text) || isset($sections[$id])) { continue; }
                    $current = $id;
                    $plainHeading = $isHeading && mb_strlen($text) < 110 && $node->getElementsByTagName('a')->length === 0
                        && $node->getElementsByTagName('img')->length === 0;
                    $sections[$current] = ['id' => $current, 'title' => $plainHeading ? $text : $label, 'html' => ''];
                    if ($plainHeading) { continue 2; }
                    break;
                }
            }
            if ($node instanceof DOMElement || trim($node->textContent) !== '') { $first = false; }
            $sections[$current]['html'] .= $dom->saveHTML($node);
        }

        return [
            'lead' => $lead,
            'sections' => array_values(array_filter($sections, fn($section) => $section['id'] !== 'o-placowce' || trim($section['html']) !== '')),
        ];
    }
}
