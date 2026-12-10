<?php
require_once dirname(__DIR__,2).'/CLASS/CmsAdmin.class.php';
date_default_timezone_set('Europe/Warsaw');
(new CmsAdmin())->render();
