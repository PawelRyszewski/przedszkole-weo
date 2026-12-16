<?php
$isRoutine = $this->section === 'daily-routine';
$key = $isRoutine ? $this->routineSelection() : 'activity-plan';
$newRoutine = $key === 'new';
if ($isRoutine) {
    require __DIR__ . '/routine-list.php';
    if ($key === null) {
        if (!$this->error) { ?><p class="pt-alert pt-alert-error" role="alert">Ten rozkład dnia już nie istnieje.</p><?php }
        return;
    }
}
$type = KubusResources::scheduleType($newRoutine ? 'daily-routine' : $key);
$schedule = KubusResources::schedule($this->settings, $key);
$scheduleTitle = KubusResources::scheduleTitle($key, $schedule);
$scheduleSubtitle = $schedule['subtitle'] ?? '';
$post = $this->error && ($_POST['action'] ?? '') === 'parent_schedule';
$postMode = $post ? ($_POST['mode'] ?? null) : null;
$mode = in_array($postMode, ['table', 'file'], true) ? $postMode : $schedule['mode'];
$rows = $postMode === 'table' && is_array($_POST['rows'] ?? null)
    ? array_slice(array_values($_POST['rows']), 0, KubusResources::MAX_ROWS) : $schedule['rows'];
$columns = $type['columns'];
$emptyRow = array_fill(0, count($columns), '');
$renderRow = function ($row, $index) use ($columns): void {
    $number = $index === '' ? '' : $index + 1;
    ?>
    <fieldset class="pt-schedule-row" data-schedule-row>
        <legend>Wiersz <span data-schedule-row-number><?= $number ?></span></legend>
        <div class="pt-schedule-cells<?= count($columns) > 2 ? ' pt-schedule-cells--week' : '' ?>">
            <?php foreach ($columns as $column => $label): ?>
                <label><?= $this->e($label) ?>
                    <textarea data-schedule-cell="<?= $column ?>" name="rows[<?= $index ?>][<?= $column ?>]" rows="2" maxlength="<?= KubusResources::MAX_CELL_LENGTH ?>"><?= $this->e(is_array($row) ? ($row[$column] ?? '') : '') ?></textarea>
                </label>
            <?php endforeach ?>
        </div>
        <button type="button" class="pt-button pt-ghost" data-schedule-remove hidden><?= $this->icon('trash-2') ?> Usuń wiersz</button>
    </fieldset>
    <?php
};
?>
<?php if ($schedule['mode'] === 'table' && $schedule['rows']):
    $escape = $this->e(...);
    $adminExport = true;
    $headingId = 'schedule-print-heading';
    $publicTemplates = dirname(__DIR__, 3) . '/templates/kubus/';
?>
    <section class="pt-panel pt-schedule-preview" aria-labelledby="saved-schedule">
        <div class="schedule-bar">
            <div>
                <h2 id="saved-schedule">Zapisana tabela</h2>
                <p class="pt-help">PDF i wydruk obejmują ostatnio zapisaną wersję.</p>
            </div>
            <?php require $publicTemplates . 'schedule-export.php'; ?>
        </div>
    </section>
    <section class="pt-schedule-print<?= $key === 'activity-plan' ? ' pt-schedule-print--week' : '' ?>" hidden>
        <h1 id="<?= $headingId ?>"><?= $this->e($scheduleTitle) ?></h1>
        <?php if ($scheduleSubtitle !== ''): ?><p><?= $this->e($scheduleSubtitle) ?></p><?php endif ?>
        <?php require $publicTemplates . 'schedule-table.php'; ?>
    </section>
