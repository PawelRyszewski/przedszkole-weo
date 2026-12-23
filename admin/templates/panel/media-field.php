<?php
// One file field: $name, $value, $label, $kind ('image' or 'audio'), $help and $options
// (fallback: preview when empty; fallbackLabel: restore the labelled preview on clear; allowEmpty: show a "remove" button; previewClass).
$audio = $kind === 'audio';
$current = $audio ? CmsContent::audio((string) $value) : CmsContent::image((string) $value, '');
$preview = $audio ? $current : ($current ?: CmsContent::image('', $options['fallback'] ?? '/utils/images/klocki.webp'));
$fileName = $current !== '' ? $this->mediaTitle($current) : ($options['fallbackLabel'] ?? 'Nie wybrano pliku.');
$accept = $audio ? (isset($options['format']) ? ['opus' => 'audio/ogg,.opus', 'mp3' => 'audio/mpeg,.mp3'][$options['format']] ?? '' : 'audio/mpeg,audio/ogg,.mp3,.opus') : 'image/svg+xml,image/png,image/jpeg,image/webp,image/avif,.svg,.png,.jpg,.jpeg,.webp,.avif';
$id = $this->e($name);
?>
<div class="pt-media-field" data-media-field data-category="<?= (int) ($options['category'] ?? 0) ?>" data-kind="<?= $audio ? 'audio' : 'image' ?>"<?= isset($options['format']) ? ' data-format="' . $this->e($options['format']) . '"' : '' ?>>
 <p class="pt-label" id="<?= $id ?>-label"><?= $this->e($label) ?></p>
 <?php if ($audio): ?>
  <div class="pt-media-field-audio">
   <?= $this->icon('music') ?>
   <audio controls preload="none" data-media-preview<?= $preview !== '' ? ' src="' . $this->e($preview) . '"' : ' hidden' ?> aria-label="Odsłuchaj: <?= $this->e($label) ?>"></audio>
  </div>
 <?php else: ?>
  <img class="<?= $this->e($options['previewClass'] ?? 'pt-preview') ?>" <?= $preview !== '' ? 'src="' . $this->e($preview) . '"' : 'hidden' ?> alt="Obecny plik: <?= $this->e($label) ?>" data-media-preview data-preview-target="<?= $id ?>_file"
    <?php if (!empty($options['fallbackLabel'])): ?>data-fallback="<?= $this->e($options['fallback']) ?>" data-fallback-label="<?= $this->e($options['fallbackLabel']) ?>"<?php endif ?>>
 <?php endif ?>
 <p class="pt-media-field-file" data-media-file aria-live="polite"><?= $this->e($fileName) ?></p>
 <input type="hidden" name="<?= $id ?>" value="<?= $this->e((string) $value) ?>" data-media-value>
 <div class="pt-media-field-actions">
  <button type="button" class="pt-button pt-small" data-media-pick aria-describedby="<?= $id ?>-label" hidden><?= $this->icon('images') ?> Wybierz z biblioteki</button>
  <?php if (!empty($options['allowEmpty'])): ?><button type="button" class="pt-button pt-small pt-ghost" data-media-clear aria-describedby="<?= $id ?>-label"<?= $current === '' ? ' hidden' : '' ?>><?= $this->icon('x') ?> Usuń wybór</button><?php endif ?>
 </div>
 <label for="<?= $id ?>_file"><span data-media-or hidden>albo </span>wgraj nowy plik z dysku</label>
 <input id="<?= $id ?>_file" name="<?= $id ?>_file" type="file" accept="<?= $accept ?>" data-preview-input data-media-upload-input>
 <label for="<?= $id ?>_category">Kategoria nowego pliku</label>
 <select id="<?= $id ?>_category" name="<?= $id ?>_file_category">
  <option value="0">Bez kategorii</option>
  <?php $this->categoryOptions($options['category'] ?? null); ?>
 </select>
 <?php if ($help !== ''): ?><p class="pt-help"><?= $this->e($help) ?></p><?php endif ?>
</div>
