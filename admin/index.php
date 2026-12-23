<?php
ini_set("display_errors", "0");
ini_set("log_errors", "1");
require_once dirname(__DIR__) . '/bootstrap.php';
require_once __DIR__ . '/CLASS/LegacyRequestGuard.class.php';
require_once dirname(__DIR__) . '/CLASS/CmsAuth.class.php';
LegacyRequestGuard::startSession();
CmsAuth::checkSession();

// These legacy controller values are used in numeric SQL predicates and paths.
// Reject arrays, punctuation and nonnumeric record IDs before loading a module.
foreach (['par1','par2','par3'] as $key) {
    if (isset($_GET[$key]) && (!is_string($_GET[$key]) || !preg_match('/^[a-zA-Z0-9_-]{1,160}$/D',$_GET[$key]))) {
        LegacyRequestGuard::fail(400,'Nieprawidłowy adres panelu.');
    }
}
if (isset($_GET['par3']) && !preg_match('/^[1-9][0-9]*$/D',$_GET['par3'])) { LegacyRequestGuard::fail(400,'Nieprawidłowy identyfikator.'); }

$controller = $_GET['par1'] ?? 'start';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $newAdminAction = !empty($_SESSION['logged_in']) && in_array($controller,['cms','start'],true) && !isset($_POST['logout']);
    $loginAction = empty($_SESSION['logged_in']) && !in_array($controller,['przypomnij-haslo','zmien-haslo'],true) && isset($_POST['sign_in']);
    // The new admin and login controllers have their own independently checked
    // CSRF tokens. All remaining legacy forms are protected here.
    if (!$newAdminAction && !$loginAction && !LegacyRequestGuard::validCsrf()) {
        LegacyRequestGuard::fail(403,'Sesja formularza wygasła. Odśwież stronę i spróbuj ponownie.');
    }
    if (!$newAdminAction && !$loginAction) { LegacyRequestGuard::validateLegacyFields(); }
}
ob_start([LegacyRequestGuard::class,'decorateForms']);
header('Content-Type: text/html; charset=utf-8');
set_include_path(get_include_path() . PATH_SEPARATOR . __DIR__.'/CLASS' . PATH_SEPARATOR . __DIR__.'/LIB');
spl_autoload_register(function ($className) {
    if (preg_match('/^[A-Za-z0-9_]+$/D',$className) && is_file(__DIR__.'/CLASS/'.$className.'.class.php')) {
        require_once __DIR__.'/CLASS/'.$className.'.class.php';
    }
});
require __DIR__.'/Smarty/Smarty.class.php';
$smarty = new Smarty();
$smarty->setTemplateDir(__DIR__.'/templates');
$smarty->setCompileDir(__DIR__.'/templates_c');
$smarty->setCacheDir(__DIR__.'/cache');
$smarty->setConfigDir(__DIR__.'/configs');
new MainPage($controller,$_GET['par2'] ?? false,$_GET['par3'] ?? false);