<?php endif ?>
<form method="post" enctype="multipart/form-data" class="kubus-editor" data-schedule-editor data-row-limit="<?= KubusResources::MAX_ROWS ?>">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="parent_schedule">
    <fieldset class="pt-panel kubus-fieldset">
        <legend><?= $newRoutine ? 'Nowy rozkład dnia' : 'Publikacja' ?></legend>
        <?php if ($isRoutine && $key !== 'daily-routine'): ?>
            <label for="routine-title">Tytuł rozkładu</label>
            <input id="routine-title" name="routine_title" type="text" maxlength="<?= KubusResources::MAX_ROUTINE_TITLE ?>"
                value="<?= $this->e($post ? ($_POST['routine_title'] ?? '') : $scheduleTitle) ?>" placeholder="Rozkład dnia 3 i 4-latków" required>
        <?php endif ?>
        <?php
        $resourceKey = $key;
        $data = $post && $isRoutine && $key !== 'daily-routine'
            ? ['title' => is_string($_POST['routine_title'] ?? null) ? $_POST['routine_title'] : ''] + $schedule
            : $schedule;
        require __DIR__ . '/resource-label.php';
        ?>
        <?php if ($key === 'activity-plan'): ?>
            <label for="schedule-year">Rok lub rok szkolny</label>
            <input id="schedule-year" name="year" type="text" maxlength="9" placeholder="2026 lub 2026/2027" value="<?= $this->e($post ? ($_POST['year'] ?? '') : $schedule['year']) ?>" required>
        <?php else: ?>
            <label for="schedule-subtitle">Podpis grup</label>
            <input id="schedule-subtitle" name="subtitle" type="text" maxlength="<?= KubusResources::MAX_SUBTITLE ?>"
                value="<?= $this->e($post ? ($_POST['subtitle'] ?? $scheduleSubtitle) : $scheduleSubtitle) ?>" aria-describedby="schedule-subtitle-help">
            <p class="pt-help" id="schedule-subtitle-help">Podpis pojawi się pod tytułem na stronie, na wydruku i w PDF tabeli. Pozostaw puste, aby go ukryć.</p>
        <?php endif ?>
        <label class="kubus-check"><input type="checkbox" name="resource_visible" value="1" <?= ($post ? isset($_POST['resource_visible']) : $schedule['visible']) ? 'checked' : '' ?>> Pokaż na stronie</label>
        <div class="kubus-controls">
            <label class="kubus-check"><input type="radio" name="mode" value="table" <?= $mode === 'table' ? 'checked' : '' ?>> Tabela</label>
            <label class="kubus-check"><input type="radio" name="mode" value="file" <?= $mode === 'file' ? 'checked' : '' ?>> Dokument</label>
        </div>
    </fieldset>
    <?php if ($key === 'activity-plan' && $this->record):
        $retry = $post && is_string($_POST['content'] ?? null);
        $version = $retry ? ($_POST['content_version'] ?? '') : hash('sha256', (string) $this->record['content']);
    ?>
        <fieldset class="pt-panel kubus-fieldset">
            <legend><label for="plan-description">Opis nad planem zajęć</label></legend>
            <p class="pt-help" id="plan-description-help">Tekst pojawi się nad tabelą lub dokumentem. Ten sam opis możesz edytować w sekcji „Podstrony”.</p>
            <input type="hidden" name="content_version" value="<?= $this->e($version) ?>">
            <textarea id="plan-description" name="content" rows="8" aria-describedby="plan-description-help" <?= $retry ? 'data-retry' : '' ?>><?= $retry ? $this->e($_POST['content']) : $this->field('content') ?></textarea>
        </fieldset>
    <?php endif ?>
    <fieldset class="pt-panel kubus-fieldset" data-schedule-mode="table">
        <legend>Edycja tabeli</legend>
        <div class="pt-schedule-rows" data-schedule-rows>
            <?php foreach ($rows ?: [$emptyRow] as $index => $row): $renderRow($row, $index); endforeach ?>
        </div>
        <template data-schedule-template><?php $renderRow($emptyRow, ''); ?></template>
        <button type="button" class="pt-button" data-schedule-add hidden><?= $this->icon('plus') ?> Dodaj wiersz</button>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset" data-schedule-mode="file">
        <legend>Dokument</legend>
        <?php
        $slug = $type['slug'];
        $inputId = 'schedule-file';
        require __DIR__ . '/resource-file.php';
        ?>
    </fieldset>
    <div class="pt-form-actions">
        <button class="pt-button pt-primary"><?= $newRoutine ? 'Dodaj rozkład dnia' : ($isRoutine ? 'Zapisz rozkład dnia' : 'Zapisz plan zajęć') ?></button>
        <?php if (!$newRoutine && KubusResources::scheduleVisible($key, $schedule)): ?>
            <a class="pt-button pt-ghost" href="<?= $this->e($type['url']) ?>" target="_blank" rel="noopener">Otwórz na stronie <?= $this->icon('external-link') ?></a>
        <?php endif ?>
    </div>
</form>
<?php if ($isRoutine && KubusResources::isAdditionalRoutine($key)): ?>
    <form method="post" class="pt-row-actions" data-confirm="Usunąć ten rozkład dnia? Przycisk zniknie ze strony głównej.">
        <?php $this->csrf() ?>
        <input type="hidden" name="action" value="delete_routine">
        <button class="pt-button pt-danger"><?= $this->icon('trash-2') ?> Usuń rozkład</button>
    </form>
<?php endif ?>
