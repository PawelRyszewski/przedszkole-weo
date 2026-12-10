<?php
// Shared by the dashboard and the statistics section: month navigation, totals and the daily chart.
$data = $this->statsData;
$stats = $data['stats'];
$month = $data['month'];
$monthLink = fn(DateTimeImmutable $value) => $statsBase . 'month=' . $value->format('Y-m') . $statsAnchor;
$max = max(1, ...array_map('intval', array_values($data['daily'])));
$change = $data['previousTotal'] > 0 && !$data['isCurrent'] ? (int) round(($data['total'] - $data['previousTotal']) / $data['previousTotal'] * 100) : null;
$todayNumber = $data['isCurrent'] ? (int) $stats->today->format('j') : 0;
?>
<?php if (!$stats->available): ?>
 <p class="pt-alert pt-alert-error">Statystyki pojawią się po uruchomieniu na serwerze polecenia <code>php scripts/migrate.php</code>.</p>
<?php else: ?>
 <nav class="pt-month-nav" aria-label="Wybór miesiąca">
  <?php if ($data['hasPrevious']): ?><a class="pt-button pt-small pt-ghost" href="<?= $this->e($monthLink($data['previous'])) ?>">← <?= $this->e($stats->monthName($data['previous'])) ?></a><?php else: ?><span></span><?php endif ?>
  <h3 class="pt-month-title"><?= $this->e(ucfirst($stats->monthName($month))) ?></h3>
  <?php if ($data['hasNext']): ?><a class="pt-button pt-small pt-ghost" href="<?= $this->e($monthLink($month->modify('first day of next month'))) ?>"><?= $this->e($stats->monthName($month->modify('first day of next month'))) ?> →</a><?php else: ?><span></span><?php endif ?>
 </nav>
 <div class="pt-stats pt-stats-views">
  <div class="pt-stat"><strong><?= number_format($data['total'], 0, ',', ' ') ?></strong><span><?= $data['isCurrent'] ? 'wyświetleń w tym miesiącu' : 'wyświetleń w miesiącu' ?></span></div>
  <div class="pt-stat"><strong><?= number_format($data['previousTotal'], 0, ',', ' ') ?></strong><span>w poprzednim miesiącu (<?= $this->e($stats->monthName($data['previous'])) ?>)<?php if ($change !== null): ?><em class="pt-change <?= $change >= 0 ? 'is-up' : 'is-down' ?>"><?= $change >= 0 ? '▲ +' : '▼ ' ?><?= $change ?>%</em><?php endif ?></span></div>
  <?php if ($data['today'] !== null): ?>
   <div class="pt-stat"><strong><?= number_format($data['today'], 0, ',', ' ') ?></strong><span>dzisiaj</span></div>
  <?php endif ?>
  <div class="pt-stat"><strong><?= number_format($data['average'], $data['average'] < 10 && $data['average'] > 0 ? 1 : 0, ',', ' ') ?></strong><span>średnio dziennie<?= $data['best'] ? ' · najwięcej ' . $this->e($stats->dayName($data['best'][0])) . ': ' . $data['best'][1] : '' ?></span></div>
 </div>
 <figure class="pt-chart">
  <figcaption class="pt-chart-caption">Wyświetlenia w kolejnych dniach (<?= $this->e($stats->monthName($month)) ?>)<span class="pt-muted"> · najwięcej: <?= $max ?></span></figcaption>
  <ol class="pt-chart-bars">
   <?php foreach ($data['daily'] as $day => $views): $date = $month->setDate((int) $month->format('Y'), (int) $month->format('n'), $day); $label = $this->e($stats->dayName($date)) . ': ' . ($views === null ? 'jeszcze nie minął' : $this->views($views)); ?>
    <li class="pt-bar<?= $views === null ? ' is-future' : '' ?><?= $day === $todayNumber ? ' is-today' : '' ?>" title="<?= $label ?>">
     <span class="pt-bar-fill" style="--h: <?= $views ? max(2, round($views / $max * 100)) : 0 ?>%"></span>
     <span class="pt-bar-day<?= $day === 1 || $day % 5 === 0 || $day === $todayNumber ? '' : ' is-minor' ?>" aria-hidden="true"><?= $day ?></span>
     <span class="pt-sr"><?= $label ?></span>
    </li>
   <?php endforeach ?>
  </ol>
 </figure>
 <details class="pt-chart-table">
  <summary>Pokaż liczby dla każdego dnia</summary>
  <table class="pt-table">
   <thead><tr><th scope="col">Dzień</th><th scope="col">Wyświetlenia</th></tr></thead>
   <tbody>
    <?php foreach ($data['daily'] as $day => $views): if ($views === null) { continue; } ?>
     <tr><td><?= $this->e($stats->dayName($month->setDate((int) $month->format('Y'), (int) $month->format('n'), $day))) ?></td><td><?= $views ?></td></tr>
    <?php endforeach ?>
   </tbody>
  </table>
 </details>
 <div class="pt-columns pt-top-lists">
  <?php $topLists = ['topEvents' => ['Najpopularniejsze wydarzenia', 'Nikt jeszcze nie oglądał wydarzeń w tym miesiącu.'], 'topPages' => ['Najpopularniejsze podstrony', 'Brak wyświetleń podstron w tym miesiącu.']]; if (!$this->eventsActive()) { unset($topLists['topEvents']); } ?>
  <?php foreach ($topLists as $key => [$title, $empty]): $top = $data[$key]; $topMax = max(1, ...array_map(fn($item) => $item['views'], $top ?: [['views' => 1]])); ?>
   <section class="pt-top" aria-label="<?= $this->e($title) ?>">
    <h3><?= $this->e($title) ?></h3>
    <?php if (!$top): ?><p class="pt-empty"><?= $this->e($empty) ?></p><?php else: ?>
     <ol class="pt-top-list">
      <?php foreach ($top as $item): ?>
       <li>
        <span class="pt-top-name"><?php if ($item['edit']): ?><a href="<?= $this->e($item['edit']) ?>"><?= $this->e($item['name']) ?></a><?php else: ?><?= $this->e($item['name']) ?><?php endif ?><?php if ($item['meta'] !== ''): ?> <small class="pt-muted"><?= $this->e($item['meta']) ?></small><?php endif ?></span>
        <span class="pt-top-count"><?= $this->views($item['views']) ?></span>
        <span class="pt-top-bar" aria-hidden="true"><span style="--w: <?= round($item['views'] / $topMax * 100) ?>%"></span></span>
       </li>
      <?php endforeach ?>
     </ol>
    <?php endif ?>
   </section>
  <?php endforeach ?>
 </div>
<?php endif ?>
