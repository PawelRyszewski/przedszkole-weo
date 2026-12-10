<?php
ini_set("display_errors", "0");
ini_set("log_errors", "1");
require_once __DIR__ . '/env.php';
require_once __DIR__ . '/CLASS/DatabaseManager.class.php';
require_once __DIR__ . '/CLASS/GalleryPagination.class.php';
require_once __DIR__ . '/CLASS/CmsContent.class.php';
require_once __DIR__ . '/CLASS/CmsSite.class.php';
require_once __DIR__ . '/CLASS/PogbudSite.class.php';
date_default_timezone_set('Europe/Warsaw');
try {
    (new PogbudSite())->render();
} catch (Throwable $error) {
    error_log('PogBud request failed: ' . $error->getMessage());
    http_response_code(503);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Strona jest chwilowo niedostępna. Spróbuj ponownie później.';
}
