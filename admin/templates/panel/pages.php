<?php
$list = $this->pageList;
$custom = $list['rows'] ?? [];
?>
<?php if ($this->pageDeletion): ?>
 <section class="pt-panel" aria-labelledby="delete-title">
  <h2 id="delete-title">Potwierdź usunięcie <span class="pt-count"><?= count($this->pageDeletion) ?></span></h2>
  <p><strong>Tej operacji nie można cofnąć.</strong> Panel usunie także powiązane pozycje menu, przekierowania i odnośniki z wybranych aktualności. Zdjęcia pozostaną w Mediach. Podstrony podrzędne spoza listy zachowają treść i stracą przypisanie do usuwanej strony.</p>
  <ul class="pt-delete-list" tabindex="0" aria-label="Podstrony do usunięcia">
   <?php foreach ($this->pageDeletion as $row): ?>
    <li><strong><?= $this->e($row['title']) ?></strong> <span class="pt-address"><?= $this->e($this->pageLink($row)) ?></span></li>
   <?php endforeach ?>
  </ul>
  <form method="post" class="pt-row-actions" action="<?= $this->e($this->pageListQuery()) ?>">
   <?php $this->csrf() ?>
   <input type="hidden" name="action" value="delete_pages">
   <input type="hidden" name="page_ids_json" value="<?= $this->e(json_encode(array_column($this->pageDeletion, 'id'))) ?>">
   <input type="hidden" name="selection_version" value="<?= hash('sha256', serialize($this->pageDeletion)) ?>">
   <a class="pt-button" href="<?= $this->e($this->pageListQuery()) ?>#own-pages">Anuluj</a>
   <button class="pt-button pt-danger"><?= $this->icon('trash-2') ?> Usuń na stałe</button>
  </form>
 </section>
