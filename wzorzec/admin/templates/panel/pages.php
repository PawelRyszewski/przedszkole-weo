<?php
$list = $this->pageList;
$custom = $list['rows'] ?? [];
// Site pages of the CMS that this site does not publish (e.g. club pages) stay folded away.
$usedRoutes = []; $unusedRoutes = [];
foreach (array_keys(self::ROUTE_PAGES) as $route) {
    $live = array_filter([$this->routeRecord($route, 'pl'), $this->routeRecord($route, 'en')], fn($row) => $row && (int) $row['is_published'] === 1);
    if ($live) { $usedRoutes[] = $route; } else { $unusedRoutes[] = $route; }
}
$filtered = ($list['group'] ?? 'all') !== 'all' || ($list['q'] ?? '') !== '' || ($list['page'] ?? 1) > 1;
$status = fn($row) => '<span class="pt-badge ' . ((int) $row['is_published'] === 1 ? 'pt-badge-live">Widoczna' : 'pt-badge-draft">Ukryta') . '</span>';
$sections = ['events' => 'wydarzenia', 'gallery' => 'zdjęcia w galerii', 'faq' => 'pytania FAQ'];
// One row per site page: both language versions with their current addresses.
$routeRow = function ($route) use ($sections) {
    [$name, $where, $kind, $section] = self::ROUTE_PAGES[$route];
    $versions = array_filter(['pl' => $this->routeRecord($route, 'pl'), 'en' => $this->routeRecord($route, 'en')]);
    ?>
    <article class="pt-row pt-row-plain pt-page-row">
     <span class="pt-order" aria-hidden="true"><?= $this->e(mb_substr($name, 0, 1)) ?></span>
     <div class="pt-row-main">
      <h3><?= $this->e($name) ?></h3>
      <?php $linkedPage = $versions['pl'] ?? reset($versions); if ($badges = ($linkedPage ? $this->menuBadges('page', (int)$linkedPage['id']) : '') ?: $this->menuBadges('route', $route)): ?><p class="pt-row-tags"><?= $badges ?></p><?php endif ?>
      <?php if ($kind === 'list'): ?><p class="pt-muted pt-row-note">Treść tworzą <a href="/admin/cms?section=<?= $section ?>"><?= $sections[$route] ?></a>. Tu ustawiasz adres i SEO.</p><?php endif ?>
     </div>
     <ul class="pt-versions">
      <?php foreach ($versions as $lang => $row): $live = (int) $row['is_published'] === 1; $version = $name . ' (' . strtoupper($lang) . ')'; ?>
       <li class="pt-version pt-version-cols<?= $live ? '' : ' is-hidden' ?>" id="row-<?= (int) $row['id'] ?>">
        <span class="pt-lang" title="<?= $lang === 'en' ? 'Wersja angielska' : 'Wersja polska' ?>"><?= strtoupper($lang) ?></span>
        <a class="pt-address" href="<?= $this->e($this->pageLink($row)) ?>" target="_blank" rel="noopener"><?= $this->e($this->pageLink($row)) ?> <span aria-hidden="true">↗</span></a>
        <?php $this->viewsCell($row['id']); ?>
        <?php if ($kind === 'list'): ?>
         <span class="pt-eye pt-eye-static<?= $live ? ' is-live' : '' ?>" title="Widoczność tej wersji listy."><?= $this->icon('eye') ?><span class="pt-eye-text"><?= $live ? 'Widoczna na stronie' : 'Ukryta' ?></span></span>
        <?php else: $this->visibilityToggle($row['id'], $live, $version); endif ?>
        <a class="pt-button pt-small" href="/admin/cms?section=pages&id=<?= (int) $row['id'] ?>#editor" aria-label="Edytuj <?= $this->e($version) ?>">Edytuj</a>
       </li>
      <?php endforeach ?>
     </ul>
    </article>
    <?php
};
?>
<?php if (!$this->editing): ?>
 <?php if (!$filtered): ?>
 <section class="pt-panel" aria-labelledby="club-pages">
  <h2 id="club-pages">Strony serwisu</h2>
  <p class="pt-help">Stałe strony serwisu: każda wersja językowa ma własny adres i ustawienia SEO. Po zmianie adresu menu i stopka od razu prowadzą pod nowy, a stary adres nadal działa. Oczko pokazuje lub ukrywa wersję strony jednym kliknięciem. Znaczki „Menu główne” i „Stopka” mówią, gdzie strona jest podlinkowana; zmienisz to w sekcji <a href="/admin/cms?section=menu">Menu</a> albo w grupie „Menu” edytora.</p>
  <div class="pt-list-head pt-version-cols pt-version-head" aria-hidden="true"><span>Wersja</span><span>Adres</span><span>Wyświetlenia</span><span>Widoczność na stronie</span><span></span></div>
  <?php foreach ($usedRoutes as $route) { $routeRow($route); } ?>
  <?php if ($unusedRoutes): ?>
   <details class="pt-unused">
    <summary>Nieużywane strony systemu <span class="pt-count"><?= count($unusedRoutes) ?></span></summary>
    <p class="pt-help">Strony wbudowane w system, których ten serwis nie publikuje. Pozostają ukryte, dopóki nie włączysz ich oczkiem.</p>
    <?php foreach ($unusedRoutes as $route) { $routeRow($route); } ?>
   </details>
  <?php endif ?>
 </section>
 <?php endif ?>

 <section class="pt-panel" aria-labelledby="own-pages">
  <div class="pt-panel-heading"><h2 id="own-pages">Twoje podstrony <span class="pt-count"><?= (int) $list['total'] ?></span></h2><a class="pt-button pt-small" href="/admin/cms?section=pages&new=1#editor">Dodaj podstronę</a></div>
  <p class="pt-help">Oferta, usługi, artykuły lokalne, albumy i sekcje strony głównej. Do menu lub stopki dodasz je w edytorze (grupa „Menu”) albo w sekcji <a href="/admin/cms?section=menu">Menu</a>; sekcje o adresie sekcja-* pojawiają się na stronie głównej.</p>
  <div class="pt-media-filters">
   <nav class="pt-segments" aria-label="Rodzaj podstron">
    <?php foreach (self::PAGE_GROUPS as $key => $label): if ($key !== 'all' && !$list['counts'][$key] && $list['group'] !== $key) { continue; } ?>
     <a href="<?= $this->e($this->pageListQuery(['group' => $key === 'all' ? null : $key, 'page' => null])) ?>#own-pages"<?= $list['group'] === $key ? ' aria-current="page"' : '' ?>><?= $label ?> <span class="pt-count"><?= $list['counts'][$key] ?></span></a>
    <?php endforeach ?>
   </nav>
   <form class="pt-media-search" method="get" action="/admin/cms#own-pages" role="search">
    <input type="hidden" name="section" value="pages">
    <?php if ($list['group'] !== 'all'): ?><input type="hidden" name="group" value="<?= $this->e($list['group']) ?>"><?php endif ?>
    <label class="pt-sr" for="pages-q">Szukaj w tytułach i adresach podstron</label>
    <input id="pages-q" type="search" name="q" value="<?= $this->e($list['q']) ?>" maxlength="100" placeholder="Szukaj po tytule lub adresie">
    <button class="pt-button"><?= $this->icon('search') ?> Szukaj</button>
    <?php if ($list['q'] !== ''): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->pageListQuery(['q' => null, 'page' => null])) ?>#own-pages">Wyczyść</a><?php endif ?>
   </form>
  </div>
  <?php if ($list['q'] !== '' || $list['group'] !== 'all' || $list['pages'] > 1): ?><p class="pt-muted" role="status"><?= $list['q'] !== '' || $list['group'] !== 'all' ? 'Znaleziono: ' . $this->plural($list['found'], 'podstrona', 'podstrony', 'podstron') . '. ' : '' ?><?= $list['pages'] > 1 ? 'Strona ' . $list['page'] . ' z ' . $list['pages'] . '.' : '' ?></p><?php endif ?>
  <?php if ($custom): ?><div class="pt-list-head pt-row-cols pt-custom-cols" aria-hidden="true"><span></span><span>Podstrona</span><span>Wyświetlenia</span><span>Widoczność na stronie</span><span></span></div><?php endif ?>
  <?php foreach ($custom as $row): $live = (int) $row['is_published'] === 1; ?>
   <article class="pt-row pt-row-plain pt-row-cols pt-custom-cols<?= $live ? '' : ' is-hidden' ?>" id="row-<?= (int) $row['id'] ?>">
    <span class="pt-lang"><?= $this->e(strtoupper(CmsContent::languageForCategory((int) $row['category']) ?? 'inny')) ?></span>
    <div class="pt-row-main">
     <h3><a href="/admin/cms?section=pages&id=<?= (int) $row['id'] ?>#editor"><?= $this->e($row['title']) ?></a></h3>
     <p class="pt-row-tags"><?= str_replace('<span class="pt-badge', '<span data-status data-live-text="Widoczna" data-hidden-text="Ukryta" class="pt-badge', $status($row)) ?><?= $this->menuBadges('page', (int) $row['id']) ?><span class="pt-address">/<?= $this->e($row['url']) ?></span></p>
    </div>
    <?php $this->viewsCell($row['id']); ?>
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
 <?php
 $isNew = empty($this->record['id']);
 $route = $isNew ? null : ($this->pageById($this->record['id'])['route'] ?? null);
 $kind = $route ? self::ROUTE_PAGES[$route][2] : 'custom';
 $showTitle = $kind !== 'list' || $route === 'gallery';
 $language = $this->recordLanguage();
 $suffix = $language === 'en' ? ' (EN)' : ($language === 'pl' ? ' (PL)' : '');
 $defaults = $this->seoDefaults($this->record + ['category' => 0, 'title' => '']);
 ?>
 <a class="pt-back" href="/admin/cms?section=pages">← Wszystkie podstrony</a>
 <form id="editor" class="pt-editor" method="post">
  <?php $this->csrf() ?>
  <input type="hidden" name="action" value="page">
  <input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
  <h2><?= $isNew ? 'Nowa podstrona' : 'Edycja: ' . $this->e($route ? self::ROUTE_PAGES[$route][0] : $this->record['title']) . $suffix ?></h2>

  <?php $this->seoBlock([[
      'lang' => null,
      'fields' => ['title_seo', 'description', 'keywords'],
      'values' => [(string) ($this->record['title_seo'] ?? ''), (string) ($this->record['description'] ?? ''), (string) ($this->record['keywords'] ?? '')],
      'defaults' => $defaults,
      'path' => $isNew ? '/' : $this->pageLink($this->record),
      'slugSource' => '#url',
      'titleSource' => $showTitle && !in_array($route, ['events', 'faq'], true) ? '#title' : null,
  ]], 'Tak strona może wyglądać w wynikach Google. Puste pole: strona użyje tekstu podpowiedzi z tego pola.'); ?>

  <?php $this->groupStart($showTitle ? 'Nazwa i adres' : 'Adres', 'page-address') ?>
   <div class="pt-columns">
    <?php if ($showTitle): ?>
     <div><label for="title">Tytuł strony</label><input id="title" name="title" value="<?= $this->field('title') ?>" maxlength="255" required<?= $isNew ? ' data-slug-source' : '' ?>><p class="pt-help">Nagłówek widoczny na stronie.</p></div>
    <?php endif ?>
    <div>
     <label for="url">Adres strony</label>
     <div class="pt-prefixed"><span>/</span><input id="url" name="url" value="<?= $this->field('url') ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="160" required data-slug-target<?= $isNew ? '' : ' data-slug-locked' ?> aria-describedby="url-help"></div>
     <p class="pt-help" id="url-help"><?php if ($route): ?>Małe litery, cyfry i myślniki. Menu, stopka i linki na stronie od razu użyją nowego adresu; stary nadal działa i wskazuje wyszukiwarkom nowy.<?= $route === 'events' ? ' Strony wydarzeń mają adres /' . $this->field('url') . '/nazwa-wydarzenia.' : '' ?><?php else: ?>Małe litery, cyfry i myślniki, np. zasady-wejscia.<?php endif ?></p>
    </div>
   </div>
   <?php if ($kind !== 'list'): ?><label for="content_short">Krótki opis <span class="pt-muted">(opcjonalnie)</span></label><textarea id="content_short" name="content_short" rows="2" maxlength="400" aria-describedby="content_short-help"><?= $this->field('content_short') ?></textarea><p class="pt-help" id="content_short-help">Jedno lub dwa zdania. Pokazuje się pod nagłówkiem głównych podstron i na kartach usług w Ofercie; puste pole: strona użyje opisu z ustawień SEO.</p><?php endif ?>
   <?php if (!$route): ?>
    <label for="language">Język strony</label>
    <select name="language" id="language">
     <?php if ($language === 'current'): ?><option value="current" selected>Bez zmian (inny język)</option><?php endif ?>
     <option value="pl"<?= $language === 'pl' ? ' selected' : '' ?>>Polski</option>
     <option value="en"<?= $language === 'en' ? ' selected' : '' ?>>English</option>
    </select>
   <?php endif ?>
  <?php $this->groupEnd() ?>

  <?php if ($kind === 'list'): ?>
   <p class="pt-note">Treść tej strony tworzą <a href="/admin/cms?section=<?= self::ROUTE_PAGES[$route][3] ?>"><?= ['events' => 'wydarzenia', 'gallery' => 'zdjęcia w galerii', 'faq' => 'pytania FAQ'][$route] ?></a>. Ta strona jest zawsze widoczna.</p>
  <?php else: ?>
   <?php $this->groupStart('Treść', 'page-content') ?>
    <label for="content" class="pt-sr">Treść strony</label>
    <textarea class="cms-editor" name="content" id="content" rows="16"><?= $this->field('content') ?></textarea>
   <?php $this->groupEnd() ?>
  <?php endif ?>
  <?php if (CmsSite::menuRows() !== null): $places = $isNew ? [] : ($route ? $this->menuPlaces('route', $route) : $this->menuPlaces('page', (int) $this->record['id'])); ?>
   <?php $this->groupStart('Menu', 'page-menu', true, $places ? 'w: ' . implode(', ', array_map(fn($menu) => CmsSite::MENUS[$menu], array_keys($places))) : 'poza menu') ?>
    <input type="hidden" name="menu_fields" value="1">
    <div class="pt-checks">
     <?php foreach (CmsSite::MENUS as $menu => $menuName): $checked = isset($_POST['menu_fields']) ? isset($_POST['menu_' . $menu]) : isset($places[$menu]); ?>
      <label><input type="checkbox" name="menu_<?= $menu ?>"<?= $checked ? ' checked' : '' ?>> Pokaż w: <?= $this->e($menuName) ?><?= isset($places[$menu]) && !$places[$menu] ? ' (pozycja ukryta)' : '' ?></label>
     <?php endforeach ?>
    </div>
    <p class="pt-help"><?= $route ? 'Dotyczy obu wersji językowych: menu użyje nazwy i adresu strony w języku odwiedzającego.' : 'Nowa pozycja trafia na koniec menu wersji ' . ($language === 'en' ? 'angielskiej' : 'polskiej') . ' z tytułem strony jako nazwą.' ?> Kolejność, własne nazwy i nazwę w drugim języku ustawisz w sekcji <a href="/admin/cms?section=menu">Menu</a>.</p>
   <?php $this->groupEnd() ?>
  <?php endif ?>
  <?php $this->groupStart('Hierarchia i zdjęcie', 'page-details') ?>
   <input type="hidden" name="noindex_fields" value="1"><label class="pt-check"><input type="checkbox" name="noindex" value="1"<?= !empty($_POST['noindex_fields']) ? (isset($_POST['noindex']) ? ' checked' : '') : (!empty($this->record['is_hide']) ? ' checked' : '') ?>> Nie indeksuj tej strony w wyszukiwarkach</label><p class="pt-help">Przydatne dla archiwalnych lub podobnych treści regionalnych. Strona nadal jest dostępna dla odwiedzających.</p>
   <?php if(!empty($this->record['public_path'])): ?><p class="pt-help">Zachowany publiczny adres: <strong><?= $this->e($this->record['public_path']) ?></strong>. Identyfikator CMS nie zmienia tego adresu.</p><?php endif ?>
   <label for="parent_id">Strona nadrzędna</label><select id="parent_id" name="parent_id"><option value="0">Brak (strona główna struktury)</option>
   <?php foreach ($this->records as $parent): if ((int)$parent['id'] === (int)($this->record['id'] ?? 0)) { continue; } ?><option value="<?= (int)$parent['id'] ?>"<?= (int)($_POST['parent_id'] ?? $this->record['parent_id'] ?? 0) === (int)$parent['id'] ? ' selected' : '' ?>><?= $this->e($parent['title']) ?></option><?php endforeach ?>
   </select><p class="pt-help">Buduje submenu i ścieżkę nawigacji. Aby wyświetlić submenu, dodaj rodzica i dzieci w sekcji Menu.</p>
   <?php $this->mediaField('page_image', $_POST['page_image'] ?? $this->record['img'] ?? '', 'Zdjęcie strony', 'image', 'Wybierz zdjęcie z biblioteki lub wgraj własne.'); ?>
   <label for="page_image_alt">Opis zdjęcia (ALT)</label><input id="page_image_alt" name="page_image_alt" value="<?= $this->e($_POST['page_image_alt'] ?? $this->record['img_title'] ?? '') ?>" maxlength="255">
  <?php $this->groupEnd() ?>
  <div class="pt-savebar">
   <?php if ($kind !== 'list'): ?><label class="pt-switch"><input type="checkbox" name="is_published"<?= !empty($this->record['is_published']) || $isNew ? ' checked' : '' ?>><span>Pokaż na stronie</span></label><?php endif ?>
   <div class="pt-actions">
    <?php if (!$isNew && !empty($this->record['is_published'])): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->pageLink($this->pageById($this->record['id']) ?? $this->record)) ?>" target="_blank" rel="noopener">Podgląd ↗</a><?php endif ?>
    <a class="pt-button pt-ghost" href="/admin/cms?section=pages">Anuluj</a>
    <button class="pt-button pt-primary">Zapisz stronę</button>
   </div>
  </div>
 </form>
 <?php if (!$isNew && !$route): ?>
  <form method="post" class="pt-danger-zone" data-confirm="Usunąć podstronę „<?= $this->field('title') ?>”? Jej adres przestanie działać.">
   <?php $this->csrf() ?><input type="hidden" name="action" value="delete_page"><input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
   <p><strong>Usuń podstronę</strong><br><span class="pt-muted">Adres przestanie działać. Zamiast tego możesz ją ukryć.</span></p>
   <button class="pt-button pt-danger">Usuń podstronę</button>
  </form>
 <?php endif ?>
<?php endif ?>
