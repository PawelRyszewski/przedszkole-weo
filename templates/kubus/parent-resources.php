<?php
$resourceLinks = [];
foreach (KubusResources::PROCEDURES as $slug => [$label, $icon]) {
    $procedure = KubusResources::procedure($settings, $slug);
    if ($procedure['visible'] && KubusResources::filePath($slug, $procedure['file']) !== '') {
        $resourceLinks[] = [
            $label, $icon, KubusResources::fileUrl($slug), strtoupper(KubusResources::fileExtension($procedure['file'])),
        ];
    }
}
foreach (KubusResources::SCHEDULES as $key => $type) {
    $data = KubusResources::schedule($settings, $key);
    if (KubusResources::scheduleVisible($key, $data) && ($key !== 'activity-plan' || CmsSite::find($type['url']))) {
        $label = $key === 'activity-plan' ? KubusResources::scheduleTitle($key, $data) : 'Rozkład dnia ' . KubusResources::ROUTINE_AGE;
        $resourceLinks[] = [$label, $key === 'activity-plan' ? 'calendar-days' : 'info', $type['url'], ''];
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
        <nav class="wrap resource-links resource-links--<?= count($resourceLinks) ?>" aria-label="Materiały dla rodziców">
            <?php foreach ($resourceLinks as [$label, $icon, $url, $format]): ?>
                <a class="resource-link" href="<?= e($url) ?>">
                    <img src="/utils/vendor/lucide/<?= e($icon) ?>.svg" width="24" height="24" alt="">
                    <span><?= e($label) ?><?php if ($format !== ''): ?><small><?= e($format) ?></small><?php endif ?></span>
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
                </a>
            <?php endforeach ?>
        </nav>
    <?php endif ?>
</div>
<?php endif ?>
