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
<link rel="stylesheet" href="/utils/css/<?= $stylesheet ?>.css?v=<?= $stylesheet === 'site' ? '5' : ($stylesheet === 'style' ? '3' : '1') ?>">
<?php endforeach ?>
<script defer src="/utils/js/main.js?v=2"></script>
<script defer src="/utils/js/wow.js?v=1"></script>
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
