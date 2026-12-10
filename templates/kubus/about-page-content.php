<?php
$sections = $aboutCopy['sections'];
?>
<div class="about-page-flow" id="about-sections">
    <?php if (count($sections) > 1): ?>
    <nav class="about-page-nav" aria-label="Na tej stronie">
        <h2>Na tej stronie</h2>
        <ul>
            <?php foreach ($sections as $section): ?><li><a href="#<?= e($section['id']) ?>"><?= e($section['title']) ?></a></li><?php endforeach ?>
        </ul>
    </nav>
    <?php endif ?>
    <div class="about-page-sections"<?= $galleryImages ? ' data-photo-gallery' : '' ?>>
        <?php foreach ($sections as $section):
            $id = $section['id'];
            $isDocument = in_array($id, ['rodo', 'standardy'], true);
            $withImage = $id === 'zajecia' && CmsContent::image('/utils/images/przedszkole/zajecia-900.webp', '') !== '';
        ?>
        <section class="about-page-panel about-page-panel--<?= e($id) ?>" id="<?= e($id) ?>" aria-labelledby="<?= e($id) ?>-title">
            <h2 id="<?= e($id) ?>-title"><?= e($section['title']) ?></h2>
            <?php if ($isDocument): ?>
            <details class="about-page-document">
                <summary>Przeczytaj dokument</summary>
                <div class="about-page-copy"><?= $section['html'] ?></div>
            </details>
            <?php else: ?>
            <?php if ($withImage): ?>
            <figure class="about-page-photo about-page-photo--activities">
                <img src="/utils/images/przedszkole/zajecia-900.webp" srcset="/utils/images/przedszkole/zajecia-480.webp 480w, /utils/images/przedszkole/zajecia-900.webp 900w" sizes="(max-width: 760px) 88vw, 360px" width="900" height="600" alt="Ilustracja stołu do zajęć z ksylofonem i papierowym kolażem" loading="lazy" decoding="async">
                <figcaption>Ilustracja poglądowa</figcaption>
            </figure>
            <?php endif ?>
            <div class="about-page-copy"><?= $section['html'] ?></div>
            <?php if ($id === 'posilki'): ?><a class="under-link" href="/jadlospis">Zobacz aktualny jadłospis <span aria-hidden="true">→</span></a><?php endif ?>
            <?php endif ?>
        </section>
        <?php endforeach ?>
        <?php if ($galleryImages): ?><script type="application/json" id="photo-gallery-sizes"><?= json_encode($galleryImages, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script><?php endif ?>
    </div>
</div>
