<?php
$data = $this->statsData;
$tables = ['allPages' => ['Wyświetlenia podstron', 'Strona', 'Każda wersja językowa liczy się osobno. Strona główna, listy (Galeria, FAQ) i własne podstrony też są tutaj.']];
if ($this->eventsActive()) { $tables['allEvents'] = ['Wyświetlenia wydarzeń', 'Wydarzenie', 'Suma wersji polskiej i angielskiej strony wydarzenia.']; }
// Hundreds of pages without a single view would bury the ones that matter.
$showAll = ($_GET['all'] ?? '') === '1';
$statsQuery = '/admin/cms?section=stats' . (isset($_GET['month']) && is_string($_GET['month']) ? '&month=' . rawurlencode($_GET['month']) : '');
?>
<section class="pt-panel" aria-labelledby="stats-month">
 <h2 id="stats-month" class="pt-sr">Wybrany miesiąc</h2>
 <?php $statsBase = '/admin/cms?section=stats&'; $statsAnchor = ''; require __DIR__ . '/stats-summary.php'; ?>
</section>

<?php if ($data['stats']->available): ?>
 <?php foreach ($tables as $key => [$title, $column, $help]): ?>
  <?php $viewed = array_values(array_filter($data[$key], fn($item) => $item['all'] > 0 || $item['views'] > 0 || $item['previous'] > 0)); $silent = count($data[$key]) - count($viewed); $shown = $showAll ? $data[$key] : $viewed; ?>
  <section class="pt-panel" id="<?= $key ?>" aria-labelledby="<?= $key ?>-title">
   <div class="pt-panel-heading"><h2 id="<?= $key ?>-title"><?= $this->e($title) ?> <span class="pt-count"><?= count($shown) ?></span></h2>
    <?php if ($silent && !$showAll): ?><a class="pt-button pt-small" href="<?= $this->e($statsQuery . '&all=1#' . $key) ?>">Pokaż też bez wyświetleń (<?= $silent ?>)</a>
    <?php elseif ($silent): ?><a class="pt-button pt-small" href="<?= $this->e($statsQuery . '#' . $key) ?>">Tylko z wyświetleniami</a><?php endif ?>
   </div>
   <p class="pt-help"><?= $this->e($help) ?><?= $silent && !$showAll ? ' Lista pokazuje pozycje, które ktoś już oglądał.' : '' ?></p>
   <?php if (!$shown): ?><p class="pt-empty">Jeszcze nikt nie oglądał tych stron.</p><?php else: ?>
   <div class="pt-table-wrap">
    <table class="pt-table pt-views-table">
     <thead><tr><th scope="col"><?= $column ?></th><th scope="col" class="pt-num"><?= $this->e(ucfirst($data['stats']->monthName($data['month']))) ?></th><th scope="col" class="pt-num"><?= $this->e(ucfirst($data['stats']->monthName($data['previous']))) ?></th><th scope="col" class="pt-num">Łącznie</th></tr></thead>
     <tbody>
      <?php foreach ($shown as $item): ?>
       <tr>
        <th scope="row">
         <?php if ($item['edit']): ?><a href="<?= $this->e($item['edit']) ?>"><?= $this->e($item['name']) ?></a><?php else: ?><?= $this->e($item['name']) ?><?php endif ?>
         <?php if ($item['meta'] !== ''): ?><small class="pt-muted"><?= $this->e($item['meta']) ?></small><?php endif ?>
         <?php if (!$item['live']): ?><span class="pt-badge pt-badge-draft"><?= $key === 'allEvents' ? 'Nieopublikowane' : 'Ukryta' ?></span><?php endif ?>
        </th>
        <td class="pt-num"><?= $item['views'] ?></td>
        <td class="pt-num"><?= $item['previous'] ?></td>
        <td class="pt-num"><strong><?= $item['all'] ?></strong></td>
       </tr>
      <?php endforeach ?>
     </tbody>
    </table>
   </div>
   <?php endif ?>
  </section>
 <?php endforeach ?>
 <p class="pt-help">Liczymy wyświetlenia stron bez ciasteczek i bez zapisywania adresów IP. Nie liczą się roboty wyszukiwarek, podglądy linków ani wejścia z przeglądarek, w których ktoś zalogował się do panelu. Dni sprzed uruchomienia nowych statystyk mają tylko sumę dzienną.</p>
<?php endif ?>
