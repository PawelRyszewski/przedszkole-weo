<?php if (KubusResources::filePath($slug, $data['file']) !== ''): ?>
    <?php
    $format = strtoupper(KubusResources::fileExtension($data['file']));
    $url = match ($this->section) {
        'daily-routine' => $this->routineAdminUrl($resourceKey),
        'pages' => '/admin/cms?section=pages&id=' . (int) $this->record['id'],
        default => '?section=' . $this->section,
    };
    ?>
    <p><a href="<?= $this->e($url . '&document=' . rawurlencode($slug)) ?>" target="_blank" rel="noopener"><?= $this->icon($format === 'PDF' ? 'external-link' : 'download') ?> <?= $format === 'PDF' ? 'Otwórz zapisany PDF do wydruku' : 'Pobierz zapisany plik ' . $this->e($format) ?></a></p>
<?php endif ?>
<label for="<?= $this->e($inputId) ?>">Wgraj dokument</label>
<input id="<?= $this->e($inputId) ?>" type="file" name="resource_file" accept=".pdf,.doc,.docx,.odt" aria-describedby="<?= $this->e($inputId) ?>-help">
<p class="pt-help" id="<?= $this->e($inputId) ?>-help">PDF, DOC, DOCX lub ODT. Maks. 10 MB, limit serwera <?= $this->e($this->serverUploadLimit()) ?>.</p>
