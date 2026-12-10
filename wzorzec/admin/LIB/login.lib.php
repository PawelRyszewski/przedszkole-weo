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
        $stmt = DatabaseManager::getConnection()->prepare('SELECT password FROM users WHERE login=? LIMIT 1');
        $stmt->execute([$login]);
        $hash = $stmt->fetchColumn();
        if (!$hash || !password_verify($password,$hash)) {
            $smarty->assign('auth_error',true);
        } else {
            session_regenerate_id(true);
            $_SESSION['login']=$login;$_SESSION['logged_in']=true;
            unset($_SESSION['captcha'],$_SESSION['login_csrf']);
            header('Location: /admin/cms');exit;
        }
    }
}
$smarty->assign('login_csrf',$_SESSION['login_csrf']);
$smarty->display('login.tpl');
