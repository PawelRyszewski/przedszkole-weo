<?php $hasRoutePlanner = $contactCopy['routeDestination'] !== ''; ?>
<?php if ($contactCopy['address'] || $contactCopy['directions'] || $contactCopy['payments']): ?>
<div class="contact-panels">
    <?php if ($contactCopy['address'] || $contactCopy['directions']): ?>
    <section class="contact-panel contact-panel--directions" id="<?= $hasRoutePlanner ? 'adres-przedszkola' : 'dojazd' ?>" aria-labelledby="contact-address-title">
        <span class="contact-panel__mark" aria-hidden="true"><svg class="icon"><use href="#i-pin"></use></svg></span>
        <div>
            <h2 id="contact-address-title"><?= $contactCopy['address'] ? 'Adres przedszkola' : 'Dojazd' ?></h2>
            <?php if ($contactCopy['address']): ?>
            <address class="contact-panel__address">
                <?php if ($contactCopy['brand']): ?><strong><?= e($contactCopy['brand']) ?></strong><?php endif ?>
                <div><?= nl2br(e($contactCopy['address'])) ?></div>
            </address>
            <?php endif ?>
            <?php if ($hasRoutePlanner || $contactCopy['directions']): ?>
            <a class="family-button" href="<?= $hasRoutePlanner ? '#dojazd' : e($contactCopy['directions']) ?>">Przejdź do trasy <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
            <?php endif ?>
        </div>
    </section>
    <?php endif ?>
    <?php if ($contactCopy['payments']): ?>
    <section class="contact-panel contact-panel--payment" aria-labelledby="payments-title">
        <span class="contact-panel__mark" aria-hidden="true"><img src="/utils/vendor/lucide/wallet-cards.svg" alt="" width="22" height="22" loading="lazy"></span>
        <div>
            <h2 id="payments-title">Numer konta przedszkola</h2>
            <p class="contact-panel__account"><?= e($contactCopy['payments']) ?></p>
        </div>
    </section>
    <?php endif ?>
</div>
<?php endif ?>
<?php if ($hasRoutePlanner): require __DIR__ . '/contact-route.php'; endif ?>
<?php if (trim($contactCopy['html']) !== ''): ?>
<article class="page-copy contact-page-copy"<?= $galleryImages ? ' data-photo-gallery' : '' ?>>
    <?= $contactCopy['html'] ?>
    <?php if ($galleryImages): ?><script type="application/json" id="photo-gallery-sizes"><?= json_encode($galleryImages, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script><?php endif ?>
</article>
<?php endif ?>
