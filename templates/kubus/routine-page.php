<div class="page-banner">
    <div class="wrap page-banner-inner">
        <div>
            <nav class="crumbs" aria-label="Ścieżka nawigacji"><a href="/">Strona główna</a><span aria-hidden="true">/</span><span aria-current="page">Ramowy rozkład dnia</span></nav>
            <h1><?= e(KubusResources::scheduleTitle($scheduleKey, $schedule)) ?></h1>
        </div>
    </div>
</div>
<div class="wrap page-main">
    <?php require __DIR__ . '/schedule-content.php'; ?>
</div>
