<footer class="sec sec--site-footer" data-section="site-footer" id="site-footer">
<!-- LAYERS:site-footer:bg --><!-- /LAYERS:site-footer:bg -->
<!-- LAYERS:site-footer:back --><!-- /LAYERS:site-footer:back -->
<div class="wrap sec__content">
<div class="footer-grid"><a aria-label="<?= e($brandName) ?>, strona główna" class="brand" href="/"><span aria-hidden="true" class="brand__mark"><span></span><span></span><span></span><span></span></span><span class="brand__type"><strong><?php if ($brandCategory !== ''): ?><?= e($brandCategory) ?><br><?php endif ?><span><?= e($brandCategory !== '' ? 'Kubuś Puchatek' : $brandName) ?></span></strong><?php if ($brandCity !== ""): ?><span><?= e($brandCity) ?></span><?php endif ?></span></a>
<?php require __DIR__ . "/footer-menu.php"; ?>
<?php
$footerAddress = $settings['address'] ?? '';
$footerPhones = array_unique(array_filter([$settings['phone'] ?? '', $settings['mobile_phone'] ?? '']));
$footerEmail = filter_var(trim($settings['email'] ?? ''), FILTER_VALIDATE_EMAIL);
?>
<?php if ($footerAddress || $footerPhones || $footerEmail || $openingHours !== ''): ?>
<address class="contact" id="kontakt">
    <span class="footer-heading">Kontakt</span>
    <?php if ($footerAddress): ?><p><svg class="icon" aria-hidden="true"><use href="#i-pin"></use></svg><span><?= nl2br(e($footerAddress)) ?></span></p><?php endif ?>
    <?php foreach ($footerPhones as $footerPhone): ?><p><svg class="icon" aria-hidden="true"><use href="#i-phone"></use></svg><?= $links->link('phone', $footerPhone) ?></p><?php endforeach ?>
    <?php if ($footerEmail): ?><p><svg class="icon" aria-hidden="true"><use href="#i-mail"></use></svg><?= $links->link('email', $footerEmail) ?></p><?php endif ?>
    <?php if ($openingHours !== '') require __DIR__ . '/opening-hours.php'; ?>
</address>
<?php endif ?></div><div class="footer-credit"><small>© <?= date("Y") ?> <?= e($brandName) ?></small><span>Projekt i wykonanie <?php if ($home): ?><a href="https://weo.pl/" title="Strony na abonament"><img alt="WEO" height="24" src="/utils/images/weo.svg" width="72"/></a><?php else: ?><img alt="WEO" height="24" src="/utils/images/weo.svg" width="72"/><?php endif ?></span></div>
</div>
<!-- LAYERS:site-footer:front --><!-- /LAYERS:site-footer:front -->
</footer>
