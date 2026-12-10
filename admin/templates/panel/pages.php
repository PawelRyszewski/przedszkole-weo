<?php
$list = $this->pageList;
$custom = $list['rows'] ?? [];
$status = fn($row) => '<span class="pt-badge ' . ((int) $row['is_published'] === 1 ? 'pt-badge-live">Widoczna' : 'pt-badge-draft">Ukryta') . '</span>';
?>
<?php if (!$this->editing): ?>
 <section class="pt-panel" aria-labelledby="own-pages">
  <div class="pt-panel-heading"><h2 id="own-pages">Podstrony i archiwum <span class="pt-count"><?= (int) $list['total'] ?></span></h2><a class="pt-button pt-small" href="/admin/cms?section=pages&new=1#editor">Dodaj podstronę</a></div>
  <p class="pt-help">Znajdź podstronę, album lub wpis z archiwum. Odnośniki zmienisz w sekcji <a href="/admin/cms?section=menu">Menu</a>.</p>
  <div class="pt-media-filters">
   <nav class="pt-segments" aria-label="Rodzaj podstron">
    <?php foreach (self::PAGE_GROUPS as $key => $label): if ($key !== 'all' && !$list['counts'][$key] && $list['group'] !== $key) { continue; } ?>
     <a href="<?= $this->e($this->pageListQuery(['group' => $key === 'all' ? null : $key, 'page' => null])) ?>#own-pages"<?= $list['group'] === $key ? ' aria-current="page"' : '' ?>><?= $label ?> <span class="pt-count"><?= $list['counts'][$key] ?></span></a>
    <?php endforeach ?>
   </nav>
   <form class="pt-media-search" method="get" action="/admin/cms#own-pages" role="search">
    <input type="hidden" name="section" value="pages">
    <?php if ($list['group'] !== 'all'): ?><input type="hidden" name="group" value="<?= $this->e($list['group']) ?>"><?php endif ?>
    <?php if ($this->pageGroups): ?>
     <label class="pt-sr" for="page-group-filter">Grupa podstron</label>
     <select id="page-group-filter" name="page_group">
      <option value="">Wszystkie grupy</option>
      <?php foreach ($this->pageGroups as $groupId => $groupName): ?>
       <option value="<?= (int) $groupId ?>"<?= $list['page_group'] === (int) $groupId ? ' selected' : '' ?>><?= $this->e($groupName) ?></option>
      <?php endforeach ?>
     </select>
    <?php endif ?>
    <label class="pt-sr" for="pages-q">Szukaj w tytułach i adresach podstron</label>
    <input id="pages-q" type="search" name="q" value="<?= $this->e($list['q']) ?>" maxlength="100" placeholder="Szukaj po tytule lub adresie">
    <button class="pt-button"><?= $this->icon('search') ?> Filtruj</button>
    <?php if ($list['q'] !== '' || $list['page_group']): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->pageListQuery(['q' => null, 'page_group' => null, 'page' => null])) ?>#own-pages">Wyczyść</a><?php endif ?>
   </form>
  </div>
  <?php if ($list['q'] !== '' || $list['group'] !== 'all' || $list['page_group'] || $list['pages'] > 1): ?><p class="pt-muted" role="status"><?= $list['q'] !== '' || $list['group'] !== 'all' || $list['page_group'] ? 'Znaleziono: ' . $this->plural($list['found'], 'podstrona', 'podstrony', 'podstron') . '. ' : '' ?><?= $list['pages'] > 1 ? 'Strona ' . $list['page'] . ' z ' . $list['pages'] . '.' : '' ?></p><?php endif ?>
  <?php foreach ($custom as $row): $live = (int) $row['is_published'] === 1; ?>
   <article class="pt-row pt-row-plain kubus-list-row<?= $live ? '' : ' is-hidden' ?>" id="row-<?= (int) $row['id'] ?>">
    <div class="pt-row-main">
     <h3><a href="/admin/cms?section=pages&id=<?= (int) $row['id'] ?>#editor"><?= $this->e($row['title']) ?></a></h3>
     <p class="pt-row-tags"><?= str_replace('<span class="pt-badge', '<span data-status data-live-text="Widoczna" data-hidden-text="Ukryta" class="pt-badge', $status($row)) ?><?= $this->menuBadges('page', (int) $row['id']) ?><?php if (isset($this->pageGroups[$row['page_group_id']])): ?><span class="pt-badge"><?= $this->e($this->pageGroups[$row['page_group_id']]) ?></span><?php endif ?><span class="pt-address"><?= $this->e($this->pageLink($row)) ?></span></p>
    </div>
    <?php $this->visibilityToggle($row['id'], $live, $row['title']); ?>
    <div class="pt-row-actions">
     <a class="pt-button pt-small" href="/admin/cms?section=pages&id=<?= (int) $row['id'] ?>#editor">Edytuj</a>
     <a class="pt-button pt-small pt-ghost" href="<?= $this->e($this->pageLink($row)) ?>" target="_blank" rel="noopener" data-live-only<?= $live ? '' : ' hidden' ?>>Podgląd ↗</a>
    </div>
   </article>
  <?php endforeach ?>
  <?php if (!$custom): ?><p class="pt-empty"><?= $list['q'] !== '' ? 'Żadna podstrona nie pasuje do „' . $this->e($list['q']) . '”.' : ($list['total'] ? 'Brak podstron w tej grupie.' : 'Nie masz jeszcze własnych podstron.') ?></p><?php endif ?>
  <?php if ($list['pages'] > 1): ?>
   <nav class="pt-tabs" aria-label="Strony listy podstron">
    <?php if ($list['page'] > 1): ?><a href="<?= $this->e($this->pageListQuery(['page' => $list['page'] - 1 > 1 ? $list['page'] - 1 : null])) ?>#own-pages">← Poprzednia strona</a><?php endif ?>
    <?php if ($list['page'] < $list['pages']): ?><a href="<?= $this->e($this->pageListQuery(['page' => $list['page'] + 1])) ?>#own-pages">Następna strona →</a><?php endif ?>
   </nav>
  <?php endif ?>
 </section>

<?php elseif ($this->editorAvailable): ?>
<?php require __DIR__ . '/page-editor.php'; ?>
<?php endif ?>
