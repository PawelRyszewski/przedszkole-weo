<?php
$hasDefaultAboutPhoto = $hero === '' && CmsContent::image('/utils/images/przedszkole/sala-1200.webp', '') !== '';
$aboutLead = ($page['content_short'] ?? '') ?: $aboutCopy['lead'];
?>
<div class="about-page-banner">
    <div class="wrap <?= $hero ? 'family-hero__inner' : 'about-page-banner__inner' ?>">
        <div class="about-page-intro">
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if ($aboutLead !== ''): ?><p class="about-page-lead"><?= e($aboutLead) ?></p><?php endif ?>
            <?php if ($page['content'] !== ''): ?><a class="primary-button about-page-jump" href="#about-sections">Poznaj placówkę <span aria-hidden="true">↓</span></a><?php endif ?>
        </div>
        <?php if ($hero): ?>
        <?php $illustration = []; require __DIR__ . '/family-page-illustration.php'; ?>
        <?php elseif ($hasDefaultAboutPhoto): ?>
        <figure class="about-page-photo">
            <img src="/utils/images/przedszkole/sala-1200.webp" srcset="/utils/images/przedszkole/sala-640.webp 640w, /utils/images/przedszkole/sala-1200.webp 1200w" sizes="(max-width: 760px) 94vw, 49vw" alt="Ilustracja sali zabaw z książkami i drewnianymi zabawkami" width="1200" height="800" fetchpriority="high" decoding="async">
        </figure>
        <?php endif ?>
    </div>
</div>
