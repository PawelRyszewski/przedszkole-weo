<?php
$aboutPage = $canonicalPath === '/przedszkole';
$offerPage = rtrim($canonicalPath, '/') === '/oferta-edukacyjna';
$contactPage = rtrim($canonicalPath, '/') === '/kontakt';
if ($contactPage) {
    require_once dirname(__DIR__, 2) . '/CLASS/KubusContact.class.php';
    $contactCopy = KubusContact::content($page['content'], $settings);
}
if ($offerPage) {
    require_once dirname(__DIR__, 2) . '/CLASS/KubusOffer.class.php';
    $offerCopy = KubusOffer::content($page['content'], empty($page['content_short']));
    $offerHasProgram = $offerCopy['topics'] || trim($offerCopy['html']) !== '';
}
if ($aboutPage) {
    require_once dirname(__DIR__, 2) . '/CLASS/KubusAbout.class.php';
    $aboutCopy = KubusAbout::content($page['content'], empty($page['content_short']));
}
$galleryImages = $page && !$home && !$mealPage && $pageNumber === 1 ? CmsPageImages::gallery($page['content']) : [];
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add("js")</script>
<title><?= e($title) ?></title>
<?php if ($description !== ''): ?><meta name="description" content="<?= e($description) ?>"><?php endif ?>
<?php if ($canonicalPath): ?><link rel="canonical" href="<?= e($base . $canonicalPath . ($pageNumber > 1 ? '?strona=' . $pageNumber : '')) ?>"><?php endif ?>
<?php if (!$indexable): ?><meta name="robots" content="noindex,follow"><?php endif ?>
<link rel="icon" href="/utils/images/favicon.svg" type="image/svg+xml">
<?php foreach (['base','layers','style','wow','site'] as $stylesheet): ?>
<link rel="stylesheet" href="/utils/css/<?= $stylesheet ?>.css?v=<?= $stylesheet === 'site' ? '10' : ($stylesheet === 'style' ? '3' : '1') ?>">
<?php endforeach ?>
<script defer src="/utils/js/main.js?v=3"></script>
<script defer src="/utils/js/wow.js?v=1"></script>
<?php if (($mealPage || ($home && KubusHome::enabled($settings, 'meal'))) && $menu['mode'] === 'table'): ?>
<link rel="stylesheet" href="/utils/css/meal-week.css?v=1">
<?php endif ?>
<?php if ($offerPage || $contactPage): ?><link rel="stylesheet" href="/utils/css/family-pages.css?v=3"><?php endif ?>
<?php if ($contactPage && $contactCopy['routeDestination'] !== ''): ?><script defer src="/utils/js/contact-route.js?v=1"></script><?php endif ?>
<?php if ($aboutPage): ?><link rel="stylesheet" href="/utils/css/about-page.css?v=1"><?php endif ?>
<?php if ($galleryImages): ?>
<link rel="stylesheet" href="/utils/vendor/photoswipe/photoswipe.css?v=5.4.4">
<script type="module" src="/utils/js/photo-gallery.js?v=1"></script>
<?php endif ?>
</head>
<body>
<a class="skip-link" href="#main">Przejdź do treści</a>
<?php require __DIR__ . '/header.php' ?>
<main id="main" tabindex="-1">
<?php
if ($home) {
    require __DIR__ . '/home.php';
} elseif ($page || $mealPage) {
    require __DIR__ . '/page.php';
} else {
    require __DIR__ . '/not-found.php';
}
?>
</main>
<?php require __DIR__ . '/footer.php' ?>
</body>
</html>
