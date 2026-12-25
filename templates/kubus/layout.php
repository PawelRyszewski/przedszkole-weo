<?php
require_once dirname(__DIR__, 2) . '/CLASS/CmsContactLinks.class.php';
require_once dirname(__DIR__, 2) . '/CLASS/KubusContact.class.php';
require_once dirname(__DIR__, 2) . '/CLASS/KubusContactReferences.class.php';
$contacts = new KubusContactReferences($settings);
$links = new CmsContactLinks($settings);
$openingHours = KubusContact::openingHours($settings);
$contactText = static fn(string $text) => $links->protectHtml(e($contacts->text($text)));
$title = $links->description($contacts->text($title));
$description = $links->description($contacts->text($description));
$aboutPage = $canonicalPath === '/przedszkole';
$offerPage = rtrim($canonicalPath, '/') === '/oferta-edukacyjna';
$contactPage = rtrim($canonicalPath, '/') === '/kontakt';
if ($page && !$home) {
    $page['content'] = CmsContent::pdfLinks($page['content'] ?? '');
}
$scheduleKey = $routinePage ? $routineKey
    : ($canonicalPath === KubusResources::SCHEDULES['activity-plan']['url'] ? 'activity-plan' : null);
$schedule = $routinePage ? $routine : ($scheduleKey ? KubusResources::schedule($settings, $scheduleKey) : null);
$showSchedule = $schedule && KubusResources::scheduleVisible($scheduleKey, $schedule);
$brandName = $settings['brand_name'] ?? 'Przedszkole Publiczne Kubuś Puchatek';
$brandCity = preg_match('/\b\d{2}-\d{3}\s+([^\r\n,]+)/u', $settings['address'] ?? '', $city) ? trim($city[1]) : '';
$brandCategory = str_ends_with($brandName, ' Kubuś Puchatek') ? substr($brandName, 0, -strlen(' Kubuś Puchatek')) : '';
$illustratedSection = match (rtrim($canonicalPath, '/')) {
    '/aktualnosci' => ['theme' => 'parents', 'base' => '/utils/images/sekcje/dla-rodzicow', 'alt' => 'Otwarty planer i drewniane zabawki na stole'],
    '/galeria' => ['theme' => 'gallery', 'base' => '/utils/images/sekcje/galeria', 'alt' => 'Odbitki ze zdjęciami prac plastycznych i kolorowe kredki'],
    '/filmy' => ['theme' => 'films', 'base' => '/utils/images/sekcje/filmy', 'alt' => 'Drewniana kamera na statywie i klaps filmowy na stoliku z kredkami'],
    '/dokumenty' => ['theme' => 'documents', 'base' => '/utils/images/sekcje/dokumenty', 'alt' => 'Kartki spięte na teczce i żółty ołówek'],
    '/kadra-pedagogiczna/kadra-pedagogiczna' => ['theme' => 'staff', 'base' => '/utils/images/sekcje/kadra', 'alt' => 'Drewniane figurki, książki i dzwonek na stole w sali przedszkolnej'],
    '/kronika' => ['theme' => 'chronicle', 'base' => '/utils/images/sekcje/kronika', 'alt' => 'Otwarty album z rysunkami dzieci i suszonymi liśćmi'],
    '/orkiestra-kubusia-puchatka' => ['theme' => 'orchestra', 'base' => '/utils/images/sekcje/orkiestra', 'alt' => 'Bębenek, cymbałki, tamburyn i marakasy w kąciku muzycznym'],
    default => null,
};
if ($contactPage) {
    $contactCopy = KubusContact::content($page['content'], $settings);
    $contactCopy['html'] = $links->protectHtml($contacts->html($contactCopy['html']));
} elseif ($page && !$home) {
    $page['content'] = $links->protectHtml($contacts->html($page['content']));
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
$albumPage = str_starts_with($canonicalPath, '/galeria/');
$hero = $home ? '' : CmsContent::image($page['img'] ?? '');
// Album covers are generated from the photos, so keep the album's duplicate check.
if ($albumPage && $hero !== '' && (isset($galleryImages[$hero]) || str_contains($page['content'], 'src="' . $hero . '"'))) {
    $hero = '';
}
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script nonce="<?= e(CmsSecurityHeaders::nonce()) ?>">document.documentElement.classList.add("js")</script>
<title><?= e($title) ?></title>
<?php if ($description !== ''): ?><meta name="description" content="<?= e($description) ?>"><?php endif ?>
<?php if ($canonicalPath): ?><link rel="canonical" href="<?= e($base . $canonicalPath . ($pageNumber > 1 ? '?strona=' . $pageNumber : '')) ?>"><?php endif ?>
<?php if (!$indexable): ?><meta name="robots" content="noindex,follow"><?php endif ?>
<link rel="icon" href="/utils/images/favicon.svg" type="image/svg+xml">
<?php foreach (['base','layers','style','wow','site'] as $stylesheet): ?>
<link rel="stylesheet" href="/utils/css/<?= $stylesheet ?>.css?v=<?= $stylesheet === 'site' ? '20' : ($stylesheet === 'style' ? '7' : '1') ?>">
<?php endforeach ?>
<?php if ($home): ?><link rel="stylesheet" href="/utils/css/notice-date.css?v=1"><?php endif ?>
<?php if ($home || $aboutPage || $showSchedule): ?><link rel="stylesheet" href="/utils/css/parent-resources.css?v=5"><?php endif ?>
<script defer src="/utils/js/main.js?v=5"></script>
<script defer src="/utils/js/wow.js?v=1"></script>
<?php if (($mealPage || ($home && KubusHome::enabled($settings, 'meal'))) && $menu['mode'] === 'table'): ?>
<link rel="stylesheet" href="/utils/css/meal-week.css?v=1">
<?php endif ?>
<?php if ($offerPage || $contactPage || $illustratedSection || ($hero !== '' && !$albumPage)): ?><link rel="stylesheet" href="/utils/css/family-pages.css?v=10"><?php endif ?>
<?php if ($contactPage && $contactCopy['routeDestination'] !== ''): ?><script defer src="/utils/js/contact-route.js?v=1"></script><?php endif ?>
<?php if ($aboutPage): ?><link rel="stylesheet" href="/utils/css/about-page.css?v=3"><?php endif ?>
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
} elseif (!empty($routinePage)) {
    require __DIR__ . '/routine-page.php';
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
