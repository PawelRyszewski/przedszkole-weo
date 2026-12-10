<?php $offset = ($this->photoPage - 1) * 50; $total = $this->countRows('SELECT COUNT(*) FROM images WHERE id_gallery=40'); ?>
<form id="upload" class="pt-panel" method="post" enctype="multipart/form-data">
 <?php $this->csrf() ?>
 <input type="hidden" name="action" value="gallery">
 <h2>Dodaj zdjęcia</h2>
 <label class="pt-drop" for="photos" data-drop>
  <strong>Przeciągnij zdjęcia tutaj</strong>
  <span>albo kliknij, żeby wybrać z dysku. Do 25 plików JPG, PNG lub WebP, każdy do 8 MB.</span>
  <input id="photos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" required data-drop-input>
 </label>
 <ul class="pt-drop-list" data-drop-list hidden></ul>
 <p class="pt-alert pt-alert-error" data-drop-error hidden></p>
 <label for="photo_title">Podpis (opcjonalnie, dla wszystkich wybranych zdjęć)</label>
 <input id="photo_title" name="photo_title" maxlength="255" placeholder="np. Cms Goes Hard, październik">
 <div class="pt-actions">
  <button class="pt-button pt-primary" data-drop-submit>Dodaj zdjęcia</button>
  <button type="button" class="pt-button" data-gallery-library hidden><?= $this->icon('images') ?> Dodaj z biblioteki</button>
 </div>
 <p class="pt-help">Nowe zdjęcia trafiają na koniec galerii i do biblioteki mediów; z biblioteki możesz też dodać zdjęcia wgrane wcześniej. Zapisujemy je jako WebP; szersze niż 1920 px zmniejszamy, węższe zostają w swoim rozmiarze. Strona główna pokazuje sześć pierwszych w ustawionej tu kolejności (pierwsze jest największe), a galeria po 25 na stronę.</p>
</form>

<section class="pt-panel" aria-labelledby="photos-title">
 <div class="pt-panel-heading"><h2 id="photos-title">Zdjęcia w galerii <span class="pt-count"><?= $total ?></span></h2><?php if ($this->photoPages > 1): ?><p class="pt-muted">Strona <?= $this->photoPage ?> z <?= $this->photoPages ?></p><?php endif ?></div>
 <?php if (!$this->records): ?>
  <p class="pt-empty">Galeria jest pusta, więc strona pokazuje zdjęcia zastępcze. Dodaj pierwsze zdjęcia z serwisu powyżej.</p>
 <?php else: ?>
  <p class="pt-help">Przeciągnij zdjęcie, chwytając za obraz, żeby zmienić kolejność. Kolejność zapisuje się od razu. Strzałki pod zdjęciem działają też z klawiatury i między stronami.</p>
  <p class="pt-sort-status" data-sort-status role="status" aria-live="polite"></p>
  <div class="pt-photo-grid" data-sortable-photos data-offset="<?= $offset ?>" data-total="<?= $total ?>">
   <?php foreach ($this->records as $index => $row): $position = $offset + $index + 1; $id = (int) $row['id']; ?>
    <article id="photo-<?= $id ?>" data-id="<?= $id ?>">
     <div class="pt-photo" title="Przeciągnij, żeby zmienić kolejność">
      <span class="pt-photo-grip" aria-hidden="true">⠿</span>
      <img src="<?= $this->e(CmsContent::photoImage($row['name'], true)) ?>" alt="<?= $this->e($row['title']) ?>" loading="lazy" draggable="false">
      <span class="pt-photo-pos">#<?= $position ?></span>
     </div>
     <form method="post" class="pt-photo-caption">
      <?php $this->csrf() ?><input type="hidden" name="action" value="photo"><input type="hidden" name="id" value="<?= $id ?>">
      <label for="caption-<?= $id ?>">Podpis</label>
      <input id="caption-<?= $id ?>" name="title" value="<?= $this->e($row['title']) ?>" maxlength="255">
      <button class="pt-button pt-small">Zapisz podpis</button>
     </form>
     <div class="pt-photo-tools">
      <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_photo"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="up"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń zdjęcie #<?= $position ?> wcześniej"<?= $position === 1 ? ' disabled' : '' ?>>←</button></form>
      <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_photo"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="down"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń zdjęcie #<?= $position ?> później"<?= $position === $total ? ' disabled' : '' ?>>→</button></form>
      <form method="post" action="/admin/cms?section=gallery&page=<?= $this->photoPage ?>" class="pt-inline" data-confirm="Usunąć to zdjęcie z galerii?"><?php $this->csrf() ?><input type="hidden" name="action" value="delete_photo"><input type="hidden" name="id" value="<?= $id ?>"><button class="pt-link-danger">Usuń</button></form>
     </div>
    </article>
   <?php endforeach ?>
  </div>
 <?php endif ?>
 <?php if ($this->photoPages > 1): ?>
  <nav class="pt-tabs" aria-label="Strony zdjęć">
   <?php if ($this->photoPage > 1): ?><a href="?section=gallery&page=<?= $this->photoPage - 1 ?>">← Poprzednia strona</a><?php endif ?>
   <?php if ($this->photoPage < $this->photoPages): ?><a href="?section=gallery&page=<?= $this->photoPage + 1 ?>">Następna strona →</a><?php endif ?>
  </nav>
 <?php endif ?>
</section>
<form method="post" action="/admin/cms?section=gallery" data-gallery-library-form hidden><?php $this->csrf() ?><input type="hidden" name="action" value="gallery_from_library"></form>
