<?php
$media = $this->media;
$accept = 'image/svg+xml,image/png,image/jpeg,image/webp,image/avif,audio/mpeg,audio/ogg,.svg,.png,.jpg,.jpeg,.webp,.avif,.mp3,.opus';
$filters = ['all' => 'Wszystkie', 'image' => 'Obrazy', 'audio' => 'Muzyka', 'unused' => 'Nieużywane'];
?>
<?php if (!$media['available']): ?>
 <section class="pt-panel"><p class="pt-empty">Biblioteka mediów jeszcze nie istnieje w tej bazie. Uruchom na serwerze <code>php scripts/migrate.php</code>, a pliki używane przez stronę same do niej trafią.</p></section>
<?php else: ?>
<form id="upload" class="pt-panel" method="post" enctype="multipart/form-data" action="/admin/cms?section=media" data-media-upload data-max-image="<?= CmsMedia::MAX_IMAGE_BYTES ?>" data-max-audio="<?= CmsMedia::MAX_AUDIO_BYTES ?>">
 <?php $this->csrf() ?>
 <input type="hidden" name="action" value="media_upload">
 <h2>Wgraj pliki</h2>
 <label class="pt-drop" for="media-files" data-media-drop>
  <?= $this->icon('upload') ?>
  <strong>Przeciągnij pliki tutaj</strong>
  <span>albo kliknij, żeby wybrać z dysku. Obrazy SVG, PNG, JPG, WebP, AVIF i muzyka MP3 lub Opus, do 25 plików naraz.</span>
  <input id="media-files" type="file" name="files[]" multiple accept="<?= $accept ?>" required data-media-input>
 </label>
  <label for="upload-category">Kategoria wgrywanych plików</label>
 <select id="upload-category" name="media_category">
  <option value="0">Bez kategorii</option>
  <?php $this->categoryOptions($media['category']); ?>
 </select>
 <ul class="pt-drop-list pt-upload-list" data-media-list hidden aria-label="Wybrane pliki"></ul>
 <p class="pt-alert pt-alert-error" data-media-error hidden></p>
 <button class="pt-button pt-primary" data-media-submit>Wgraj do biblioteki</button>
 <p class="pt-help">JPG i PNG zapisujemy jako WebP; obrazy szersze niż 1920 px zmniejszamy, węższe tylko zmieniają format. SVG czyścimy z elementów, które mogłyby uruchomić skrypt. AVIF, MP3 i Opus zostają w swoim formacie. Obraz do <?= intdiv(CmsMedia::MAX_IMAGE_BYTES, 1048576) ?> MB, muzyka do <?= intdiv(CmsMedia::MAX_AUDIO_BYTES, 1048576) ?> MB, ale nie więcej niż pozwala serwer (<?= $this->e($this->serverUploadLimit()) ?> na plik).</p>
</form>

<details class="pt-panel pt-media-categories" id="media-categories"<?= in_array($_POST['action'] ?? '', ['media_category_save', 'media_category_remove'], true) ? ' open' : '' ?>>
 <summary>Zarządzaj kategoriami</summary>
 <form method="post" class="pt-category-row">
  <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_save">
  <div><label for="category-new">Nazwa nowej kategorii</label><input id="category-new" name="category_name" maxlength="100" required></div>
  <button class="pt-button pt-primary">Dodaj kategorię</button>
 </form>
 <?php foreach ($this->mediaCategories() as $category): $cid = (int) $category['id']; ?>
  <?php if ($category['system_key'] !== null): ?>
   <p><?= $this->e($category['name']) ?> <span class="pt-muted">(kategoria systemowa)</span></p>
  <?php else: ?>
   <div class="pt-category-row">
    <form method="post" class="pt-category-row">
     <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_save"><input type="hidden" name="id" value="<?= $cid ?>">
     <div><label for="category-<?= $cid ?>">Nazwa kategorii</label><input id="category-<?= $cid ?>" name="category_name" value="<?= $this->e($category['name']) ?>" maxlength="100" required></div>
     <button class="pt-button">Zapisz nazwę</button>
    </form>
    <form method="post" data-confirm="Usunąć kategorię „<?= $this->e($category['name']) ?>”? Pliki pozostaną w bibliotece.">
     <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_remove"><input type="hidden" name="id" value="<?= $cid ?>">
     <button class="pt-button pt-danger" aria-label="Usuń kategorię <?= $this->e($category['name']) ?>">Usuń</button>
    </form>
   </div>
  <?php endif ?>
 <?php endforeach ?>
