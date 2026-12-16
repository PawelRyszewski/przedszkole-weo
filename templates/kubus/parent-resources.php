<?php
$resourceLinks = [];
$scheduleDialogs = [];
foreach (['activity-plan', ...KubusResources::routineKeys($settings)] as $key) {
    $type = KubusResources::scheduleType($key);
    $data = KubusResources::schedule($settings, $key);
    if (KubusResources::scheduleVisible($key, $data) && ($key !== 'activity-plan' || CmsSite::find($type['url']))) {
        $label = KubusResources::buttonLabel($key, $data);
        $dialogId = $key . '-dialog';
        $scheduleDialogs[$key] = $data;
        $resourceLinks[] = [$label, $key === 'activity-plan' ? 'calendar-days' : 'info', $type['url'], $dialogId];
    }
}
?>
<?php if ($showLinks || $showMeal || $resourceLinks): ?>
<div class="home-shortcuts">
    <?php if ($showLinks || $showMeal): ?>
        <nav class="wrap quick-links" aria-label="Najważniejsze skróty">
            <?php if ($showLinks) require __DIR__ . '/quick.php'; ?>
            <?php if ($showMeal) require __DIR__ . '/meal-card.php'; ?>
        </nav>
    <?php endif ?>
    <?php if ($resourceLinks): ?>
        <nav class="wrap resource-links" aria-label="Materiały dla rodziców">
            <?php foreach ($resourceLinks as [$label, $icon, $url, $dialogId]): ?>
                <a class="resource-link" href="<?= e($url) ?>" data-dialog="<?= e($dialogId) ?>">
                    <img src="/utils/vendor/lucide/<?= e($icon) ?>.svg" width="24" height="24" alt="">
                    <span><?= e($label) ?></span>
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
                </a>
            <?php endforeach ?>
        </nav>
    <?php endif ?>
</div>
<?php endif ?>
