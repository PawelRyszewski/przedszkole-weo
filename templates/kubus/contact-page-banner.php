<?php
$illustration = [
    'base' => '/utils/images/kontakt/powitanie',
    'alt' => 'Ilustracja przedszkolnej szatni z drewnianą ławką i otwartymi drzwiami',
];
?>
<div class="family-hero family-hero--contact">
    <div class="wrap family-hero__inner">
        <div class="family-hero__copy">
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if (!empty($page['content_short'])): ?><p class="family-hero__lead"><?= e($page['content_short']) ?></p><?php endif ?>
            <?php if ($contactCopy['methods']): ?>
            <address class="contact-methods" aria-label="Dane kontaktowe przedszkola">
                <?php foreach ($contactCopy['methods'] as $method): $mail = $method['icon'] === 'mail'; ?>
                <a class="contact-method contact-method--<?= e($method['icon']) ?>" <?= $mail ? CmsEmail::TRIGGER : 'href="' . e($method['href']) . '"' ?>>
                    <span class="contact-method__mark" aria-hidden="true"><svg class="icon"><use href="#i-<?= e($method['icon']) ?>"></use></svg></span>
                    <span class="contact-method__copy"><span><?= e($method['label']) ?></span><strong><?= $mail ? CmsEmail::value($method['value']) : e($method['value']) ?></strong></span>
                </a>
                <?php endforeach ?>
            </address>
            <?php endif ?>
            <?php if ($contactCopy['address'] || $contactCopy['directions']): ?>
            <div class="family-actions contact-jump">
                <a class="family-button family-button--primary" href="#dojazd"><svg class="icon" aria-hidden="true"><use href="#i-pin"></use></svg> Adres i dojazd</a>
            </div>
            <?php endif ?>
        </div>
        <?php require __DIR__ . '/family-page-illustration.php'; ?>
    </div>
</div>
