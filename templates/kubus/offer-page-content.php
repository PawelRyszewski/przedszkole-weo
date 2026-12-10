<section class="offer-program" id="program" aria-labelledby="offer-program-title"<?= $galleryImages ? ' data-photo-gallery' : '' ?>>
    <h2 id="offer-program-title">Program przedszkola</h2>
    <?php if ($offerCopy['topics']): ?>
    <div class="offer-topics">
        <?php foreach ($offerCopy['topics'] as $topic): ?>
        <div class="offer-topic">
            <span class="offer-topic__mark" aria-hidden="true"><svg class="icon"><use href="#i-<?= e($topic['icon']) ?>"></use></svg></span>
            <h3><?= e($topic['title']) ?></h3>
            <div class="offer-copy"><?= $topic['html'] ?></div>
        </div>
        <?php endforeach ?>
    </div>
    <?php endif ?>
    <?php if (trim($offerCopy['html']) !== ''): ?>
    <div class="offer-topic offer-topic--description">
        <?php if ($offerCopy['topics']): ?><h3>Jak wyglądają zajęcia</h3><?php endif ?>
        <div class="offer-copy"><?= $offerCopy['html'] ?></div>
    </div>
    <?php endif ?>
    <?php if ($galleryImages): ?><script type="application/json" id="photo-gallery-sizes"><?= json_encode($galleryImages, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script><?php endif ?>
</section>
