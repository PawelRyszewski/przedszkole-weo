<?php
$heading = $mealPage ? 'Jadłospis' : $page['title'];
$hero = !empty($page['img']) ? CmsContent::image($page['img'], '') : '';
$decoration = $hero === '' && ($mealPage || $childCount > 0) ? CmsContent::image('/utils/images/klocki.webp', '') : '';
?>
<div class="page-banner">
    <div class="wrap page-banner-inner<?= $hero || $decoration ? ' page-banner-with-image' : '' ?>">
        <div>
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if ($mealPage) require __DIR__ . '/meal-range.php'; ?>
            <?php if (!empty($page['event_date'])): ?><time datetime="<?= e($page['event_date']) ?>"><?= e($page['event_date']) ?></time><?php endif ?>
        </div>
        <?php if ($hero || $decoration): ?>
            <img src="<?= e($hero ?: $decoration) ?>" alt="<?= e($hero ? ($page['img_title'] ?? '') : '') ?>" width="640" height="360" decoding="async">
        <?php endif ?>
    </div>
</div>
<div class="wrap page-main">
    <?php if ($mealPage): ?>
        <?php require __DIR__ . '/weekly-menu.php' ?>
    <?php else: ?>
        <?php if ($page['content'] !== '' && $pageNumber === 1): ?>
            <article class="page-copy<?= str_starts_with($canonicalPath, '/galeria/') ? ' album' : '' ?>"><?= $page['content'] ?></article>
        <?php endif ?>
        <?php if ($children): ?>
            <ul class="page-cards" role="list">
                <?php foreach ($children as $item): ?>
                    <li><a class="page-card" href="<?= e(CmsSite::pagePath($item)) ?>">
                        <?php if ($image = CmsContent::image($item['img'] ?? '', '')): ?><img src="<?= e($image) ?>" alt="" width="360" height="200" loading="lazy" decoding="async"><?php endif ?>
                        <span class="page-card-copy">
                            <?php if ($item['event_date']): ?><time datetime="<?= e($item['event_date']) ?>"><?= e($item['event_date']) ?></time><?php endif ?>
                            <strong><?= e($item['title']) ?></strong>
                            <?php if ($item['content_short']): ?><span><?= e($item['content_short']) ?></span><?php endif ?>
                        </span>
                    </a></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
        <?php if ($childCount > 25): $last = (int) ceil($childCount / 25); ?>
            <nav class="pagination" aria-label="Strony listy">
                <?php if ($pageNumber > 1): ?><a href="<?= e($canonicalPath . ($pageNumber > 2 ? '?strona=' . ($pageNumber - 1) : '')) ?>">Poprzednia</a><?php endif ?>
                <span>Strona <?= $pageNumber ?> z <?= $last ?></span>
                <?php if ($pageNumber < $last): ?><a href="<?= e($canonicalPath . '?strona=' . ($pageNumber + 1)) ?>">Następna</a><?php endif ?>
            </nav>
        <?php endif ?>
    <?php endif ?>
</div>
