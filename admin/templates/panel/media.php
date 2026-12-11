<?php
$media = $this->media;
$accept = 'image/svg+xml,image/png,image/jpeg,image/webp,image/avif,audio/mpeg,audio/ogg,.svg,.png,.jpg,.jpeg,.webp,.avif,.mp3,.opus';
$filters = ['all' => 'Wszystkie', 'image' => 'Obrazy', 'audio' => 'Muzyka', 'unused' => 'Nieużywane'];
?>
<?php if (!$media['available']): ?>
 <section class="pt-panel"><p class="pt-empty">Biblioteka mediów jeszcze nie istnieje w tej bazie. Uruchom na serwerze <code>php scripts/migrate.php</code>, a pliki używane przez stronę same do niej trafią.</p></section>
<?php else: ?>
<div class="pt-library-workspace">
<div class="pt-media-admin-tools">
<details class="pt-panel pt-media-upload"<?= ($_POST['action'] ?? '') === 'media_upload' ? ' open' : '' ?>>
 <summary class="pt-button pt-primary"><?= $this->icon('upload') ?> Wgraj pliki</summary>
 <form id="upload" method="post" enctype="multipart/form-data" action="/admin/cms?section=media" data-media-upload data-max-image="<?= CmsMedia::MAX_IMAGE_BYTES ?>" data-max-audio="<?= CmsMedia::MAX_AUDIO_BYTES ?>">
 <?php $this->csrf() ?>
 <input type="hidden" name="action" value="media_upload">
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
 <div class="pt-library-actions"><button class="pt-button pt-primary" data-media-submit>Wgraj do biblioteki</button></div>
 <p class="pt-help">Pliki JPG i PNG zapisujemy jako WebP. Limit pliku wynosi <?= $this->e($this->serverUploadLimit()) ?> na serwerze i <?= intdiv(CmsMedia::MAX_IMAGE_BYTES, 1048576) ?> MB w bibliotece obrazów.</p>
 </form>
</details>

<details class="pt-panel pt-media-categories" id="media-categories"<?= ($_GET['manage'] ?? '') === 'categories' || in_array($_POST['action'] ?? '', ['media_category_save', 'media_category_remove'], true) ? ' open' : '' ?>>
 <summary class="pt-button">Zarządzaj kategoriami</summary>
 <form method="post" class="pt-library-category-form">
  <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_save">
  <div><label for="category-new">Nazwa nowej kategorii</label><input id="category-new" name="category_name" maxlength="100" required></div>
  <button class="pt-button pt-primary">Dodaj kategorię</button>
 </form>
 <ul class="pt-library-category-list" aria-label="Kategorie biblioteki">
 <?php foreach ($this->mediaCategories() as $category): $cid = (int) $category['id']; ?>
  <?php if ($category['system_key'] !== null): ?>
   <li class="pt-library-category-system"><strong><?= $this->e($category['name']) ?></strong> <span class="pt-muted">Kategoria systemowa</span></li>
  <?php else: ?>
   <li class="pt-library-category-edit">
    <form method="post" class="pt-library-category-form">
     <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_save"><input type="hidden" name="id" value="<?= $cid ?>">
     <div><label class="pt-sr" for="category-<?= $cid ?>">Nazwa kategorii <?= $this->e($category['name']) ?></label><input id="category-<?= $cid ?>" name="category_name" value="<?= $this->e($category['name']) ?>" maxlength="100" required></div>
     <button class="pt-button">Zapisz</button>
    </form>
    <form method="post" data-confirm="Usunąć kategorię „<?= $this->e($category['name']) ?>”? Pliki pozostaną w bibliotece.">
     <?php $this->csrf() ?><input type="hidden" name="action" value="media_category_remove"><input type="hidden" name="id" value="<?= $cid ?>">
     <button class="pt-button pt-library-danger" aria-label="Usuń kategorię <?= $this->e($category['name']) ?>"><?= $this->icon('trash-2') ?> Usuń</button>
    </form>
   </li>
  <?php endif ?>
 <?php endforeach ?>
 </ul>
