<?php if (KubusHome::enabled($settings, 'hero')): ?>
    <?php require __DIR__ . '/hero.php' ?>
<?php else: ?>
    <div class="wrap home-heading"><h1><?= e($brandName) ?></h1></div>
<?php endif ?>

<?php
$showLinks = KubusHome::enabled($settings, 'links');
$showMeal = KubusHome::enabled($settings, 'meal');
$showAbout = KubusHome::enabled($settings, 'about');
$showNews = KubusHome::enabled($settings, 'news');
?>
<div class="home-sections" id="main-content">
    <?php if ($showLinks || $showMeal): ?>
        <nav class="wrap quick-links" aria-label="Najważniejsze skróty">
            <?php if ($showLinks) require __DIR__ . '/quick.php'; ?>
            <?php if ($showMeal) require __DIR__ . '/meal-card.php'; ?>
        </nav>
    <?php endif ?>

    <?php require __DIR__ . '/parent-resources.php'; ?>

    <?php if (KubusHome::enabled($settings, 'announcements')) require __DIR__ . '/notices.php'; ?>

    <?php if ($showAbout || $showNews): ?>
        <div class="wrap information-grid">
            <?php if ($showAbout) require __DIR__ . '/about.php'; ?>
            <?php if ($showNews) require __DIR__ . '/news.php'; ?>
        </div>
    <?php endif ?>
</div>

<?php if ($showMeal) require __DIR__ . '/meal-dialog.php'; ?>
