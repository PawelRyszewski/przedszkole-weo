<?php
$offerLead = ($page['content_short'] ?? '') ?: $offerCopy['lead'];
$plan = null;
foreach ($children as $item) {
    if ($item['url'] === 'plan-zajec') { $plan = $item; break; }
}
$illustration = [
    'base' => '/utils/images/oferta/zajecia',
    'alt' => 'Ilustracja stolika z drewnianą układanką, pomocami do liczenia i kredkami',
];
?>
<div class="family-hero family-hero--offer">
    <div class="wrap family-hero__inner">
        <div class="family-hero__copy">
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
            <?php if ($offerLead !== ''): ?><p class="family-hero__lead"><?= e($offerLead) ?></p><?php endif ?>
            <?php if ($children || ($offerHasProgram && $pageNumber === 1)): ?>
            <div class="family-actions">
                <a class="family-button family-button--primary" href="<?= $children ? '#oferta-zajecia' : '#program' ?>">
                    <?= $children ? 'Zobacz zajęcia' : 'Zobacz program' ?>
                    <svg class="icon" aria-hidden="true"><use href="#i-chevron"></use></svg>
                </a>
                <?php if ($plan): ?>
                <a class="family-button" href="<?= e(CmsSite::pagePath($plan)) ?>"><svg class="icon" aria-hidden="true"><use href="#i-calendar"></use></svg> Plan zajęć</a>
                <?php endif ?>
            </div>
            <?php endif ?>
        </div>
        <?php require __DIR__ . '/family-page-illustration.php'; ?>
    </div>
</div>
