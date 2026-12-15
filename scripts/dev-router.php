<?php

// Router for local PHP development. Apache uses the checked-in .htaccess files.
$path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
$decodedPath = rawurldecode($path);
$root = dirname(__DIR__);
$asset = realpath($root . $decodedPath);
$allowedStatic = preg_match('~^/(?:utils/(?:css|js|images|vendor)/|uploads/|admin/utils/(?:tinymice|vendor)/|admin/utils/(?:(?:panel|meal-export)\.(?:css|js)|library\.css)$|robots\.txt$)~D', $decodedPath);
if ($asset && is_file($asset) && str_starts_with($asset, $root . '/') && $allowedStatic
    && !preg_match('~^/uploads/dokumenty-panelu(?:/|$)~i', $decodedPath)
    && !preg_match('~(?:^|/)\.|\.(?:php[0-9]?|phtml|phar|cgi|pl|sh)(?:\.|$)~i', $decodedPath)) {
    return false;
}
if ($path === '/admin/utils/captcha/captcha.php') {
    require $root . $path;
    return true;
}
if (preg_match('~^/admin(?:/(cms|przypomnij-haslo|zmien-haslo|index\.php)?)?(?:/([a-f0-9]{64}))?$~D', $path, $match)) {
    $_GET['par1'] = isset($match[1]) && $match[1] !== 'index.php' ? $match[1] : 'start';
    if ($_GET['par1'] === 'zmien-haslo' && isset($match[2])) {
        $_GET['par2'] = $match[2];
    }
    chdir($root . '/admin');
    require $root . '/admin/index.php';
    return true;
}
if (preg_match('~^/(?:CLASS|database|docs|templates|scripts|phpmailer|wzorzec|szablon|stopka|tests|uploads/dokumenty-panelu)(?:/|$)|(?:^|/)\.|^/admin/|^/(?:env(?:\.example)?|bootstrap)\.php$~iD', $decodedPath)) {
    $_SERVER['REDIRECT_STATUS'] = '403';
}
require $root . '/index.php';
