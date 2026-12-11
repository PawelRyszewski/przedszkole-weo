<?php
$defaultImage = CmsContent::image($illustration['base'] . '-1200.webp', '');
$smallImage = CmsContent::image($illustration['base'] . '-640.webp', '');
$familyImage = $hero ?: $defaultImage;
?>
<?php if ($familyImage): ?>
<figure class="family-illustration">
    <img src="<?= e($familyImage) ?>"<?php if (!$hero && $smallImage): ?> srcset="<?= e($smallImage) ?> 640w, <?= e($defaultImage) ?> 1200w" sizes="(max-width: 760px) 94vw, (max-width: 1370px) 48vw, 660px"<?php endif ?>
        alt="<?= e($hero ? ($page['img_title'] ?? '') : $illustration['alt']) ?>" width="1200" height="800" fetchpriority="high" decoding="async">
    <?php if (!$hero): ?><figcaption>Ilustracja poglądowa</figcaption><?php endif ?>
</figure>
<?php endif ?>
