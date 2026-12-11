<?php $illustration = $illustratedSection; ?>
<div class="family-hero family-hero--<?= e($illustration['theme']) ?>">
    <div class="wrap family-hero__inner">
        <div class="family-hero__copy">
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($heading) ?></span></nav>
            <h1><?= e($heading) ?></h1>
        </div>
        <?php require __DIR__ . '/family-page-illustration.php'; ?>
    </div>
</div>
