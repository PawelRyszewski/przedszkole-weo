<?php if ($menu['mode'] === 'image'): ?>
    <?php if ($menuImage = CmsContent::image($menu['image'], '')): ?>
        <figure class="week-image">
            <img src="<?= e($menuImage) ?>" alt="<?= e($menu['image_alt'] ?: 'Jadłospis przedszkola') ?>" loading="lazy" decoding="async">
            <figcaption><a class="under-link" href="<?= e($menuImage) ?>">Otwórz grafikę w pełnym rozmiarze</a></figcaption>
        </figure>
    <?php else: ?>
        <p>Aktualny tygodniowy jadłospis nie został dostarczony.</p>
    <?php endif ?>
<?php else: ?>
    <?php require __DIR__ . '/meal-week.php'; ?>
<?php endif ?>
