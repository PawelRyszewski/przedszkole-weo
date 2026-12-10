<?php if (KubusHome::enabled($settings, 'hero')): ?>
    <?php require __DIR__ . '/hero.php' ?>
<?php else: ?>
    <div class="wrap home-heading"><h1><?= e($settings['brand_name']) ?></h1></div>
<?php endif ?>

<?php
$showPrimary = KubusHome::enabled($settings, 'links') || KubusHome::enabled($settings, 'about') || KubusHome::enabled($settings, 'news');
$showMeal = KubusHome::enabled($settings, 'meal');
?>
<?php if ($showPrimary || $showMeal): ?>
<section class="sec sec--main-content" id="main-content">
<div class="wrap sec__content">
    <div class="main-grid">
        <?php if ($showPrimary): ?>
        <div class="main-primary">
            <?php if (KubusHome::enabled($settings, 'links')) require __DIR__ . '/quick.php'; ?>
            <?php if (KubusHome::enabled($settings, 'about') || KubusHome::enabled($settings, 'news')): ?>
                <div class="information-grid">
                    <?php if (KubusHome::enabled($settings, 'about')) require __DIR__ . '/about.php'; ?>
                    <?php if (KubusHome::enabled($settings, 'news')) require __DIR__ . '/news.php'; ?>
                </div>
            <?php endif ?>
        </div>
        <?php endif ?>
        <?php if ($showMeal) require __DIR__ . '/meal-card.php'; ?>
    </div>
</div>
</section>
<?php endif ?>

<?php if (KubusHome::enabled($settings, 'announcements')) require __DIR__ . '/notices.php'; ?>
