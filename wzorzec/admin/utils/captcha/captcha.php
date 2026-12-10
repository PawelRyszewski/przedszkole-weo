<?php
require_once __DIR__.'/../../CLASS/LegacyRequestGuard.class.php';
LegacyRequestGuard::startSession();
require_once dirname(__DIR__, 3) . '/CLASS/CmsCaptcha.class.php';
CmsCaptcha::image('captcha');
