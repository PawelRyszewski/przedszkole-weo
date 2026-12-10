<?php
$illustration = $hero === '' && CmsContent::image('/utils/images/przedszkole/sala-1200.webp', '') !== '';
$aboutImage = $hero ?: ($illustration ? '/utils/images/przedszkole/sala-1200.webp' : '');
$aboutLead = ($page['content_short'] ?? '') ?: $aboutCopy['lead'];
?>
<div class="about-page-banner">
    <div class="wrap about-page-banner__inner">
        <div class="about-page-intro">
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if ($aboutLead !== ''): ?><p class="about-page-lead"><?= e($aboutLead) ?></p><?php endif ?>
            <?php if ($page['content'] !== ''): ?><a class="primary-button about-page-jump" href="#about-sections">Poznaj placówkę <span aria-hidden="true">↓</span></a><?php endif ?>
        </div>
        <?php if ($aboutImage): ?>
        <figure class="about-page-photo">
            <img src="<?= e($aboutImage) ?>"<?php if ($illustration): ?> srcset="/utils/images/przedszkole/sala-640.webp 640w, /utils/images/przedszkole/sala-1200.webp 1200w" sizes="(max-width: 760px) 94vw, 49vw"<?php endif ?> alt="<?= e($illustration ? 'Ilustracja sali zabaw z książkami i drewnianymi zabawkami' : ($page['img_title'] ?? '')) ?>" width="1200" height="800" fetchpriority="high" decoding="async">
            <?php if ($illustration): ?><figcaption>Ilustracja poglądowa</figcaption><?php endif ?>
        </figure>
        <?php endif ?>
    </div>
</div>
