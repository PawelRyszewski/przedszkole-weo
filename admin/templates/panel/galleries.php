<?php
$albums = $this->albums;
$page = $this->record;
$id = (int) ($page['id'] ?? 0);
$listing = '/admin/cms?section=galleries';
$editor = $id ? $this->albumUrl(['id' => $id, 'q' => null, 'page' => null]) : $listing . '&new=1';
$libraryUrl = $id ? $editor . '#album-photos' : $listing;
?>
<div class="pt-library-workspace">
<?php if (!$albums['available']): ?>
 <section class="pt-panel"><p class="pt-empty">Brakuje podstrony „Galeria”.</p></section>
<?php elseif (!$this->editorAvailable): ?>
 <a class="pt-button" href="<?= $listing ?>">Wróć do albumów</a>
<?php else: ?>
 <?php if ($this->editing): ?>
 <section class="pt-panel" aria-labelledby="album-title">
   <div class="pt-panel-heading">
    <h2 id="album-title"><?= $id ? $this->e($page['title']) : 'Nowy album' ?></h2>
    <div class="pt-library-actions">
     <a class="pt-button pt-ghost" href="<?= $listing ?>">Wróć do albumów</a>
     <?php if ($id && $page['is_published']): ?>
     <a class="pt-button pt-ghost" href="<?= $this->e(CmsSite::pagePath($page)) ?>" target="_blank" rel="noopener"><?= $this->icon('external-link') ?> Otwórz album</a>
     <?php endif ?>
    </div>
   </div>
   <?php $retry = $this->error && ($_POST['action'] ?? '') === 'gallery_save'; ?>
   <form method="post" action="<?= $this->e($editor) ?>" class="pt-album-fields">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="gallery_save">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div><label for="album-name">Nazwa albumu</label><input id="album-name" name="title" maxlength="255" required value="<?= $this->e($page['title'] ?? ($retry ? ($_POST['title'] ?? '') : '')) ?>"></div>
    <div><label for="album-date">Data <span class="pt-muted">(opcjonalnie)</span></label><input id="album-date" type="date" name="event_date" value="<?= $this->e($page['event_date'] ?? ($retry ? ($_POST['event_date'] ?? '') : '')) ?>"></div>
    <label class="pt-album-publish"><input type="checkbox" name="is_published" value="1"<?= !empty($page['is_published']) || (!$id && $retry && isset($_POST['is_published'])) ? ' checked' : '' ?>> Pokaż album w galerii</label>
    <div class="pt-library-actions"><button class="pt-button pt-primary"><?= $id ? 'Zapisz album' : 'Utwórz album' ?></button></div>
   </form>
 </section>
 <?php if ($id): ?>
 <div class="pt-media-admin-tools">
  <details class="pt-panel pt-media-upload"<?= ($_POST['action'] ?? '') === 'gallery_upload' ? ' open' : '' ?>>
   <summary class="pt-button pt-primary"><?= $this->icon('upload') ?> Wgraj zdjęcia</summary>
   <form id="upload" method="post" enctype="multipart/form-data" action="<?= $this->e($libraryUrl) ?>" data-media-upload data-max-image="<?= CmsMedia::MAX_IMAGE_BYTES ?>">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="gallery_upload">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label class="pt-drop" for="album-files" data-media-drop>
     <?= $this->icon('upload') ?><strong>Przeciągnij zdjęcia lub wybierz z dysku</strong>
     <span>Do 25 obrazów SVG, PNG, JPG, WebP lub AVIF.</span>
     <input id="album-files" type="file" name="files[]" multiple required accept=".svg,.png,.jpg,.jpeg,.webp,.avif" data-media-input>
    </label>
    <ul class="pt-drop-list pt-upload-list" data-media-list hidden aria-label="Wybrane zdjęcia"></ul>
    <p class="pt-alert pt-alert-error" data-media-error hidden></p>
    <button class="pt-button pt-primary" data-media-submit>Wgraj do albumu</button>
   </form>
  </details>
  <section class="pt-panel pt-album-picker" aria-label="Biblioteka mediów">
   <form method="post" action="<?= $this->e($libraryUrl) ?>" data-gallery-library-form>
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="gallery_add_photos">
    <input type="hidden" name="id" value="<?= $id ?>">
    <button class="pt-button" type="button" data-gallery-library data-category="<?= $this->systemMediaCategory('galleries') ?>" hidden><?= $this->icon('images') ?> Wybierz z Mediów</button>
   </form>
   <p class="pt-help">Dodawane pliki trafią do kategorii „Galerie” w Mediach.</p>
  </section>
 </div>
 <?php endif ?>
 <?php endif ?>

 <?php if (!$this->editing || $id): ?>
 <section class="pt-panel" id="album-photos" aria-labelledby="album-list-title">
  <div class="pt-panel-heading">
   <h2 id="album-list-title"><?= $id ? 'Zdjęcia w albumie' : 'Albumy' ?> <span class="pt-count"><?= $albums['found'] ?></span></h2>
   <?php if (!$id): ?><a class="pt-button pt-primary" href="<?= $this->e($this->albumUrl(['new' => 1, 'q' => null, 'page' => null])) ?>">Dodaj album</a><?php endif ?>
  </div>
  <div class="pt-library-filterbar pt-album-filterbar">
   <nav class="pt-segments pt-library-views" aria-label="Widok galerii">
    <?php foreach (['grid' => 'Siatka', 'list' => 'Lista'] as $view => $label): ?>
     <a href="<?= $this->e($this->albumUrl(['view' => $view === 'grid' ? null : $view])) ?>#album-photos"<?= $albums['view'] === $view ? ' aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach ?>
   </nav>
   <form class="pt-media-search" method="get" action="/admin/cms#album-photos" role="search">
    <?php foreach (['section' => 'galleries', 'id' => $id, 'view' => $albums['view'], 'per_page' => $albums['per_page']] as $name => $value): if (!$value) { continue; } ?>
    <input type="hidden" name="<?= $name ?>" value="<?= $this->e($value) ?>">
    <?php endforeach ?>
    <label class="pt-sr" for="album-q"><?= $id ? 'Szukaj zdjęć' : 'Szukaj albumów' ?></label>
    <input id="album-q" type="search" name="q" value="<?= $this->e($albums['q']) ?>" maxlength="100" placeholder="<?= $id ? 'Szukaj zdjęć' : 'Szukaj albumów' ?>">
    <button class="pt-button"><?= $this->icon('search') ?> Szukaj</button>
    <?php if ($albums['q'] !== ''): ?><a class="pt-button pt-ghost" href="<?= $this->e($this->albumUrl(['q' => null, 'page' => null])) ?>#album-photos">Wyczyść</a><?php endif ?>
   </form>
   <form class="pt-media-page-size" method="get" action="/admin/cms#album-photos" data-media-page-size>
    <?php foreach (['section' => 'galleries', 'id' => $id, 'view' => $albums['view'], 'q' => $albums['q']] as $name => $value): if (!$value) { continue; } ?>
    <input type="hidden" name="<?= $name ?>" value="<?= $this->e($value) ?>">
    <?php endforeach ?>
    <label for="album-per-page">Na stronie</label>
    <select id="album-per-page" name="per_page">
     <?php foreach (self::MEDIA_LIMITS as $value => $label): ?>
      <option value="<?= $value ?>"<?= $albums['per_page'] === (string) $value ? ' selected' : '' ?>><?= $label ?></option>
     <?php endforeach ?>
    </select>
    <button class="pt-button">Zastosuj</button>
   </form>
  </div>
  <?php if (!$albums['items']): ?>
   <p class="pt-empty"><?= $albums['q'] !== '' ? 'Brak wyników wyszukiwania.' : ($id ? 'W tym albumie nie ma jeszcze zdjęć.' : 'Nie dodano jeszcze albumów.') ?></p>
  <?php else: ?>
   <?php if ($id): ?>
    <?php $removeUrl = $this->e($this->albumUrl()) . '#album-photos'; ?>
    <form class="pt-library-bulk pt-bulk-media" id="album-bulk" method="post" action="<?= $removeUrl ?>" data-library-selection data-confirm="Usunąć zaznaczone zdjęcia z albumu? Pliki pozostaną w Mediach.">
     <?php $this->csrf() ?>
     <input type="hidden" name="action" value="gallery_remove_photos">
     <input type="hidden" name="id" value="<?= $id ?>">
     <label data-media-select-all-label hidden><input type="checkbox" data-media-select-all> Zaznacz stronę</label>
     <button class="pt-button pt-library-danger" data-media-bulk-submit><?= $this->icon('trash-2') ?> Usuń zaznaczone</button>
     <span role="status" data-media-selected></span>
    </form>
    <form id="album-single" method="post" action="<?= $removeUrl ?>" data-confirm="Usunąć to zdjęcie z albumu? Plik pozostanie w Mediach.">
     <?php $this->csrf() ?>
     <input type="hidden" name="action" value="gallery_remove_photos">
     <input type="hidden" name="id" value="<?= $id ?>">
    </form>
   <?php endif ?>
   <div class="pt-library-items<?= $albums['view'] === 'list' ? ' pt-library-items--list' : '' ?><?= $id ? ' pt-album-photos' : ' pt-album-items' ?>">
    <?php foreach ($albums['items'] as $key => $item): ?>
     <?php
     $name = $id ? ($item['caption'] ?: ($item['alt'] && !str_starts_with($item['alt'], 'Zdjęcie z albumu:') ? $item['alt'] : basename($item['url']))) : $item['title'];
     $thumb = CmsContent::image(($id ? $item['thumb'] : $item['img']) ?? '');
     $url = $id ? $item['url'] : $this->albumUrl(['id' => $item['id'], 'q' => null, 'page' => null]);
     ?>
     <article class="pt-library-item">
      <?php if ($id): ?><input class="pt-library-select" type="checkbox" name="photo_keys[]" value="<?= $key ?>" form="album-bulk" aria-label="Zaznacz <?= $this->e($name) ?>"><?php endif ?>
      <a class="pt-library-file" href="<?= $this->e($url) ?>" title="<?= $this->e($name) ?>"<?= $id ? ' target="_blank" rel="noopener"' : '' ?>>
       <span class="pt-library-thumb" aria-hidden="true"><?php if ($thumb): ?><img src="<?= $this->e($thumb) ?>" alt="" width="96" height="72" loading="lazy" decoding="async"><?php else: ?><?= $this->icon('image') ?><?php endif ?></span>
       <span class="pt-library-label"><strong><?= $this->e($name) ?></strong>
        <?php if (!$id): ?><small><?= $item['is_published'] ? 'Opublikowany' : 'Szkic' ?><?= $item['event_date'] ? ' · ' . $this->e($item['event_date']) : '' ?></small><?php endif ?>
       </span>
      </a>
      <?php if ($id): ?>
       <button class="pt-button pt-library-danger pt-album-remove" type="submit" form="album-single" name="single_photo" value="<?= $this->e($key) ?>" aria-label="Usuń z albumu: <?= $this->e($name) ?>" title="Usuń z albumu">
        <?= $this->icon('trash-2') ?> <span>Usuń</span>
       </button>
      <?php endif ?>
     </article>
    <?php endforeach ?>
   </div>
   <?php if ($id): ?><input type="hidden" name="photo_complete" value="1" form="album-bulk"><?php endif ?>
  <?php endif ?>
  <?php if ($albums['pages'] > 1): ?>
   <nav class="pt-tabs" aria-label="Strony galerii">
    <?php if ($albums['page'] > 1): ?><a href="<?= $this->e($this->albumUrl(['page' => $albums['page'] - 1])) ?>#album-photos">← Poprzednia strona</a><?php endif ?>
    <span class="pt-muted">Strona <?= $albums['page'] ?> z <?= $albums['pages'] ?></span>
    <?php if ($albums['page'] < $albums['pages']): ?><a href="<?= $this->e($this->albumUrl(['page' => $albums['page'] + 1])) ?>#album-photos">Następna strona →</a><?php endif ?>
   </nav>
  <?php endif ?>
 </section>
 <?php endif ?>
 <?php if ($id): ?>
  <form method="post" action="<?= $this->e($editor) ?>" class="pt-library-actions" data-confirm="Usunąć ten album? Zdjęcia pozostaną w Mediach.">
   <?php $this->csrf() ?>
   <input type="hidden" name="action" value="gallery_delete">
   <input type="hidden" name="id" value="<?= $id ?>">
   <button class="pt-button pt-library-danger"><?= $this->icon('trash-2') ?> Usuń album</button>
  </form>
 <?php endif ?>
<?php endif ?>
</div>
