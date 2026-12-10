<?php
$traffic = $this->stats['traffic'];
$formatCount = fn($number) => number_format((int) $number, 0, ',', ' ');
?>
<section class="pt-panel" aria-labelledby="dashboard-stats">
    <h2 id="dashboard-stats">Statystyki</h2>
    <dl class="pt-dashboard-counts">
        <?php if ($traffic): ?>
            <div><dt>Odsłony dzisiaj</dt><dd><?= $formatCount($traffic['today']) ?></dd></div>
            <div><dt>Odsłony przez 7 dni</dt><dd><?= $formatCount($traffic['week']) ?></dd></div>
        <?php endif ?>
        <div><dt>Opublikowane podstrony</dt><dd><?= $formatCount($this->stats['pages']) ?></dd></div>
        <div><dt>Ukryte podstrony</dt><dd><?= $formatCount($this->stats['drafts']) ?></dd></div>
        <div><dt>Pliki w bibliotece</dt><dd><?= $formatCount($this->stats['photos']) ?></dd></div>
        <div><dt>Kategorie mediów</dt><dd><?= $formatCount($this->stats['categories']) ?></dd></div>
    </dl>
    <?php if (!$traffic): ?>
        <p class="pt-help">Odsłony pojawią się po aktualizacji bazy danych.</p>
    <?php endif ?>
</section>
<?php if ($traffic): ?>
<div class="pt-columns">
    <section class="pt-panel" aria-labelledby="dashboard-trend">
        <h2 id="dashboard-trend">Odsłony z ostatnich 7 dni</h2>
        <?php $maximum = max(1, max($traffic['days'])); ?>
        <ul class="pt-traffic-chart">
            <?php foreach ($traffic['days'] as $date => $count): ?>
            <li>
                <span><?= $this->e($date) ?></span>
                <meter aria-label="Odsłony <?= $this->e($date) ?>" min="0" max="<?= $maximum ?>" value="<?= (int) $count ?>"></meter>
                <strong><?= $formatCount($count) ?></strong>
            </li>
            <?php endforeach ?>
        </ul>
        <p class="pt-help">Licznik zlicza otwarcia stron od uruchomienia statystyk.</p>
    </section>
    <section class="pt-panel" aria-labelledby="dashboard-top">
        <h2 id="dashboard-top">Najczęściej otwierane przez 7 dni</h2>
        <?php if ($traffic['top']): ?>
            <ol class="pt-traffic-top">
            <?php foreach ($traffic['top'] as $row): ?>
                <li><a href="<?= $this->e(CmsSite::pagePath($row)) ?>"><?= $this->e($row['title']) ?></a><strong><?= $formatCount($row['copies']) ?></strong></li>
            <?php endforeach ?>
            </ol>
        <?php else: ?>
            <p class="pt-empty">W tym okresie nie zarejestrowano jeszcze odsłon.</p>
        <?php endif ?>
    </section>
</div>
<?php endif ?>
<div class="pt-columns">
    <article class="pt-panel">
        <h2>Strona główna</h2>
        <p>Edytuj ważne informacje i zarządzaj widocznością bloków.</p>
        <a class="pt-button pt-primary" href="/admin/cms?section=settings">Edytuj stronę główną</a>
    </article>
    <article class="pt-panel">
        <h2>Jadłospis</h2>
        <p>Uzupełnij posiłki na kolejne dni i ustaw godziny.</p>
        <a class="pt-button pt-primary" href="/admin/cms?section=meals">Edytuj jadłospis</a>
    </article>
    <article class="pt-panel">
        <h2>Podstrony</h2>
        <p>Znajdź podstronę, album lub wpis z archiwum.</p>
        <a class="pt-button" href="/admin/cms?section=pages">Otwórz listę podstron</a>
    </article>
    <article class="pt-panel">
        <h2>Media</h2>
        <p>Przejrzyj zdjęcia i dodaj nowe pliki do biblioteki.</p>
        <a class="pt-button" href="/admin/cms?section=media">Otwórz bibliotekę</a>
    </article>
</div>
