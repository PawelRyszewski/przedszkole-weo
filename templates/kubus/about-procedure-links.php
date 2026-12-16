<?php
$procedureLinks = [];
foreach (KubusResources::PROCEDURES as $slug => [, $icon]) {
    $procedure = KubusResources::procedure($settings, $slug);
    if (!$procedure['visible'] || KubusResources::filePath($slug, $procedure['file']) === '') { continue; }
    $procedureLinks[] = [
        KubusResources::buttonLabel($slug, $procedure),
        KubusResources::fileUrl($slug),
        $icon,
        strtoupper(KubusResources::fileExtension($procedure['file'])),
    ];
}
?>
<?php if ($procedureLinks): ?>
    <nav class="about-procedure-links" aria-label="Procedury dla rodziców">
        <?php foreach ($procedureLinks as [$label, $url, $icon, $format]): ?>
            <a class="resource-link" href="<?= e($url) ?>"<?= $format === 'PDF' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                <img src="/utils/vendor/lucide/<?= e($icon) ?>.svg" width="24" height="24" alt="">
                <span><?= e($label) ?><small><?= e($format) ?></small></span>
                <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
            </a>
        <?php endforeach ?>
    </nav>
<?php endif ?>
