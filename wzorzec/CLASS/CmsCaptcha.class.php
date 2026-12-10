<?php
/** The same image challenge for admin login and contact, with separate session keys. */
class CmsCaptcha
{
    public static function image(string $key): void
    {
        header('Cache-Control: no-store, private');
        header('X-Content-Type-Options: nosniff');
        $image = imagecreatefromjpeg(dirname(__DIR__) . '/admin/utils/captcha/captcha.jpg');
        if (!$image) { http_response_code(503); return; }
        $alphabet = '123456789abcdefghijklmnpqrstuvwxyz';
        $answer = $decoy = '';
        for ($i = 0; $i < 4; $i++) {
            $answer .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            $decoy .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        $_SESSION[$key] = $answer;
        $_SESSION[$key . '_created_at'] = time();
        imageString($image, 5, 2, 2, implode(' ', str_split($answer)) . ' ', imageColorAllocate($image, 0, 0, 0));
        imageString($image, 5, 2, 2, ' ' . implode(' ', str_split($decoy)), imageColorAllocate($image, 255, 0, 0));
        header('Content-Type: image/jpeg');
        imagejpeg($image, null, 100);
        imagedestroy($image);
    }

    public static function consume(string $key, $value): bool
    {
        $answer = $_SESSION[$key] ?? null;
        $created = $_SESSION[$key . '_created_at'] ?? 0;
        unset($_SESSION[$key], $_SESSION[$key . '_created_at']);
        return is_string($value) && is_string($answer) && $created > 0 && time() - $created <= 300
            && hash_equals($answer, strtolower(trim($value)));
    }
}
