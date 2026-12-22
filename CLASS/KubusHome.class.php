<?php

final class KubusHome
{
    public const BLOCKS = [
        'hero' => 'Powitanie',
        'links' => 'Skróty',
        'about' => 'O przedszkolu i zapisy',
        'news' => 'Aktualności',
        'meal' => 'Jadłospis',
        'announcements' => 'Ważne informacje',
    ];
    public const MEALS = [
        'breakfast' => 'Śniadanie',
        'lunch' => 'Obiad',
        'snack' => 'Podwieczorek',
        'dinner' => 'Kolacja',
    ];
    public const DAYS = [
        1 => 'Poniedziałek',
        2 => 'Wtorek',
        3 => 'Środa',
        4 => 'Czwartek',
        5 => 'Piątek',
    ];

    public const NOTICE_ICONS = [
        'auto' => 'Domyślna', 'none' => 'Bez ikony',
        'megaphone' => 'Ogłoszenie', 'calendar-days' => 'Kalendarz', 'camera' => 'Aparat',
        'music' => 'Muzyka', 'heart-pulse' => 'Zdrowie', 'message-circle' => 'Rozmowa',
        'tablet' => 'Tablet', 'shield-check' => 'Bezpieczeństwo', 'info' => 'Informacja', 'utensils' => 'Posiłki',
    ];
    public const NOTICE_LAYOUTS = [
        'auto' => 'Domyślny', 'card' => 'Karta standardowa',
        'highlight' => 'Karta wyróżniona', 'wide' => 'Karta na całą szerokość', 'banner' => 'Pasek informacyjny',
    ];

    public static function enabled(array $settings, string $key): bool
    {
        return ($settings['home_' . $key] ?? '1') === '1';
    }

    public static function noticeVariant(array $notice, ?string $layout = null): string
    {
        $layout ??= $notice['layout'] ?? 'auto';
        if ($layout !== 'auto' && isset(self::NOTICE_LAYOUTS[$layout])) { return $layout; }
        return match ($notice['block_key'] ?? '') {
            'standards' => 'banner',
            'photographer' => 'photo',
            'activities', 'health', 'language', 'media' => $notice['block_key'],
            default => 'card',
        };
    }

    public static function notices(): array
    {
        try {
            return CmsContent::query('SELECT n.*,s.icon AS selected_icon,s.layout FROM home_notices n LEFT JOIN home_notice_styles s ON s.notice_id=n.id ORDER BY n.sort_order,n.id');
        } catch (PDOException $error) {
            if ($error->getCode() !== '42S02') { throw $error; }
            return CmsContent::query('SELECT * FROM home_notices ORDER BY sort_order,id');
        }
    }

