<?php
$type = KubusResources::SCHEDULES[$scheduleKey];
$scheduleTitle = KubusResources::scheduleTitle($scheduleKey, $schedule);
$scheduleSubtitle = $scheduleKey === 'daily-routine' ? 'Grupy Kangurki i Sowy' : '';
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
        <?php else:
            $fileUrl = KubusResources::fileUrl($type['slug']);
            $format = strtoupper(KubusResources::fileExtension($schedule['file']));
        ?>
            <div class="schedule-actions">
                <?php if ($format === 'PDF'): ?><a href="<?= e($fileUrl) ?>" class="schedule-button" target="_blank" rel="noopener noreferrer">Otwórz PDF do wydruku</a><?php endif ?>
                <a href="<?= e($fileUrl) ?>?pobierz=1" class="schedule-button"<?= $format === 'PDF' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>Pobierz <?= e($format) ?></a>
            </div>
        <?php endif ?>
    </div>
    <?php if ($schedule['mode'] === 'table'): ?>
        <?php require __DIR__ . '/schedule-table.php'; ?>
    <?php endif ?>
</section>
