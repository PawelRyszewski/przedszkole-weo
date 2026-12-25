<?php

ini_set('display_errors', '0');
date_default_timezone_set('Europe/Warsaw');

if (is_file(__DIR__ . '/env.php')) {
    require __DIR__ . '/env.php';
}

require_once __DIR__ . '/CLASS/CmsSecurityHeaders.class.php';
require_once __DIR__ . '/CLASS/DatabaseManager.class.php';
require_once __DIR__ . '/CLASS/CmsContent.class.php';
require_once __DIR__ . '/CLASS/CmsSite.class.php';
require_once __DIR__ . '/CLASS/KubusHome.class.php';
require_once __DIR__ . '/CLASS/KubusResources.class.php';
require_once __DIR__ . '/CLASS/CmsPageStats.class.php';
require_once __DIR__ . '/CLASS/CmsPageImages.class.php';
