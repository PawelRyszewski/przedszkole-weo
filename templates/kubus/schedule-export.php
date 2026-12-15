<?php
$adminExport = $adminExport ?? false;
$exportButtonClass = $adminExport ? 'pt-button' : 'schedule-button';
$exportData = [
    'title' => $scheduleTitle,
    'period' => $scheduleSubtitle,
    'filename' => $type['slug'] . (isset($schedule['year']) ? '-' . str_replace('/', '-', $schedule['year']) : '') . '.pdf',
    'orientation' => count($type['columns']) > 2 ? 'landscape' : 'portrait',
    'head' => $type['columns'],
    'body' => $schedule['rows'],
];
?>
<div class="schedule-export" data-meal-export hidden>
    <div class="schedule-actions">
        <button type="button" class="<?= $escape($exportButtonClass) ?>" data-meal-download><?= $adminExport ? $this->icon('download') : '' ?> Pobierz PDF</button>
        <button type="button" class="<?= $escape($exportButtonClass) ?>" data-meal-print><?= $adminExport ? $this->icon('printer') : '' ?> Drukuj</button>
    </div>
    <p class="schedule-export-status" role="status" data-meal-export-status></p>
    <script type="application/json" data-meal-export-data><?= json_encode($exportData, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
</div>
<script type="module" src="/admin/utils/meal-export.js?v=5"></script>
