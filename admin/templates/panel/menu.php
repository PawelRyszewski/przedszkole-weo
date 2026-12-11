<?php
$where = ['main' => 'Pasek u góry każdej strony. Na telefonie chowa się pod przyciskiem „Menu”.', 'footer' => 'Linki na samym dole stopki, obok praw autorskich.'];
$menus = array_fill_keys(array_keys(CmsSite::MENUS), []);
foreach ($this->records as $row) { if (isset($menus[$row['menu']])) { $menus[$row['menu']][] = $row; } }
$english = in_array('en', CmsSite::LANGUAGES, true);
?>
<?php if (!$this->menuAvailable): ?>
 <section class="pt-panel"><p class="pt-empty">Menu jeszcze nie da się edytować w tej bazie. Uruchom na serwerze <code>php scripts/migrate.php</code>; do tego czasu strona pokazuje dotychczasowe menu.</p></section>
<?php else: ?>
<p class="pt-help pt-menu-intro">Przeciągnij pozycję za uchwyt, żeby zmienić kolejność; zapisuje się od razu. Oczko ukrywa pozycję bez usuwania. <?= $english ? 'Strony serwisu same zmieniają nazwę i adres zależnie od wersji językowej; własną nazwę wpisz w „Edytuj”.' : 'Podstrona w menu ma swój tytuł; inną nazwę wpiszesz w „Edytuj”.' ?></p>
<div class="pt-columns pt-columns-wide pt-menus">
 <?php foreach (CmsSite::MENUS as $menu => $menuName): $items = $menus[$menu]; ?>
  <section class="pt-panel" id="menu-<?= $menu ?>" aria-labelledby="menu-<?= $menu ?>-title">
   <div class="pt-panel-heading"><h2 id="menu-<?= $menu ?>-title"><?= $this->e($menuName) ?> <span class="pt-count"><?= count($items) ?></span></h2></div>
   <p class="pt-help"><?= $this->e($where[$menu]) ?></p>
   <p class="pt-sort-status" data-sort-status role="status" aria-live="polite"></p>
   <?php if (!$items): ?><p class="pt-empty">To menu jest puste<?= $menu === 'footer' ? ', więc stopka nie pokazuje linków na dole.' : '.' ?> Dodaj pozycję poniżej.</p><?php endif ?>
   <div class="pt-menu-list" data-sortable-menu data-menu="<?= $menu ?>">
    <?php foreach ($items as $index => $row): $id = (int) $row['id']; $info = $this->menuItem($row); $live = (int) $row['is_visible'] === 1; $plName = $info['pl'] ?: $info['defaults'][0]; $enName = $info['en'] ?: $info['defaults'][1]; $name = $plName ?: $enName ?: 'pozycja'; ?>
     <article class="pt-menu-item<?= $live ? '' : ' is-hidden' ?>" id="item-<?= $id ?>" data-id="<?= $id ?>">
      <span class="pt-menu-grip" title="Przeciągnij, żeby zmienić kolejność" aria-hidden="true"><?= $this->icon('grip-vertical') ?></span>
      <div class="pt-menu-main">
       <h3><?= $plName !== '' ? $this->e($plName) : '<span class="pt-muted">' . ($english ? 'brak nazwy polskiej' : 'brak nazwy') . '</span>' ?></h3>
       <?php if ($english): ?><p class="pt-menu-en"><span class="pt-lang">EN</span> <?= $enName !== '' ? '<span lang="en">' . $this->e($enName) . '</span>' : '<span class="pt-muted">brak nazwy angielskiej</span>' ?></p><?php endif ?>
       <p class="pt-row-tags"><span class="pt-badge"><?= $this->e($info['type']) ?></span><?php if ($info['address'] !== ''): ?><a class="pt-address" href="<?= $this->e($info['address']) ?>" target="_blank" rel="noopener"><?= $this->e($info['address']) ?> <span aria-hidden="true">↗</span></a><?php endif ?><?= (int) $row['new_tab'] ? '<span class="pt-muted">nowa karta</span>' : '' ?></p>
       <?php foreach ($info['notes'] as $note): ?><p class="pt-menu-note"><?= $this->e($note) ?></p><?php endforeach ?>
      </div>
      <?php $this->visibilityToggle($id, $live, $name . ' (' . $menuName . ')'); ?>
      <div class="pt-menu-tools">
       <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_menu"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="up"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń „<?= $this->e($name) ?>” wyżej"<?= $index === 0 ? ' disabled' : '' ?>>↑</button></form>
       <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_menu"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="down"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń „<?= $this->e($name) ?>” niżej"<?= $index === count($items) - 1 ? ' disabled' : '' ?>>↓</button></form>
      </div>
      <details class="pt-menu-edit">
       <summary class="pt-button pt-small">Edytuj<span class="pt-sr"> „<?= $this->e($name) ?>”</span></summary>
       <form method="post" class="pt-menu-form">
        <?php $this->csrf() ?><input type="hidden" name="action" value="menu_save"><input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($row['kind'] === 'link'): ?>
         <label for="link-<?= $id ?>">Adres linku</label>
         <input id="link-<?= $id ?>" name="link" value="<?= $this->e($row['target']) ?>" maxlength="500" required inputmode="url">
         <label class="pt-check"><input type="checkbox" name="new_tab"<?= (int) $row['new_tab'] ? ' checked' : '' ?>> Otwieraj w nowej karcie</label>
        <?php endif ?>
        <div class="pt-columns">
         <div><label for="label-pl-<?= $id ?>"><?= $english ? 'Nazwa po polsku' : 'Nazwa w menu' ?></label><input id="label-pl-<?= $id ?>" name="label_pl" value="<?= $this->e($row['label_pl']) ?>" maxlength="100" placeholder="<?= $this->e($info['defaults'][0]) ?>"<?= $row['kind'] === 'link' && !$english ? ' required' : '' ?>></div>
         <?php if ($english): ?><div><label for="label-en-<?= $id ?>">Nazwa po angielsku</label><input id="label-en-<?= $id ?>" name="label_en" value="<?= $this->e($row['label_en']) ?>" maxlength="100" placeholder="<?= $this->e($info['defaults'][1]) ?>" lang="en"></div><?php endif ?>
        </div>
        <p class="pt-help"><?= $row['kind'] === 'link' ? ($english ? 'Pozycja pokazuje się w tych wersjach językowych, dla których ma nazwę.' : 'Link potrzebuje nazwy.') : 'Puste pole: nazwa ze strony (widoczna w podpowiedzi).' ?></p>
        <div class="pt-actions">
         <button class="pt-button pt-primary pt-small">Zapisz</button>
         <?php if (!empty($info['page'])): ?><a class="pt-button pt-small pt-ghost" href="/admin/cms?section=pages&id=<?= $info['page'] ?>#editor">Edytuj podstronę</a><?php endif ?>
        </div>
       </form>
       <form method="post" class="pt-menu-delete" data-confirm="Usunąć „<?= $this->e($name) ?>” z menu? Sama strona zostanie."><?php $this->csrf() ?><input type="hidden" name="action" value="menu_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="pt-link-danger">Usuń z menu</button></form>
      </details>
     </article>
    <?php endforeach ?>
   </div>
  </section>
 <?php endforeach ?>
