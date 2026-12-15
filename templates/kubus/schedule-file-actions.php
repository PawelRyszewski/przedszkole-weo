<?php
$fileUrl = KubusResources::fileUrl($type['slug']);
$format = strtoupper(KubusResources::fileExtension($schedule['file']));
?>
<div class="schedule-actions">
    <?php if ($format === 'PDF'): ?><a href="<?= e($fileUrl) ?>" class="schedule-button" target="_blank" rel="noopener noreferrer">Otwórz PDF do wydruku</a><?php endif ?>
    <a href="<?= e($fileUrl) ?>?pobierz=1" class="schedule-button"<?= $format === 'PDF' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>Pobierz <?= e($format) ?></a>
</div>
