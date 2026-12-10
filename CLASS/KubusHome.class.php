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

    public static function enabled(array $settings, string $key): bool
    {
        return ($settings['home_' . $key] ?? '1') === '1';
    }

    public static function notices(): array
    {
        return CmsContent::query('SELECT * FROM home_notices ORDER BY sort_order,id');
    }

    public static function menuData(array $settings): array
    {
        $data = json_decode($settings['weekly_menu'] ?? '', true);
        return is_array($data) ? $data : [];
    }

    public static function validateMenu(array $input): array
    {
        $result = ['week' => '', 'meals' => []];
        $week = $input['week'] ?? '';
        if (!is_string($week)) {
            throw new InvalidArgumentException('Podaj datę poniedziałku.');
        }
        if ($week !== '') {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $week);
            if (!$date || $date->format('Y-m-d') !== $week || $date->format('N') !== '1') {
                throw new InvalidArgumentException('Wybierz poniedziałek rozpoczynający tydzień.');
            }
            $result['week'] = $week;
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
            $days = [];
            foreach (self::DAYS as $day => $name) {
                $value = $meal['days'][$day] ?? '';
                if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > 1600) {
                    throw new InvalidArgumentException('Opis posiłku może mieć maksymalnie 1600 znaków.');
                }
                $days[$day] = trim($value);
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
}