</div>

<form id="add" class="pt-panel pt-menu-add" method="post" action="/admin/cms?section=menu">
 <?php $this->csrf() ?>
 <input type="hidden" name="action" value="menu_add">
 <h2>Dodaj pozycję</h2>
 <div class="pt-columns">
  <div>
   <label for="menu-where">Gdzie</label>
   <select id="menu-where" name="menu">
    <?php foreach (CmsSite::MENUS as $menu => $menuName): ?><option value="<?= $menu ?>"<?= ($_POST['menu'] ?? '') === $menu ? ' selected' : '' ?>><?= $this->e($menuName) ?></option><?php endforeach ?>
   </select>
  </div>
  <div>
   <label for="menu-target">Co ma otwierać</label>
   <select id="menu-target" name="target" required data-menu-target>
    <optgroup label="Strony serwisu">
     <?php foreach (CmsSite::MENU_ROUTES as $route => [$pl]): ?><option value="route:<?= $route ?>"<?= ($_POST['target'] ?? '') === 'route:' . $route ? ' selected' : '' ?>><?= $this->e($route === 'home' ? 'Strona główna' : $pl) ?></option><?php endforeach ?>
    </optgroup>
    <?php if ($this->menuPages): ?>
     <optgroup label="Twoje podstrony">
      <?php foreach ($this->menuPages as $page): ?><option value="page:<?= (int) $page['id'] ?>"<?= ($_POST['target'] ?? '') === 'page:' . (int) $page['id'] ? ' selected' : '' ?>><?= $this->e($page['title'] . ($english ? ' (' . strtoupper($this->pageLanguage($page)) . ')' : '') . ((int) $page['is_published'] === 1 ? '' : ' - ukryta')) ?></option><?php endforeach ?>
     </optgroup>
    <?php endif ?>
    <optgroup label="Inne">
     <option value="link"<?= ($_POST['target'] ?? '') === 'link' ? ' selected' : '' ?>>Własny link (dowolny adres)</option>
    </optgroup>
   </select>
  </div>
 </div>
 <div class="pt-menu-link" data-menu-link>
  <label for="menu-link">Adres linku <span class="pt-muted">(tylko dla „Własny link”)</span></label>
  <input id="menu-link" name="link" value="<?= $this->e(is_string($_POST['link'] ?? null) ? $_POST['link'] : '') ?>" maxlength="500" placeholder="https://… albo /adres-na-tej-stronie" inputmode="url">
  <label class="pt-check"><input type="checkbox" name="new_tab"<?= isset($_POST['new_tab']) ? ' checked' : '' ?>> Otwieraj w nowej karcie</label>
 </div>
 <div class="pt-columns">
  <div><label for="menu-label-pl"><?= $english ? 'Nazwa po polsku' : 'Nazwa w menu' ?></label><input id="menu-label-pl" name="label_pl" maxlength="100" value="<?= $this->e(is_string($_POST['label_pl'] ?? null) ? $_POST['label_pl'] : '') ?>"></div>
  <?php if ($english): ?><div><label for="menu-label-en">Nazwa po angielsku</label><input id="menu-label-en" name="label_en" maxlength="100" lang="en" value="<?= $this->e(is_string($_POST['label_en'] ?? null) ? $_POST['label_en'] : '') ?>"></div><?php endif ?>
 </div>
 <p class="pt-help"><?= $english ? 'Puste nazwy: strona serwisu użyje swojej nazwy w obu językach, a podstrona swojego tytułu w swoim języku. Pozycja bez nazwy w danym języku nie pokazuje się w tej wersji strony, więc dla polskiej podstrony w angielskim menu wpisz nazwę angielską. Link potrzebuje nazwy.' : 'Puste pole: podstrona użyje swojego tytułu. Własny link potrzebuje nazwy.' ?></p>
 <button class="pt-button pt-primary">Dodaj do menu</button>
</form>
<?php endif ?>
