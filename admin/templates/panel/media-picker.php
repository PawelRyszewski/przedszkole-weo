<?php // The "choose from library" window, filled by panel.js from /admin/cms?section=media&format=json. ?>
<dialog class="pt-picker" id="pt-picker" aria-labelledby="pt-picker-title" data-picker>
 <div class="pt-picker-head">
  <h2 id="pt-picker-title" data-picker-title>Biblioteka mediów</h2>
  <button type="button" class="pt-picker-close" data-picker-cancel aria-label="Zamknij bibliotekę"><?= $this->icon('x') ?></button>
 </div>
 <div class="pt-picker-tools">
  <label class="pt-sr" for="pt-picker-q">Szukaj w bibliotece</label>
  <input id="pt-picker-q" type="search" maxlength="100" placeholder="Szukaj po nazwie" autocomplete="off" data-picker-search>
  <label class="pt-sr" for="pt-picker-category">Kategoria plików</label>
  <select id="pt-picker-category" data-picker-category>
   <option value="">Wszystkie kategorie</option><option value="0">Bez kategorii</option>
   <?php $this->categoryOptions(); ?>
  </select>
  <label class="pt-button pt-ghost pt-picker-upload"><?= $this->icon('upload') ?> <span>Wgraj nowy plik</span><input type="file" data-picker-upload></label>
 </div>
 <p class="pt-picker-status" role="status" aria-live="polite" data-picker-status></p>
 <div class="pt-picker-grid" data-picker-grid></div>
 <button type="button" class="pt-button pt-ghost pt-picker-more" data-picker-more hidden>Pokaż więcej</button>
 <div class="pt-picker-foot">
  <p class="pt-picker-count" data-picker-count></p>
  <button type="button" class="pt-button pt-ghost" data-picker-cancel>Anuluj</button>
  <button type="button" class="pt-button pt-primary" data-picker-choose disabled>Wybierz</button>
 </div>
 <template data-picker-icon-audio><?= $this->icon('music') ?></template>
</dialog>