    public static function noticeDatesAvailable(): bool
    {
        return count(CmsContent::query("SELECT COLUMN_NAME FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='home_notices'
                AND COLUMN_NAME IN ('visible_from', 'visible_to') AND DATA_TYPE='date' AND IS_NULLABLE='YES'
                AND COALESCE(COLUMN_DEFAULT, 'NULL')='NULL'")) === 2;
    }

    public static function noticeStatus(array $notice, string $today): string
    {
        if (empty($notice['is_visible'])) { return 'hidden'; }
        $from = $notice['visible_from'] ?? null;
        $to = $notice['visible_to'] ?? null;
        if ($from !== null && $today < $from) { return 'scheduled'; }
        if ($to !== null && $today > $to) { return 'expired'; }
        return 'visible';
    }

    public static function validateNoticeDates(string $from, string $to): array
    {
        if (($from !== '' && !self::parseDate($from)) || ($to !== '' && !self::parseDate($to))) {
            throw new InvalidArgumentException('Wpisz poprawne daty widoczności karty.');
        }
        if ($from !== '' && $to !== '' && $to < $from) {
            throw new InvalidArgumentException('Data „Widoczna do” musi być taka sama lub późniejsza niż data „Widoczna od”.');
        }
        return [$from === '' ? null : $from, $to === '' ? null : $to];
    }

    public static function newsData(array $settings): array
    {
        $data = json_decode($settings['home_news_selection'] ?? '', true);
        $count = (int) ($data['count'] ?? 2);
        return [
            'mode' => ($data['mode'] ?? '') === 'manual' ? 'manual' : 'latest',
            'count' => in_array($count, [2, 3, 4, 5], true) ? $count : 2,
            'articles' => is_array($data['articles'] ?? null) ? array_values(array_filter($data['articles'], 'is_int')) : [],
        ];
    }

    public static function newsArticles(?array $ids = null, ?int $limit = null): array
    {
        if ($ids === []) { return []; }
        $root = CmsSite::find('/aktualnosci');
        if (!$root) { return []; }
        $sql = "SELECT id,title,url,public_path,event_date
                FROM pages
                WHERE parent_id=? AND type='subpage' AND category=? AND is_published=1";
        $params = [(int) $root['id'], (int) $root['category']];
        if ($ids !== null) {
            $sql .= ' AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
            $params = [...$params, ...$ids];
        }
        $sql .= " ORDER BY CASE
            WHEN event_date REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}$' THEN event_date
            WHEN public_path IS NULL THEN DATE(created_at)
            ELSE NULL END DESC, id DESC";
        if ($limit !== null) { $sql .= ' LIMIT ' . max(0, $limit); }
        return CmsContent::query($sql, $params);
    }

    public static function articleDate(array $article): ?DateTimeImmutable
    {
        return self::parseDate($article['event_date'] ?? '');
    }

    public static function menuData(array $settings): array
    {
        $data = json_decode($settings['weekly_menu'] ?? '', true);
        $data = is_array($data) ? $data : [];
        $week = self::parseDate($data['week'] ?? '');
        return [
            'mode' => ($data['mode'] ?? '') === 'image' ? 'image' : 'table',
            'date_from' => $data['date_from'] ?? ($week ? $week->format('Y-m-d') : ''),
            'date_to' => $data['date_to'] ?? ($week ? $week->modify('+4 days')->format('Y-m-d') : ''),
            'image' => $data['image'] ?? '',
            'image_alt' => $data['image_alt'] ?? '',
            'allergens' => $data['allergens'] ?? '',
            'fruit_enabled' => (bool) ($data['fruit_enabled'] ?? true),
            'fruit_days' => is_array($data['fruit_days'] ?? null) ? $data['fruit_days'] : [],
            'meals' => is_array($data['meals'] ?? null) ? $data['meals'] : [],
        ];
    }

    public static function menuTable(array $menu): array
    {
        $columns = [];
        foreach (self::MEALS as $key => $label) {
            $meal = $menu['meals'][$key] ?? [];
            $days = array_filter($meal['days'] ?? [], fn($text) => $text !== '');
            if (!empty($meal['enabled']) && $days) {
                $columns[$key] = ['label' => $label, 'days' => $days, 'time' => !empty($meal['show_time']) ? ($meal['time'] ?? '') : ''];
            }
        }
        $fruit = array_filter($menu['fruit_days'] ?? [], fn($text) => $text !== '');
        if (($menu['fruit_enabled'] ?? true) && $fruit) {
            $columns = array_intersect_key($columns, ['breakfast' => true])
                + ['fruit' => ['label' => 'Owoce', 'days' => $fruit, 'time' => '']] + $columns;
        }
        $rows = [];
        foreach (self::DAYS as $day => $name) {
            $row = array_map(fn($column) => $column['days'][$day] ?? '', $columns);
            if (array_filter($row, fn($text) => $text !== '')) { $rows[$name] = $row; }
        }
        return [$columns, $rows];
    }

    // A date written the Polish way, e.g. "16 listopada 2026". Other values come back unchanged.
    public static function dateLabel($value): string
    {
        $date = self::parseDate($value);
        if (!$date) {
            return is_string($value) ? $value : '';
        }
        $months = [1 => 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia'];
        return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
    }

    private static function parseDate($value): ?DateTimeImmutable
    {
        if (!is_string($value) || !preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $value)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value ? $date : null;
    }

    public static function validateMenu(array $input, array $current): array
    {
        $mode = $input['mode'] ?? '';
        if (!in_array($mode, ['table', 'image'], true)) {
            throw new InvalidArgumentException('Wybierz format jadłospisu.');
        }

        $from = $input['date_from'] ?? '';
        $to = $input['date_to'] ?? '';
        if ($from !== '' || $to !== '') {
            $start = self::parseDate($from);
            $end = self::parseDate($to);
            if (!$start || !$end || $end < $start) {
                throw new InvalidArgumentException('Wpisz poprawny zakres dat. Data końcowa musi być taka sama lub późniejsza niż początkowa.');
            }
        }

        $result = array_replace($current, ['mode' => $mode, 'date_from' => $from, 'date_to' => $to]);
        if ($mode === 'image') {
            return $result;
        }
        $result['allergens'] = self::menuText($input['allergens'] ?? '', 2000, 'Informacja o alergenach');
        if (!is_array($input['meals'] ?? [])) {
            throw new InvalidArgumentException('Nieprawidłowe dane posiłków.');
        }

        if (isset($input['fruit_enabled'])) {
            if (!in_array($input['fruit_enabled'], ['0', '1'], true)) {
                throw new InvalidArgumentException('Nieprawidłowe ustawienie widoczności owoców.');
            }
            $result['fruit_enabled'] = $input['fruit_enabled'] === '1';
        }
        if (isset($input['fruit_days'])) {
            if (!is_array($input['fruit_days'])) { throw new InvalidArgumentException('Nieprawidłowe dane owoców.'); }
            foreach (self::DAYS as $day => $name) {
                $result['fruit_days'][$day] = self::menuText($input['fruit_days'][$day] ?? '', 160, 'Owoce');
            }
        }

        foreach (self::MEALS as $key => $label) {
            $meal = $input['meals'][$key] ?? [];
            if (!is_array($meal)) {
                throw new InvalidArgumentException('Nieprawidłowe dane posiłku.');
            }
            $time = $meal['time'] ?? '';
            if (!is_string($time) || ($time !== '' && !preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D', $time))) {
                throw new InvalidArgumentException('Podaj poprawną godzinę dla posiłku „' . $label . '”.');
            }
            if (!is_array($meal['days'] ?? [])) {
                throw new InvalidArgumentException('Nieprawidłowe opisy posiłków.');
            }
            $days = [];
            foreach (self::DAYS as $day => $name) {
                $days[$day] = self::menuText($meal['days'][$day] ?? '', 1600, 'Opis posiłku');
            }
            $result['meals'][$key] = [
                'enabled' => ($meal['enabled'] ?? '') === '1',
                'show_time' => ($meal['show_time'] ?? '') === '1',
                'time' => $time,
                'days' => $days,
            ];
        }
        return $result;
    }

    private static function menuText($value, int $maxLength, string $label): string
    {
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException($label . ': wpisz maksymalnie ' . $maxLength . ' znaków.');
        }
        return trim($value);
    }
}
