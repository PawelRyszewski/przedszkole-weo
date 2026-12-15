<?php
$heading = $mealPage ? 'Jadłospis' : $page['title'];
$artPage = $canonicalPath === '/oferta-edukacyjna/zajecia-dydaktyczne/98/zajecia-plastyczne/';
$religionPage = $canonicalPath === '/oferta-edukacyjna/zajecia-dydaktyczne/97/religia/';
$hero = !empty($page['img']) ? CmsContent::image($page['img'], '') : '';
// The orchestra banner can use a photo from its own gallery.
if ($hero !== '' && ($illustratedSection['theme'] ?? '') !== 'orchestra'
    && (isset($galleryImages[$hero]) || str_contains($page['content'], 'src="' . $hero . '"'))) {
    $hero = '';
}
$decoration = $hero === '' && ($mealPage || $childCount > 0) ? CmsContent::image('/utils/images/klocki.webp', '') : '';
?>
<?php if ($aboutPage): require __DIR__ . '/about-page-banner.php';
elseif ($offerPage): require __DIR__ . '/offer-page-banner.php';
elseif ($contactPage): require __DIR__ . '/contact-page-banner.php';
elseif ($illustratedSection): require __DIR__ . '/section-page-banner.php';
else: ?>
<div class="page-banner<?= $artPage ? ' page-banner--art' : ($religionPage ? ' page-banner--religion' : '') ?>">
    <div class="wrap page-banner-inner<?= $hero || $decoration ? ' page-banner-with-image' : '' ?>">
        <div>
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><?php if ($parentPage): ?><a href="<?= e(CmsSite::pagePath($parentPage)) ?>"><?= e($parentPage['title']) ?></a><span aria-hidden="true">/</span><?php endif ?><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if ($mealPage) require __DIR__ . '/meal-range.php'; ?>
            <?php if (!empty($page['event_date'])): ?><time datetime="<?= e($page['event_date']) ?>"><?= e(KubusHome::dateLabel($page['event_date'])) ?></time><?php endif ?>
        </div>
        <?php if ($hero || $decoration): ?>
            <img src="<?= e($hero ?: $decoration) ?>" alt="<?= e($hero ? ($page['img_title'] ?? '') : '') ?>" width="640" height="360" decoding="async">
        <?php endif ?>
    </div>
</div>
<?php endif ?>
<div class="wrap page-main<?= $aboutPage ? ' about-page-main' : ($contactPage ? ' page-main--contact' : '') ?>">
    <?php if ($mealPage): ?>
        <?php require __DIR__ . '/weekly-menu.php' ?>
    <?php else: ?>
        <?php if ($offerPage && $children): require __DIR__ . '/offer-page-children.php'; endif ?>
        <?php if ($offerPage && $offerHasProgram && $pageNumber === 1): ?>
            <?php require __DIR__ . '/offer-page-content.php'; ?>
        <?php elseif ($aboutPage && $page['content'] !== '' && $pageNumber === 1): ?>
            <?php require __DIR__ . '/about-page-content.php'; ?>
        <?php elseif ($contactPage && $pageNumber === 1): ?>
            <?php require __DIR__ . '/contact-page-content.php'; ?>
        <?php elseif (!$offerPage && $page['content'] !== '' && $pageNumber === 1): ?>
            <?php $copyStyle = match (true) {
                $artPage => ' page-copy--art',
                $religionPage => ' page-copy--religion',
                str_starts_with($canonicalPath, '/galeria/') => ' album',
                $canonicalPath === '/dokumenty' => ' page-copy--documents',
                default => '',
            }; ?>
            <article class="page-copy<?= $copyStyle ?>"<?= $galleryImages ? ' data-photo-gallery' : '' ?>>
                <?= $page['content'] ?>
                <?php if ($galleryImages): ?><script type="application/json" id="photo-gallery-sizes"><?= json_encode($galleryImages, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script><?php endif ?>
            </article>
        <?php endif ?>
        <?php if (!empty($showSchedule)): require __DIR__ . '/schedule-content.php'; endif ?>
        <?php if ($children && !$offerPage):
            // A card does not repeat the list title: "Kadra - Jan Kowalski" under "Kadra" reads "Jan Kowalski".
            $cardTitle = fn($title) => preg_replace('/^' . preg_quote($page['title'], '/') . '\s*[-:\x{2013}]\s+/u', '', $title) ?: $title;
        ?>
            <ul class="page-cards" role="list">
                <?php foreach ($children as $item): ?>
                    <li><a class="page-card" href="<?= e(CmsSite::pagePath($item)) ?>">
                        <?php if ($image = CmsContent::image($item['img'] ?? '', '')): ?><img src="<?= e($image) ?>" alt="" width="360" height="200" loading="lazy" decoding="async"><?php endif ?>
                        <span class="page-card-copy">
                            <?php if ($item['event_date']): ?><time datetime="<?= e($item['event_date']) ?>"><?= e(KubusHome::dateLabel($item['event_date'])) ?></time><?php endif ?>
                            <strong><?= e($cardTitle($item['title'])) ?></strong>
                            <?php if ($item['content_short']): ?><span><?= e($item['content_short']) ?></span><?php endif ?>
                        </span>
                    </a></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
        <?php if ($childCount > $listPageSize):
            $last = (int) ceil($childCount / $listPageSize);
            $pageHref = fn($number) => e($canonicalPath . ($number > 1 ? '?strona=' . $number : ''));
            $visible = array_unique([1, ...range(max(1, $pageNumber - 1), min($last, $pageNumber + 1)), $last]);
        ?>
            <nav class="pagination" aria-label="Strony listy">
                <?php if ($pageNumber > 1): ?><a class="pagination__direction" rel="prev" href="<?= $pageHref($pageNumber - 1) ?>"><span aria-hidden="true">←</span> Poprzednia</a><?php endif ?>
                <ul class="pagination__pages">
                    <?php $previous = 0; foreach ($visible as $number): ?>
                        <?php if ($number > $previous + 1): ?><li class="pagination__gap" aria-hidden="true">…</li><?php endif ?>
                        <li>
                            <?php if ($number === $pageNumber): ?>
                                <span aria-current="page" aria-label="Strona <?= $number ?>"><?= $number ?></span>
                            <?php else: ?>
                                <a href="<?= $pageHref($number) ?>" aria-label="Strona <?= $number ?>"><?= $number ?></a>
                            <?php endif ?>
                        </li>
                    <?php $previous = $number; endforeach ?>
                </ul>
                <?php if ($pageNumber < $last): ?><a class="pagination__direction" rel="next" href="<?= $pageHref($pageNumber + 1) ?>">Następna <span aria-hidden="true">→</span></a><?php endif ?>
            </nav>
        <?php endif ?>
    <?php endif ?>
</div>