</details>

<section class="pt-panel" aria-labelledby="media-title">
 <div class="pt-panel-heading">
  <h2 id="media-title">Pliki w bibliotece <span class="pt-count"><?= $media['counts']['all'] ?></span></h2>
  <?php if ($media['pages'] > 1): ?><p class="pt-muted">Strona <?= $media['page'] ?> z <?= $media['pages'] ?></p><?php endif ?>
 </div>
 <div class="pt-media-filters">
  <nav class="pt-segments" aria-label="Rodzaj plików">
   <?php foreach ($filters as $key => $label): ?>
    <a href="<?= $this->e($this->mediaQuery(['type' => $key === 'all' ? null : $key, 'page' => null])) ?>"<?= $media['filter'] === $key ? ' aria-current="page"' : '' ?>><?= $label ?> <span class="pt-count"><?= $media['counts'][$key] ?></span></a>
   <?php endforeach ?>
  </nav>
  <nav class="pt-segments" aria-label="Widok plików">
   <?php foreach (['grid' => 'Siatka', 'list' => 'Lista'] as $view => $label): ?>
    <a href="<?= $this->e($this->mediaQuery(['view' => $view === 'grid' ? null : $view])) ?>"<?= $media['view'] === $view ? ' aria-current="page"' : '' ?>><?= $label ?></a>
   <?php endforeach ?>
  </nav>
  <form class="pt-media-search" method="get" action="/admin/cms" role="search">
   <input type="hidden" name="section" value="media">
   <?php if ($media['filter'] !== 'all'): ?><input type="hidden" name="type" value="<?= $this->e($media['filter']) ?>"><?php endif ?>
   <?php if ($media['view'] === 'list'): ?><input type="hidden" name="view" value="list"><?php endif ?>
   <label class="pt-sr" for="media-category-filter">Filtruj według kategorii</label>
   <select id="media-category-filter" name="category">
    <option value="">Wszystkie kategorie</option>
    <option value="0"<?= $media['category'] === '0' ? ' selected' : '' ?>>Bez kategorii</option>
    <?php $this->categoryOptions($media['category']); ?>
   </select>
   <label class="pt-sr" for="media-q">Szukaj w nazwach plików</label>
   <input id="media-q" type="search" name="q" value="<?= $this->e($media['q']) ?>" maxlength="100" placeholder="Szukaj po nazwie">
   <button class="pt-button"><?= $this->icon('search') ?> Filtruj</button>
   <?php if ($media['q'] !== ''): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->mediaQuery(['q' => null, 'page' => null])) ?>">Wyczyść</a><?php endif ?>
  </form>
 </div>

 <?php if (!$media['counts']['all']): ?>
  <p class="pt-empty">Biblioteka jest pusta. Wgraj pierwsze pliki powyżej.</p>
 <?php elseif (!$media['items']): ?>
  <p class="pt-empty"><?= $media['q'] !== '' ? 'Żaden plik nie pasuje do „' . $this->e($media['q']) . '”.' : ($media['filter'] === 'unused' ? 'Wszystkie pliki są gdzieś używane.' : 'Brak plików tego rodzaju.') ?></p>
 <?php else: ?>
  <?php if ($media['q'] !== '' || $media['filter'] !== 'all' || $media['category'] !== ''): ?><p class="pt-muted" role="status">Znaleziono: <?= $this->plural($media['found'], 'plik', 'pliki', 'plików') ?>.</p><?php endif ?>
  <p class="pt-help">Plik używany na stronie nie ma przycisku „Usuń”: najpierw wybierz inny plik w miejscach z listy „Użyte w”. Zmiana plakatu, tła czy zdjęcia w galerii nie kasuje pliku z biblioteki.</p>
  <form class="pt-category-row pt-bulk-media" id="media-bulk" method="post" action="<?= $this->e($this->mediaQuery()) ?>">
   <?php $this->csrf() ?><input type="hidden" name="action" value="media_assign">
   <label data-media-select-all-label hidden><input type="checkbox" data-media-select-all> Zaznacz pliki na tej stronie</label>
   <div><label for="media-bulk-category">Kategoria zaznaczonych plików</label>
    <select name="media_category" id="media-bulk-category" required>
     <option value="">Wybierz kategorię</option><option value="0">Bez kategorii</option>
     <?php $this->categoryOptions(); ?>
    </select>
   </div>
   <button class="pt-button pt-primary">Przenieś zaznaczone</button>
   <span role="status" data-media-selected></span>
  </form>
  <div class="pt-media-grid<?= $media['view'] === 'list' ? ' pt-media-list-view' : '' ?>">
   <?php foreach ($media['items'] as $item): $id = $item['id']; $name = $item['title'] !== '' ? $item['title'] : $item['file']; ?>
    <article class="pt-media-card" id="media-<?= $id ?>">
     <div class="pt-media-preview pt-media-<?= $item['kind'] ?>">
      <?php if (!$item['exists']): ?>
       <p class="pt-media-missing">Brak pliku na serwerze</p>
      <?php elseif ($item['kind'] === 'image'): ?>
       <img src="<?= $this->e($item['thumb']) ?>" alt="" loading="lazy">
      <?php else: ?>
       <?= $this->icon('music') ?>
      <?php endif ?>
     </div>
     <?php if ($item['exists'] && $item['kind'] === 'audio'): ?><audio class="pt-media-player" controls preload="none" src="<?= $this->e($item['url']) ?>" aria-label="Odsłuchaj: <?= $this->e($name) ?>"></audio><?php endif ?>
     <label class="pt-media-check"><input type="checkbox" name="media_ids[]" value="<?= $id ?>" form="media-bulk" aria-label="Zaznacz <?= $this->e($name) ?>"> Zaznacz</label>
     <p class="pt-media-meta"><span class="pt-badge"><?= $this->e($item['label']) ?></span><?= $item['width'] ? ' ' . $item['width'] . '×' . $item['height'] . ' px ·' : '' ?> <?= $item['exists'] ? $this->fileSize($item['bytes']) : '' ?></p>
     <p class="pt-media-category"><?= $this->e($item['category'] ?: 'Bez kategorii') ?></p>
     <form method="post" action="<?= $this->e($this->mediaQuery()) ?>" class="pt-media-name">
      <?php $this->csrf() ?><input type="hidden" name="action" value="media_title"><input type="hidden" name="id" value="<?= $id ?>">
      <label for="media-name-<?= $id ?>">Nazwa</label>
      <input id="media-name-<?= $id ?>" name="title" value="<?= $this->e($item['title']) ?>" maxlength="255" placeholder="<?= $this->e($item['file']) ?>">
      <button class="pt-button pt-small">Zapisz nazwę</button>
     </form>
     <div class="pt-media-usage">
      <?php if ($item['usage']): ?>
       <p>Użyte w:</p>
       <ul>
        <?php foreach ($item['usage'] as [$label, $link]): ?>
         <li><?= $link !== '' ? '<a href="' . $this->e($link) . '">' . $this->e($label) . '</a>' : $this->e($label) ?></li>
        <?php endforeach ?>
       </ul>
      <?php else: ?>
       <p class="pt-muted">Nieużywany na stronie.</p>
      <?php endif ?>
     </div>
     <div class="pt-media-tools">
      <button type="button" class="pt-button pt-small pt-ghost" data-copy="<?= $this->e($item['url']) ?>" hidden><?= $this->icon('copy') ?> Kopiuj adres</button>
      <a class="pt-button pt-small pt-ghost" href="<?= $this->e($item['url']) ?>" target="_blank" rel="noopener" aria-label="Otwórz plik „<?= $this->e($name) ?>” w nowej karcie"><?= $this->icon('external-link') ?> Otwórz</a>
      <?php if (!$item['usage']): ?>
       <form method="post" action="<?= $this->e($this->mediaQuery()) ?>" class="pt-inline" data-confirm="Usunąć plik „<?= $this->e($name) ?>” z biblioteki?"><?php $this->csrf() ?><input type="hidden" name="action" value="media_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="pt-link-danger" aria-label="Usuń plik „<?= $this->e($name) ?>”"><?= $this->icon('trash-2') ?> Usuń</button></form>
      <?php endif ?>
     </div>
    </article>
   <?php endforeach ?>
  </div>
 <?php endif ?>
 <?php if ($media['pages'] > 1): ?>
  <nav class="pt-tabs" aria-label="Strony biblioteki">
   <?php if ($media['page'] > 1): ?><a href="<?= $this->e($this->mediaQuery(['page' => $media['page'] - 1 > 1 ? $media['page'] - 1 : null])) ?>">← Poprzednia strona</a><?php endif ?>
   <?php if ($media['page'] < $media['pages']): ?><a href="<?= $this->e($this->mediaQuery(['page' => $media['page'] + 1])) ?>">Następna strona →</a><?php endif ?>
  </nav>
 <?php endif ?>
</section>
<?php endif ?>
