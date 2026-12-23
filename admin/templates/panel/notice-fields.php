<?php
$noticeValue = fn($field, $stored, $default = '') => $retry ? ($_POST[$field] ?? $default) : ($notice[$stored] ?? $default);
$chosenIcon = $noticeValue('notice_icon', 'selected_icon', 'auto');
$chosenLayout = $noticeValue('notice_layout', 'layout', 'auto');
?>
<div>
    <label for="notice-title-<?= $id ?>">Tytuł</label>
    <input id="notice-title-<?= $id ?>" name="notice_title" maxlength="160" value="<?= $this->e($noticeValue('notice_title', 'title')) ?>">
</div>
<div class="pt-columns">
    <div>
        <label for="notice-icon-<?= $id ?>">Ikona</label>
        <div class="pt-notice-icon-picker">
            <select id="notice-icon-<?= $id ?>" name="notice_icon" data-notice-icon>
                <?php foreach (KubusHome::NOTICE_ICONS as $key => $label): ?>
                <option value="<?= $key ?>"<?= $key === $chosenIcon ? ' selected' : '' ?>><?= $this->e($label) ?></option>
                <?php endforeach ?>
            </select>
            <?php $customIcon = is_string($chosenIcon) && isset(KubusHome::NOTICE_ICONS[$chosenIcon]) && !in_array($chosenIcon, ['auto', 'none'], true); ?>
            <img class="pt-notice-icon-preview" data-notice-icon-preview alt="" width="24" height="24" <?= $customIcon ? 'src="/utils/vendor/lucide/' . $this->e($chosenIcon) . '.svg"' : 'hidden' ?>>
        </div>
    </div>
    <div>
        <label for="notice-layout-<?= $id ?>">Szablon karty</label>
        <div class="pt-notice-template-controls">
            <select id="notice-layout-<?= $id ?>" name="notice_layout">
                <?php foreach (KubusHome::NOTICE_LAYOUTS as $key => $label): ?>
                <option value="<?= $key ?>"<?= $key === $chosenLayout ? ' selected' : '' ?>><?= $this->e($label) ?></option>
                <?php endforeach ?>
            </select>
            <button type="button" class="pt-button pt-ghost" data-open-notice-preview aria-haspopup="dialog" aria-controls="notice-preview-<?= $id ?>" hidden>Podgląd szablonu</button>
        </div>
    </div>
</div>
<?php if (!empty($canSchedule)): ?>
<fieldset class="kubus-notice-date-fields" aria-describedby="notice-period-help-<?= $id ?>">
    <legend>Okres widoczności</legend>
    <div class="pt-columns">
        <div>
            <label for="notice-from-<?= $id ?>">Widoczna od</label>
            <input id="notice-from-<?= $id ?>" name="notice_visible_from" type="date" min="1000-01-01" max="9999-12-31" value="<?= $this->e($noticeValue('notice_visible_from', 'visible_from')) ?>">
        </div>
        <div>
            <label for="notice-to-<?= $id ?>">Widoczna do</label>
            <input id="notice-to-<?= $id ?>" name="notice_visible_to" type="date" min="1000-01-01" max="9999-12-31" value="<?= $this->e($noticeValue('notice_visible_to', 'visible_to')) ?>">
        </div>
    </div>
    <p id="notice-period-help-<?= $id ?>" class="pt-help">Każde pole możesz zostawić puste. Data końcowa obejmuje cały dzień. Ręczne ukrycie karty ma pierwszeństwo.</p>
</fieldset>
<?php endif ?>
<div>
    <label for="notice-content-<?= $id ?>">Treść</label>
    <input type="hidden" name="notice_content_edited" value="1">
    <textarea id="notice-content-<?= $id ?>" name="notice_content" rows="5" maxlength="22000" data-notice-editor><?= $this->e($noticeValue('notice_content', 'content')) ?></textarea>
    <p class="pt-help pt-help-tight">Użyj przycisku „Wstaw datę”, aby dodać żółtą kartkę z kalendarza. Kliknij kartkę, aby zmienić lub usunąć datę.</p>
</div>

<?php
$previewIcon = match ($notice['icon'] ?? '') {
    'camera' => 'camera', 'music' => 'music', 'thermo' => 'heart-pulse', 'speech' => 'message-circle',
    'tablet' => 'tablet', 'shield' => 'shield-check', default => '',
};
?>
<dialog class="pt-picker pt-notice-template-preview" id="notice-preview-<?= $id ?>" aria-labelledby="notice-preview-title-<?= $id ?>" data-notice-template-preview>
    <div class="pt-picker-head">
        <h2 id="notice-preview-title-<?= $id ?>">Podgląd szablonu</h2>
        <button type="button" class="pt-picker-close" data-close-notice-preview aria-label="Zamknij podgląd" autofocus><?= $this->icon('x') ?></button>
    </div>
    <iframe title="Podgląd szablonu karty" sandbox="allow-same-origin" tabindex="-1" data-notice-preview-frame
        data-default-variant="<?= $this->e(KubusHome::noticeVariant($notice, 'auto')) ?>"
        data-default-icon="<?= $this->e($previewIcon) ?>"></iframe>
</dialog>
