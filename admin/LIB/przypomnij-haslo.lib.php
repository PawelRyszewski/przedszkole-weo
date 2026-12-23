<?php
require_once dirname(__DIR__) . '/utils/php/sendMailRestartPassword.php';
$smarty = new Smarty();
$config = cmsPasswordResetMailConfig();
$error = '';
$notice = $_SESSION['password_reset_notice'] ?? '';
unset($_SESSION['password_reset_notice']);
if (isset($_POST['new_password'])) {
    if (!$config) {
        $error = 'Automatyczne odzyskiwanie dostępu jest obecnie niedostępne. Skontaktuj się z administratorem serwisu.';
    } elseif (($_SESSION['password_reset_requested_at'] ?? 0) > time() - 60) {
        $error = 'Odczekaj minutę przed wysłaniem kolejnej prośby.';
    } else {
        $login = $_POST['login'] ?? '';
        if (!is_string($login) || strlen($login) > 255 || !filter_var(trim($login), FILTER_VALIDATE_EMAIL)) {
            $error = 'Podaj poprawny adres e-mail konta.';
        } elseif ($wait = CmsAuth::resetWait()) {
            http_response_code(429);
            header('Retry-After: ' . $wait);
            $error = 'Za dużo próśb o zmianę hasła. Spróbuj ponownie za ' . CmsAuth::waitText($wait) . '.';
        } else {
            $_SESSION['password_reset_requested_at'] = time();
            $pdo = DatabaseManager::getConnection();
            $lookup = $pdo->prepare('SELECT id,login FROM users WHERE login=? LIMIT 1');
            $lookup->execute([trim($login)]);
            $user = $lookup->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                // Do not invalidate a still-active link when another request arrives.
                $update = $pdo->prepare('UPDATE users SET password_hash_link=?,hash_expire=DATE_ADD(CURRENT_TIMESTAMP,INTERVAL 20 MINUTE) WHERE id=? AND (hash_expire IS NULL OR hash_expire<CURRENT_TIMESTAMP)');
                $update->execute([CmsAuth::tokenDigest($token), $user['id']]);
                if ($update->rowCount() && !cmsSendPasswordResetMail($user['login'], $token, $config)) {
                    $clear = $pdo->prepare('UPDATE users SET password_hash_link=NULL,hash_expire=NULL WHERE id=? AND password_hash_link=?');
                    $clear->execute([$user['id'], CmsAuth::tokenDigest($token)]);
                }
            }
            if ($error === '') {
                $_SESSION['password_reset_notice'] = 'Jeśli podany adres należy do konta i dostarczenie wiadomości jest możliwe, otrzymasz instrukcje. Link jest ważny przez 20 minut; kolejna prośba nie unieważnia poprzedniego. Jeżeli wiadomość nie dociera, skontaktuj się z administratorem serwisu.';
                header('Location: /admin/przypomnij-haslo');
                exit;
            }
        }
    }
}
$smarty->assign('recovery_available', $config !== null);
$smarty->assign('recovery_error', $error);
$smarty->assign('recovery_notice', is_string($notice) ? $notice : '');
$smarty->display('przypomnij-haslo.tpl');
