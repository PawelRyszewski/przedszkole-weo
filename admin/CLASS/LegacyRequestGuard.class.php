<?php

/** Session, CSRF and input guards shared by the admin entry point. */
class LegacyRequestGuard
{
    public static function startSession()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.gc_maxlifetime', '14400');
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
            // The __Host- prefix needs Secure, path / and no domain, so use it only over HTTPS;
            // plain HTTP (local development) keeps the default name.
            if ($secure) {
                session_name('__Host-weoadmin');
            }
            session_set_cookie_params(['lifetime'=>14400,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
            session_start();
        }
        require_once dirname(__DIR__, 2) . '/CLASS/CmsSecurityHeaders.class.php';
        CmsSecurityHeaders::send();
        header('Cache-Control: no-store, private');
        $_SESSION['legacy_csrf'] = $_SESSION['legacy_csrf'] ?? bin2hex(random_bytes(32));
    }

    public static function validCsrf()
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['legacy_csrf'] ?? '';
        return is_string($token) && isset($_SESSION['legacy_csrf']) && hash_equals($_SESSION['legacy_csrf'], $token);
    }

    public static function fail($status, $message)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error'=>$message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function positiveInt($value)
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) { self::fail(422, 'Nieprawidłowy identyfikator.'); }
        return $id;
    }

    public static function validateLegacyFields()
    {
        foreach (['id_gallery','id_page','img_id'] as $key) {
            if (isset($_POST[$key])) { self::positiveInt($_POST[$key]); }
        }
        if (isset($_POST['images_to_delete']) && (!is_string($_POST['images_to_delete']) || !preg_match('/^[1-9][0-9]*(?:,[1-9][0-9]*)*$/D', $_POST['images_to_delete']) || strlen($_POST['images_to_delete']) > 50000)) {
            self::fail(422, 'Wybierz poprawne zdjęcia do usunięcia.');
        }
        foreach ($_POST as $key => $value) {
            if (preg_match('/^img_name(?:_[0-9]+)?$/D',(string)$key) && (!is_string($value) || str_contains($value,'..') || !preg_match('~^(?:(?:media|pretzel)/)?[^/\\\\]*$~D',$value))) {
                self::fail(422, 'Nieprawidłowa nazwa zdjęcia.');
            }
            if (preg_match('/^img_ext(?:_[0-9]+)?$/D',(string)$key) && (!is_string($value) || !in_array(strtolower($value),['jpg','jpeg','png','gif','webp'],true))) {
                self::fail(422, 'Nieprawidłowy format zdjęcia.');
            }
        }
    }

    public static function decorateForms($html)
    {
        $token = htmlspecialchars($_SESSION['legacy_csrf'], ENT_QUOTES, 'UTF-8');
        $html = preg_replace_callback('~<form\b[^>]*\bmethod\s*=\s*(?:"post"|\'post\'|post)(?=[\s>])[^>]*>~i', function ($match) use ($token) {
            return $match[0].'<input type="hidden" name="legacy_csrf" value="'.$token.'">';
        }, $html);
        // The token is also published for scripts that post without a form.
        $script = '<meta name="legacy-csrf" content="'.$token.'">';
        return preg_replace('~</head>~i', $script.'</head>', $html, 1);
    }
}