</details>

</div>

<section class="pt-panel" aria-labelledby="media-title">
 <div class="pt-panel-heading">
  <h2 id="media-title">Pliki w bibliotece <span class="pt-count"><?= $media['counts']['all'] ?></span></h2>
  <?php if ($media['pages'] > 1): ?><p class="pt-muted">Strona <?= $media['page'] ?> z <?= $media['pages'] ?></p><?php endif ?>
 </div>
 <nav class="pt-segments pt-media-category-tabs" aria-label="Kategorie mediów">
  <?php $categoryTabs = [['', 'Wszystkie kategorie', array_sum($media['category_counts'])], ['0', 'Bez kategorii', $media['category_counts'][0] ?? 0]];
  foreach ($this->mediaCategories() as $row) {
      $categoryTabs[] = [(string) $row['id'], $row['name'], $media['category_counts'][$row['id']] ?? 0];
  }
  foreach ($categoryTabs as [$value, $label, $count]): ?>
   <a href="<?= $this->e($this->mediaQuery(['category' => $value, 'page' => null])) ?>#media-title"<?= $media['category'] === $value ? ' aria-current="page"' : '' ?>><?= $this->e($label) ?> <span class="pt-count"><?= $count ?></span></a>
  <?php endforeach ?>
 </nav>
 <div class="pt-library-filterbar">
  <nav class="pt-segments pt-library-types" aria-label="Rodzaj plików">
   <?php foreach ($filters as $key => $label): ?>
    <a href="<?= $this->e($this->mediaQuery(['type' => $key === 'all' ? null : $key, 'page' => null])) ?>"<?= $media['filter'] === $key ? ' aria-current="page"' : '' ?>><?= $label ?> <span class="pt-count"><?= $media['counts'][$key] ?></span></a>
   <?php endforeach ?>
  </nav>
  <nav class="pt-segments pt-library-views" aria-label="Widok plików">
   <?php foreach (['grid' => 'Siatka', 'list' => 'Lista'] as $view => $label): ?>
    <a href="<?= $this->e($this->mediaQuery(['view' => $view === 'grid' ? null : $view])) ?>"<?= $media['view'] === $view ? ' aria-current="page"' : '' ?>><?= $label ?></a>
   <?php endforeach ?>
  </nav>
  <form class="pt-media-search" method="get" action="/admin/cms#media-title" role="search">
   <input type="hidden" name="section" value="media">
   <?php if ($media['filter'] !== 'all'): ?><input type="hidden" name="type" value="<?= $this->e($media['filter']) ?>"><?php endif ?>
   <?php if ($media['view'] === 'list'): ?><input type="hidden" name="view" value="list"><?php endif ?>
   <?php if ($media['category'] !== ''): ?><input type="hidden" name="category" value="<?= $this->e($media['category']) ?>"><?php endif ?>
   <input type="hidden" name="per_page" value="<?= $this->e($media['per_page']) ?>">
   <label class="pt-sr" for="media-q">Szukaj w nazwach plików</label>
   <input id="media-q" type="search" name="q" value="<?= $this->e($media['q']) ?>" maxlength="100" placeholder="Szukaj po nazwie">
   <button class="pt-button"><?= $this->icon('search') ?> Szukaj</button>
   <?php if ($media['q'] !== ''): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->mediaQuery(['q' => null, 'page' => null])) ?>">Wyczyść</a><?php endif ?>
  </form>
  <form class="pt-media-page-size" method="get" action="/admin/cms#media-title" data-media-page-size>
   <input type="hidden" name="section" value="media">
   <?php foreach (['type' => $media['filter'], 'view' => $media['view'], 'q' => $media['q'], 'category' => $media['category']] as $field => $value): ?>
    <input type="hidden" name="<?= $field ?>" value="<?= $this->e($value) ?>">
   <?php endforeach ?>
   <label for="media-per-page">Na stronie</label>
   <select id="media-per-page" name="per_page">
    <?php foreach (self::MEDIA_LIMITS as $value => $label): ?>
     <option value="<?= $value ?>"<?= $media['per_page'] === (string) $value ? ' selected' : '' ?>><?= $label ?></option>
    <?php endforeach ?>
   </select>
   <button class="pt-button">Zastosuj</button>
  </form>
 </div>

 <?php if ($media['details']): require __DIR__ . '/media-details.php'; endif ?>
 <?php if (!$media['items']): ?>
  <p class="pt-empty"><?= $media['q'] !== '' ? 'Żaden plik nie pasuje do „' . $this->e($media['q']) . '”.' : 'Brak plików w tym widoku.' ?></p>
 <?php else: ?>
  <form class="pt-library-bulk pt-bulk-media" id="media-bulk" method="post" action="<?= $this->e($this->mediaQuery()) ?>">
   <?php $this->csrf() ?><input type="hidden" name="action" value="media_assign"><input type="hidden" name="media_ids_json" value="">
   <label data-media-select-all-label hidden><input type="checkbox" data-media-select-all> Zaznacz stronę</label>
   <div><label class="pt-sr" for="media-bulk-category">Kategoria zaznaczonych plików</label>
    <select name="media_category" id="media-bulk-category" required>
     <option value="">Wybierz kategorię</option><option value="0">Bez kategorii</option>
     <?php $this->categoryOptions(); ?>
    </select>
   </div>
   <button class="pt-button" data-media-bulk-submit>Przenieś zaznaczone</button>
   <span role="status" data-media-selected></span>
  </form>
  <p class="pt-muted pt-library-result" role="status"><?= $this->plural($media['found'], 'pasujący plik', 'pasujące pliki', 'pasujących plików') ?></p>
  <div class="pt-library-items<?= $media['view'] === 'list' ? ' pt-library-items--list' : '' ?>">
   <?php foreach ($media['items'] as $item): $id = $item['id']; $name = $item['title'] ?: $item['file']; ?>
    <article class="pt-library-item" id="media-<?= $id ?>">
     <input class="pt-library-select" type="checkbox" name="media_ids[]" value="<?= $id ?>" form="media-bulk" aria-label="Zaznacz <?= $this->e($name) ?>">
     <?php $detailLink = $this->e($this->mediaQuery(['details' => $id])) . '#media-details'; ?>
     <a class="pt-library-file" href="<?= $detailLink ?>" title="<?= $this->e($name) ?>">
      <span class="pt-library-thumb" aria-hidden="true">
       <?php if ($item['thumb']): ?>
        <img src="<?= $this->e($item['thumb']) ?>" alt="" width="96" height="72" loading="lazy" decoding="async">
       <?php else: ?>
        <?= $this->icon($item['kind'] === 'audio' ? 'music' : 'image') ?>
       <?php endif ?>
      </span>
      <span class="pt-library-label">
       <strong><?= $this->e($name) ?></strong>
       <small><?= $this->e($item['exists'] ? ($item['category'] ?: 'Bez kategorii') : 'Brak pliku') ?></small>
      </span>
     </a>
    </article>
   <?php endforeach ?>
  </div>
  <input type="hidden" name="media_complete" value="1" form="media-bulk">
 <?php endif ?>
 <?php if ($media['pages'] > 1): ?>
  <nav class="pt-tabs" aria-label="Strony biblioteki">
   <?php if ($media['page'] > 1): ?><a href="<?= $this->e($this->mediaQuery(['page' => $media['page'] - 1 > 1 ? $media['page'] - 1 : null])) ?>#media-title">← Poprzednia strona</a><?php endif ?>
   <span class="pt-muted">Strona <?= (int) $media['page'] ?> z <?= (int) $media['pages'] ?></span>
   <?php if ($media['page'] < $media['pages']): ?><a href="<?= $this->e($this->mediaQuery(['page' => $media['page'] + 1])) ?>#media-title">Następna strona →</a><?php endif ?>
  </nav>
 <?php endif ?>
</section>
</div>
<?php endif ?>
