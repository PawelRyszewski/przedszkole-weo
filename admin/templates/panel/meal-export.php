<?php
if ($menu['mode'] !== 'table') { return; }
[$exportColumns, $exportRows] = KubusHome::menuTable($menu);
if (!$exportRows) { return; }

$period = $menu['date_from'] !== '' && $menu['date_to'] !== ''
    ? 'od ' . KubusHome::dateLabel($menu['date_from']) . ' - ' . KubusHome::dateLabel($menu['date_to'])
    : '';
$filename = $period !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $menu['date_from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $menu['date_to'])
    ? 'jadlospis-' . $menu['date_from'] . '_do_' . $menu['date_to'] . '.pdf'
    : 'jadlospis.pdf';
$head = ['Dzień tygodnia'];
foreach ($exportColumns as $column) {
    $head[] = $column['label'] . ($column['time'] !== '' ? "\n" . $column['time'] : '');
}
$body = [];
foreach ($exportRows as $day => $row) {
    $body[] = [$day, ...array_values(array_map(fn($text) => $text === '' ? '-' : $text, $row))];
}
?>
<section class="pt-panel pt-meal-export" data-meal-export aria-labelledby="meal-export-title" hidden>
    <div class="pt-meal-export-bar">
        <div>
            <h2 id="meal-export-title">Zapisany jadłospis</h2>
            <p class="pt-help">PDF i wydruk uwzględniają ostatnio zapisaną wersję.</p>
        </div>
        <div class="pt-meal-export-actions">
            <button type="button" class="pt-button" data-meal-download><?= $this->icon('download') ?> Pobierz PDF</button>
            <button type="button" class="pt-button" data-meal-print><?= $this->icon('printer') ?> Drukuj</button>
        </div>
    </div>
    <p class="pt-help" role="status" data-meal-export-status></p>
    <script type="application/json" data-meal-export-data><?= json_encode([
        'period' => $period, 'filename' => $filename, 'head' => $head, 'body' => $body, 'allergens' => $menu['allergens'],
    ], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
</section>
<section class="pt-meal-print" hidden>
    <h1>Jadłospis</h1>
    <?php if ($period !== ''): ?><p class="pt-meal-print-period"><?= $this->e($period) ?></p><?php endif ?>
    <?php require dirname(__DIR__, 3) . '/templates/kubus/meal-week.php'; ?>
</section>
<script type="module" src="/admin/utils/meal-export.js?v=1"></script>
