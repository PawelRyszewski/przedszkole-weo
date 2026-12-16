<?php
$type = KubusResources::scheduleType($scheduleKey);
$scheduleTitle = KubusResources::scheduleTitle($scheduleKey, $schedule);
$scheduleSubtitle = $schedule['subtitle'] ?? '';
$escape = 'e';
?>
<section class="schedule-content" aria-labelledby="schedule-heading">
    <div class="schedule-bar">
        <div>
            <h2 id="schedule-heading"<?= $routinePage ? ' class="schedule-print-title"' : '' ?>><?= e($scheduleTitle) ?></h2>
            <?php if ($scheduleSubtitle !== ''): ?><p><?= e($scheduleSubtitle) ?></p><?php endif ?>
        </div>
        <?php if ($schedule['mode'] === 'table'): ?>
            <?php require __DIR__ . '/schedule-export.php'; ?>
        <?php else: ?>
            <?php require __DIR__ . '/schedule-file-actions.php'; ?>
        <?php endif ?>
    </div>
    <?php if ($schedule['mode'] === 'table'): ?>
        <?php require __DIR__ . '/schedule-table.php'; ?>
    <?php endif ?>
</section>
