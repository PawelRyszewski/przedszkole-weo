<?php
$type = KubusResources::scheduleType($scheduleKey);
$scheduleTitle = KubusResources::scheduleTitle($scheduleKey, $schedule);
$scheduleSubtitle = $schedule['subtitle'] ?? '';
$dialogId = $scheduleKey . '-dialog';
$headingId = $dialogId . '-title';
$escape = 'e';
?>
<dialog class="site-dialog schedule-dialog<?= $scheduleKey === 'activity-plan' ? ' schedule-dialog--week' : '' ?>" id="<?= e($dialogId) ?>" aria-labelledby="<?= e($headingId) ?>">
    <div class="dialog-header">
        <div>
            <h2 id="<?= e($headingId) ?>"><?= e($scheduleTitle) ?></h2>
            <?php if ($scheduleSubtitle !== ''): ?><p><?= e($scheduleSubtitle) ?></p><?php endif ?>
        </div>
        <form method="dialog">
            <button type="submit" class="dialog-close" aria-label="Zamknij" autofocus>
                <svg class="icon" aria-hidden="true"><use href="#i-close"></use></svg>
            </button>
        </form>
    </div>
    <div class="dialog-body" tabindex="0">
        <?php if ($schedule['mode'] === 'table'): ?>
            <?php require __DIR__ . '/schedule-export.php'; ?>
            <?php if ($scheduleKey === 'activity-plan'): ?>
                <p class="schedule-scroll-hint">Przewiń tabelę w bok, aby zobaczyć kolejne dni.</p>
            <?php endif ?>
            <?php require __DIR__ . '/schedule-table.php'; ?>
        <?php else: ?>
            <?php require __DIR__ . '/schedule-file-actions.php'; ?>
        <?php endif ?>
        <a class="schedule-page-link" href="<?= e($type['url']) ?>">Otwórz pełną stronę</a>
    </div>
</dialog>
