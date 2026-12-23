<?php
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
$smarty = new Smarty();
$token = $_GET['par2'] ?? '';
$token = is_string($token) && preg_match('/\A[a-f0-9]{64}\z/i', $token) ? strtolower($token) : '';
$pdo = DatabaseManager::getConnection();
$digest = CmsAuth::tokenDigest($token);
$lookup = $pdo->prepare('SELECT id,login FROM users WHERE password_hash_link=? AND hash_expire>CURRENT_TIMESTAMP LIMIT 1');
$lookup->execute([$digest]);
$user = $token !== '' ? $lookup->fetch(PDO::FETCH_ASSOC) : false;
$userId = $user ? $user['id'] : false;
$error = '';
$done = false;
if (isset($_POST['new_password']) && $userId) {
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['password_confirmation'] ?? '';
    if (!is_string($password) || !is_string($confirmation) || mb_strlen($password) < 12 || mb_strlen($password) > 64 || strlen($password) > 72) {
        $error = 'Użyj hasła o długości od 12 do 64 znaków. Jeśli zawiera dużo znaków specjalnych lub spoza alfabetu łacińskiego, wybierz krótsze hasło.';
    } elseif (!hash_equals($password, $confirmation)) {
        $error = 'Wpisane hasła muszą być takie same.';
    } else {
        // Updating the password and consuming the token must be one atomic action.
        $update = $pdo->prepare('UPDATE users SET password=?,password_hash_link=NULL,hash_expire=NULL WHERE id=? AND password_hash_link=? AND hash_expire>CURRENT_TIMESTAMP');
        $update->execute([password_hash($password, PASSWORD_DEFAULT), $userId, $digest]);
        $done = $update->rowCount() === 1;
        $userId = false;
        if ($done) {
            session_regenerate_id(true);
            CmsAuth::forgetMistakes($user['login']);
        }
    }
}
$smarty->assign('isUser', (bool) $userId);
$smarty->assign('reset_error', $error);
$smarty->assign('reset_done', $done);
$smarty->display('zmien-haslo.tpl');