<?php elseif (!$this->editing): ?>
 <section class="pt-panel" aria-labelledby="own-pages">
  <div class="pt-panel-heading"><h2 id="own-pages">Podstrony i archiwum <span class="pt-count"><?= (int) $list['total'] ?></span></h2></div>
  <p class="pt-help">Znajdź podstronę lub wpis z archiwum. Odnośniki zmienisz w sekcji <a href="/admin/cms?section=menu">Menu</a>.</p>
  <div class="pt-media-filters pt-pages-filters">
   <nav class="pt-segments" aria-label="Kategorie podstron">
    <?php foreach ($this->pageCategoryLabels() as $key => $label): ?>
     <a href="<?= $this->e($this->pageListQuery(['group' => $key === 'all' ? null : $key, 'page' => null])) ?>#own-pages"<?= $list['group'] === $key ? ' aria-current="page"' : '' ?>><?= $this->e($label) ?> <span class="pt-count"><?= $list['counts'][$key] ?></span></a>
    <?php endforeach ?>
   </nav>
   <form class="pt-media-search" method="get" action="/admin/cms#own-pages" role="search">
    <input type="hidden" name="section" value="pages">
    <input type="hidden" name="per_page" value="<?= $list['per_page'] ?>">
    <input type="hidden" name="sort" value="<?= $this->e($list['sort']) ?>">
    <?php if ($list['group'] !== 'all'): ?><input type="hidden" name="group" value="<?= $this->e($list['group']) ?>"><?php endif ?>
    <label class="pt-sr" for="pages-q">Szukaj w tytułach i adresach podstron</label>
    <input id="pages-q" type="search" name="q" value="<?= $this->e($list['q']) ?>" maxlength="100" placeholder="Tytuł lub adres">
    <button class="pt-button"><?= $this->icon('search') ?> Filtruj</button>
    <?php if ($list['q'] !== ''): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->pageListQuery(['q' => null, 'page' => null])) ?>#own-pages">Wyczyść</a><?php endif ?>
   </form>
   <form class="pt-pages-size pt-pages-options" method="get" action="/admin/cms#own-pages" data-media-page-size>
    <input type="hidden" name="section" value="pages">
    <input type="hidden" name="group" value="<?= $this->e($list['group']) ?>">
    <input type="hidden" name="q" value="<?= $this->e($list['q']) ?>">
    <label for="pages-sort">Sortuj
     <select id="pages-sort" name="sort">
      <?php foreach (self::PAGE_SORTS as $value => [$label]): ?>
       <option value="<?= $value ?>"<?= $list['sort'] === $value ? ' selected' : '' ?>><?= $label ?></option>
      <?php endforeach ?>
     </select>
    </label>
    <label for="pages-per-page">Na stronie
     <select id="pages-per-page" name="per_page">
      <?php foreach (self::PAGE_LIMITS as $value => $label): ?>
       <option value="<?= $value ?>"<?= $list['per_page'] === (string) $value ? ' selected' : '' ?>><?= $label ?></option>
      <?php endforeach ?>
     </select>
    </label>
    <button class="pt-button">Zastosuj</button>
   </form>
  </div>
  <?php if ($list['q'] !== '' || $list['group'] !== 'all' || $list['pages'] > 1): ?><p class="pt-muted" role="status"><?= $list['q'] !== '' || $list['group'] !== 'all' ? 'Znaleziono: ' . $this->plural($list['found'], 'podstrona', 'podstrony', 'podstron') . '. ' : '' ?><?= $list['pages'] > 1 ? 'Strona ' . $list['page'] . ' z ' . $list['pages'] . '.' : '' ?></p><?php endif ?>
  <?php if (array_filter($custom, $this->canDeletePage(...))): ?>
   <form id="pages-bulk" class="pt-pages-bulk" method="post" action="<?= $this->e($this->pageListQuery(['review' => 1])) ?>" data-library-selection>
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="delete_page">
    <label class="kubus-check" data-media-select-all-label hidden><input type="checkbox" data-media-select-all> Zaznacz stronę</label>
    <span role="status" data-media-selected></span>
    <button class="pt-button pt-danger" data-media-bulk-submit><?= $this->icon('trash-2') ?> Usuń zaznaczone</button>
   </form>
  <?php endif ?>
  <?php foreach ($custom as $row): $live = (int) $row['is_published'] === 1; $deletable = $this->canDeletePage($row); ?>
   <?php $edit = $this->e($this->pageListQuery(['id' => (int) $row['id']])) . '#editor'; ?>
   <article class="pt-row pt-row-plain kubus-list-row<?= $live ? '' : ' is-hidden' ?>" id="row-<?= (int) $row['id'] ?>">
    <?php if ($deletable): ?>
     <label class="kubus-check pt-page-check">
      <input type="checkbox" name="page_ids[]" form="pages-bulk" value="<?= (int) $row['id'] ?>">
      <span class="pt-sr">Zaznacz <?= $this->e($row['title']) ?></span>
     </label>
    <?php endif ?>
    <div class="pt-row-main">
     <h3><a href="<?= $edit ?>"><?= $this->e($row['title']) ?></a></h3>
     <?php if (!$deletable): ?><span class="pt-muted">Strona systemowa</span><?php endif ?>
     <p class="pt-row-tags">
      <?php if ($row['list_date']): ?>
       <time class="pt-page-date" datetime="<?= $this->e($row['list_date']) ?>"><?= $row['list_date'] === $row['event_date'] ? '' : 'Dodano ' ?><?= date('d.m.Y', strtotime($row['list_date'])) ?></time>
      <?php endif ?>
      <?= $this->menuBadges('page', (int) $row['id']) ?>
      <span class="pt-badge"><?= $this->e($row['page_category_label']) ?></span>
      <span class="pt-address"><?= $this->e($this->pageLink($row)) ?></span>
     </p>
    </div>
    <?php $this->visibilityToggle($row['id'], $live, $row['title']); ?>
    <div class="pt-row-actions">
     <a class="pt-button pt-small" href="<?= $edit ?>">Edytuj</a>
     <a class="pt-button pt-small pt-ghost" href="<?= $this->e($this->pageLink($row)) ?>" target="_blank" rel="noopener" data-live-only<?= $live ? '' : ' hidden' ?>>Podgląd <?= $this->icon('external-link') ?></a>
     <?php if ($deletable): ?>
      <button form="pages-bulk" class="pt-button pt-small pt-danger" name="single_page" value="<?= (int) $row['id'] ?>" aria-label="Usuń podstronę <?= $this->e($row['title']) ?>"><?= $this->icon('trash-2') ?> Usuń</button>
     <?php endif ?>
    </div>
   </article>
  <?php endforeach ?>
  <?php if ($custom): ?><input type="hidden" name="pages_complete" value="1" form="pages-bulk"><?php endif ?>
  <?php if (!$custom): ?><p class="pt-empty"><?= $list['q'] !== '' ? 'Żadna podstrona nie pasuje do „' . $this->e($list['q']) . '”.' : ($list['total'] ? 'Brak podstron w tej kategorii.' : 'Nie masz jeszcze własnych podstron.') ?></p><?php endif ?>
  <?php if ($list['pages'] > 1): ?>
   <nav class="pt-tabs" aria-label="Strony listy podstron">
    <?php if ($list['page'] > 1): ?><a href="<?= $this->e($this->pageListQuery(['page' => $list['page'] - 1 > 1 ? $list['page'] - 1 : null])) ?>#own-pages">← Poprzednia strona</a><?php endif ?>
    <span class="pt-muted">Strona <?= (int) $list['page'] ?> z <?= (int) $list['pages'] ?></span>
    <?php if ($list['page'] < $list['pages']): ?><a href="<?= $this->e($this->pageListQuery(['page' => $list['page'] + 1])) ?>#own-pages">Następna strona →</a><?php endif ?>
   </nav>
  <?php endif ?>
 </section>

<?php elseif ($this->editorAvailable): ?>
<?php require __DIR__ . '/page-editor.php'; ?>
<?php endif ?>
