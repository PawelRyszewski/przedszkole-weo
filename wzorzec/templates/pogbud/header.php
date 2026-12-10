<!doctype html>
<html lang="<?= $this->e($this->lang) ?>">
<head>
<meta charset="utf-8">
<script>document.documentElement.classList.add("js")</script>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $this->e($this->title()) ?></title>
<meta name="description" content="<?= $this->e($this->description()) ?>">
<meta name="robots" content="<?= ($this->route === '404' || !empty($this->page['is_hide']) || ($this->settings['site_ready'] ?? '0') !== '1') ? 'noindex,follow' : 'index,follow' ?>">
<link rel="ard" href="/ai-catalog.json" type="application/json">
<link rel="ai-catalog" href="/ai-catalog.json" type="application/json">
<?php if ($this->canonical()): ?><link rel="canonical" href="<?= $this->e($this->canonical()) ?>"><?php endif ?>
<meta property="og:title" content="<?= $this->e($this->title()) ?>">
<meta property="og:description" content="<?= $this->e($this->description()) ?>">
<meta property="og:site_name" content="Pogotowie Budowlane">
<meta property="og:locale" content="pl_PL">
<?php if ($this->canonical()): ?><meta property="og:url" content="<?= $this->e($this->canonical()) ?>"><?php endif ?>
<?php $ogImage = CmsContent::image($this->route === 'home' ? $this->setting('hero_background') : ($this->page['img'] ?? ''), ''); if ($ogImage && str_starts_with($this->canonical(), 'http')): ?><meta property="og:image" content="<?= $this->e($this->siteBase() . $ogImage) ?>"><?php endif ?>
<meta property="og:type" content="<?= str_contains($this->page['content'] ?? '', 'seo-article') ? 'article' : 'website' ?>">
<?php foreach($this->schemas() as $schema): ?><script type="application/ld+json"><?= json_encode($schema,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR) ?></script><?php endforeach ?>
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/utils/images/brand.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/utils/images/apple-touch-icon.png">
<meta name="theme-color" content="#c32932">
<link rel="stylesheet" href="/utils/css/pogotowie.css?v=20261110">
<link rel="stylesheet" href="/utils/css/cms.css?v=20261208-mailto">
<script src="/utils/js/pogotowie.js?v=20261110" defer></script>
<script src="/utils/js/cms.js?v=20261208-mailto" defer></script>
<?php if ($this->route === 'home'): ?><link rel="stylesheet" href="/utils/css/home.css?v=20261113-intake"><script src="/utils/js/home.js?v=20261113-intake" defer></script><?php endif ?>
<?php if ($this->contactForm && !$this->usesIntake()): ?><link rel="stylesheet" href="/utils/css/contact.css?v=20261112"><?php endif ?>
<?php if ($this->expandedSubpage()): ?><link rel="stylesheet" href="/utils/css/subpages.css?v=20261113-intake"><script src="/utils/js/subpages.js?v=20261112" defer></script><?php endif ?>
<?php if ($this->usesIntake()): ?><link rel="stylesheet" href="/utils/css/intake.css?v=20261113-sending"><script src="/utils/js/intake.js?v=20261113-sending" defer></script><?php endif ?>
<?php if ($this->contactForm): ?><script src="/utils/js/contact.js?v=20261113-sending" defer></script><?php endif ?>
</head>
<body style="margin:0">
<div class="pb-site" id="start">
<a class="skip" href="#tresc">Przejdź do treści</a>
<header class="header"><div class="wrap head">
<a class="brand" href="/" aria-label="Pogotowie Budowlane, początek strony"><svg viewBox="0 0 44 44" aria-hidden="true"><rect width="44" height="44" rx="8" fill="var(--brick)"/><path d="M9 22 22 11l13 11v12H9zM22 21v10m-5-5h10" fill="none" stroke="#fffdf6" stroke-width="2.7" stroke-linejoin="round"/></svg><span>POGOTOWIE<br>BUDOWLANE</span></a>
<button class="menu-toggle" aria-expanded="true" aria-controls="site-nav" type="button">Menu</button>
<nav id="site-nav" class="site-nav" aria-label="Menu główne"><?php $this->navigation($this->menuTree('main'), 'main-nav'); ?></nav>
<?php if ($this->telephone()): ?><a class="btn urgent header-phone" href="tel:<?= $this->e($this->telephone()) ?>"><?= $this->icon('phone') ?><span><span class="phone-label">Zadzwoń</span><strong class="phone-number"><?= $this->e($this->settings['phone']) ?></strong></span></a>
<?php else: ?><a class="btn urgent header-phone header-cta" href="/#zgloszenie"><?= $this->icon('mail') ?><span><span class="phone-label">Awaria lub remont</span><strong class="phone-number">Wyślij zgłoszenie</strong></span></a><?php endif ?>
</div></header>
<main id="tresc">
