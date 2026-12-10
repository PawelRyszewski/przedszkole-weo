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
        <select id="notice-layout-<?= $id ?>" name="notice_layout">
            <?php foreach (KubusHome::NOTICE_LAYOUTS as $key => $label): ?>
            <option value="<?= $key ?>"<?= $key === $chosenLayout ? ' selected' : '' ?>><?= $this->e($label) ?></option>
            <?php endforeach ?>
        </select>
    </div>
</div>
<div>
    <label for="notice-content-<?= $id ?>">Treść</label>
    <input type="hidden" name="notice_content_edited" value="1">
    <textarea id="notice-content-<?= $id ?>" name="notice_content" rows="5" maxlength="22000" data-notice-editor><?= $this->e($noticeValue('notice_content', 'content')) ?></textarea>
</div>

<?php
$previewIcon = match ($notice['icon'] ?? '') {
    'camera' => 'camera', 'music' => 'music', 'thermo' => 'heart-pulse', 'speech' => 'message-circle',
    'tablet' => 'tablet', 'shield' => 'shield-check', default => '',
};
?>
<div class="pt-notice-template-preview" data-notice-template-preview hidden>
    <p class="pt-label">Podgląd szablonu</p>
    <iframe title="Podgląd szablonu karty" sandbox="allow-same-origin" data-notice-preview-frame
        data-default-variant="<?= $this->e(KubusHome::noticeVariant($notice, 'auto')) ?>"
        data-default-icon="<?= $this->e($previewIcon) ?>"></iframe>
</div>
