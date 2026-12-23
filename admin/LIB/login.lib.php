<?php
$smarty = new Smarty();
$_SESSION['login_csrf'] = $_SESSION['login_csrf'] ?? bin2hex(random_bytes(32));
if (isset($_POST['sign_in'])) {
    $captcha = $_POST['captcha'] ?? '';
    $csrf = $_POST['login_csrf'] ?? '';
    $captchaAnswer = $_SESSION['captcha'] ?? null;
    $captchaFresh = isset($_SESSION['captcha_created_at']) && time() - $_SESSION['captcha_created_at'] <= 300;
    unset($_SESSION['captcha'], $_SESSION['captcha_created_at']);
    if (!is_string($captcha) || !is_string($captchaAnswer) || !$captchaFresh || !is_string($csrf) || !hash_equals($_SESSION['login_csrf'],$csrf) || !hash_equals($captchaAnswer,$captcha)) {
        $smarty->assign('captcha_error', true);
    } else {
        $login = is_string($_POST['login'] ?? null) ? $_POST['login'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $wait = CmsAuth::signIn($login, $password);
        if ($wait === 0) {
            unset($_SESSION['login_csrf']);
            header('Location: /admin/cms');exit;
        }
        if ($wait === null) {
            $smarty->assign('auth_error',true);
        } else {
            http_response_code(429);
            header('Retry-After: ' . $wait);
            $smarty->assign('login_wait', CmsAuth::waitText($wait));
        }
    }
}
$smarty->assign('login_csrf',$_SESSION['login_csrf']);
$smarty->display('login.tpl');
