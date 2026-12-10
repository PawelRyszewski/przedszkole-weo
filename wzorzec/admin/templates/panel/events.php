<?php
$upcoming = array_reverse(array_values(array_filter($this->records, fn($row) => $this->isUpcoming($row['starts_at']))));
$past = array_values(array_filter($this->records, fn($row) => !$this->isUpcoming($row['starts_at'])));
$eventRow = function ($row) {
    $live = (int) $row['is_published'] === 1;
    ?>
    <article class="pt-row pt-row-cols<?= $live ? '' : ' is-hidden' ?>" id="row-<?= (int) $row['id'] ?>">
     <img class="pt-thumb" src="<?= $this->e(CmsContent::image($row['poster'])) ?>" alt="" width="96" height="64" loading="lazy">
     <div class="pt-row-main">
      <p class="pt-meta"><?= $this->e($this->eventDate($row['starts_at'])) ?></p>
      <h3><a href="/admin/cms?section=events&id=<?= (int) $row['id'] ?>#editor"><?= $this->e($row['title']) ?></a></h3>
      <p class="pt-row-tags">
       <span class="pt-badge <?= $live ? 'pt-badge-live' : 'pt-badge-draft' ?>" data-status data-live-text="Na stronie" data-hidden-text="Nieopublikowane"><?= $live ? 'Na stronie' : 'Nieopublikowane' ?></span>
       <?php if ((int) $row['is_demo'] === 1): ?><span class="pt-badge">Startowe</span><?php endif ?>
       <?php if ($live && $row['ticket_url'] === '' && $this->isUpcoming($row['starts_at'])): ?><span class="pt-badge">Bez biletów</span><?php endif ?>
       <?php if ($row['lineup'] !== ''): ?><span class="pt-muted"><?= $this->e($row['lineup']) ?></span><?php endif ?>
      </p>
     </div>
     <?php $this->viewsCell($row['id']); ?>
     <?php $this->visibilityToggle($row['id'], $live, $row['title']); ?>
     <div class="pt-row-actions">
      <a class="pt-button pt-small" href="/admin/cms?section=events&id=<?= (int) $row['id'] ?>#editor">Edytuj</a>
      <a class="pt-button pt-small pt-ghost" href="<?= $this->e($this->eventLink($row)) ?>" target="_blank" rel="noopener" data-live-only<?= $live ? '' : ' hidden' ?>>Podgląd ↗</a>
      <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="duplicate"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="pt-button pt-small pt-ghost">Duplikuj</button></form>
     </div>
    </article>
    <?php
};
?>
<?php if (!$this->editing): ?>
 <section class="pt-panel" aria-labelledby="upcoming-title">
  <div class="pt-panel-heading"><h2 id="upcoming-title">Nadchodzące <span class="pt-count"><?= count($upcoming) ?></span></h2></div>
  <p class="pt-help">Najbliższe opublikowane wydarzenie pojawia się na górze strony głównej, a cztery kolejne pod nim. Nieopublikowane wydarzenia widzisz tylko tutaj. Oczko publikuje lub ukrywa wydarzenie jednym kliknięciem.</p>
  <?php if ($upcoming): ?><div class="pt-list-head pt-row-cols" aria-hidden="true"><span></span><span>Wydarzenie</span><span>Wyświetlenia</span><span>Widoczność na stronie</span><span></span></div><?php endif ?>
  <?php foreach ($upcoming as $row) { $eventRow($row); } ?>
  <?php if (!$upcoming): ?><p class="pt-empty">Brak zaplanowanych wydarzeń. <a href="/admin/cms?section=events&new=1#editor">Dodaj pierwsze</a>.</p><?php endif ?>
 </section>
 <details class="pt-panel pt-disclosure"<?= !$upcoming && $past ? ' open' : '' ?>>
  <summary><h2>Minione <span class="pt-count"><?= count($past) ?></span></h2></summary>
  <p class="pt-help">Archiwum zostaje na liście wydarzeń na stronie. Duplikuj minioną noc, żeby szybko przygotować kolejną edycję.</p>
  <?php if ($past): ?><div class="pt-list-head pt-row-cols" aria-hidden="true"><span></span><span>Wydarzenie</span><span>Wyświetlenia</span><span>Widoczność na stronie</span><span></span></div><?php endif ?>
  <?php foreach ($past as $row) { $eventRow($row); } ?>
  <?php if (!$past): ?><p class="pt-empty">Jeszcze nic tu nie ma.</p><?php endif ?>
 </details>
<?php elseif ($this->editorAvailable): ?>
 <?php $isNew = empty($this->record['id']); $selected = $this->record['genres'] ?? ''; $selected = is_array($selected) ? $selected : array_filter(explode(',', (string) $selected)); ?>
 <a class="pt-back" href="/admin/cms?section=events">← Wszystkie wydarzenia</a>
 <form id="editor" method="post" enctype="multipart/form-data" class="pt-editor">
  <?php $this->csrf() ?>
  <input type="hidden" name="action" value="event">
  <input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
  <h2><?= $isNew ? 'Nowe wydarzenie' : 'Edycja: ' . $this->field('title') ?></h2>

  <?php
  $groups = [];
  foreach (['pl', 'en'] as $lang) {
      $fields = ['seo_title_' . $lang, 'seo_description_' . $lang, 'seo_keywords_' . $lang];
      $title = (string) ($this->record['title'] ?? '');
      $groups[] = [
          'lang' => $lang,
          'fields' => $fields,
          'values' => array_map(fn($field) => (string) ($this->record[$field] ?? ''), $fields),
          'defaults' => [$title !== '' ? $title . ' | Pogotowie Budowlane' : 'Nazwa wydarzenia | Pogotowie Budowlane', (string) ($this->record['description_' . $lang] ?? '') ?: 'Opis wydarzenia ' . ($lang === 'en' ? 'po angielsku' : 'po polsku')],
          'path' => $this->eventLink(['slug' => (string) ($this->record['slug'] ?? '')], $lang),
          'prefix' => $this->eventsPath($lang),
          'slugSource' => '#slug',
          'titleSource' => '#title',
          'titleName' => 'nazwy wydarzenia',
          'descriptionSource' => '#description_' . $lang,
      ];
  }
  $this->seoBlock($groups, 'Tak strona wydarzenia może wyglądać w wynikach Google, osobno po polsku i po angielsku. Puste pole: strona użyje nazwy i opisu wydarzenia.');
  ?>

  <?php $this->groupStart('Podstawowe informacje', 'event-basics') ?>
   <div class="pt-columns">
    <div>
     <label for="title">Nazwa wydarzenia</label>
     <input id="title" name="title" value="<?= $this->field('title') ?>" maxlength="255" required data-slug-source>
    </div>
    <div>
     <label for="starts_at">Data i godzina rozpoczęcia</label>
     <input type="datetime-local" id="starts_at" name="starts_at" value="<?= $this->field('starts_at') ? $this->e(str_replace(' ', 'T', substr((string) $this->record['starts_at'], 0, 16))) : '' ?>" required aria-describedby="starts-help">
     <p class="pt-help" id="starts-help">Czas w Polsce.</p>
    </div>
   </div>
   <label for="slug">Adres strony wydarzenia</label>
   <div class="pt-prefixed"><span><?= $this->e($this->eventsPath('pl')) ?>/</span><input id="slug" name="slug" value="<?= $this->field('slug') ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" maxlength="160" required data-slug-target<?= $isNew ? '' : ' data-slug-locked' ?> aria-describedby="slug-help"></div>
   <p class="pt-help" id="slug-help">Tworzy się automatycznie z nazwy. Małe litery, cyfry i myślniki. Wersja angielska: <?= $this->e($this->eventsPath('en')) ?>/…</p>
  <?php $this->groupEnd() ?>

  <?php $this->groupStart('Muzyka', 'event-music') ?>
   <label for="lineup">Lineup</label>
   <input id="lineup" name="lineup" value="<?= $this->field('lineup') ?>" maxlength="500" placeholder="np. KARMA b2b NOIRE / VØID / RAX">
   <p class="pt-label" id="genres-label">Brzmienia</p>
   <div class="pt-chips" role="group" aria-labelledby="genres-label">
    <?php foreach (CmsContent::GENRES as $genre): ?>
     <label><input type="checkbox" name="genres[]" value="<?= $this->e($genre) ?>"<?= in_array($genre, $selected, true) ? ' checked' : '' ?>><span><?= $this->e($genre) ?></span></label>
    <?php endforeach ?>
   </div>
   <p class="pt-help">Brzmienia działają też jako filtry na stronie.</p>
  <?php $this->groupEnd() ?>

  <?php $this->groupStart('Opis', 'event-description') ?>
   <div class="pt-columns">
    <div>
     <label for="description_pl">Po polsku</label>
     <textarea id="description_pl" name="description_pl" rows="4" required><?= $this->field('description_pl') ?></textarea>
    </div>
    <div>
     <label for="description_en">Po angielsku</label>
     <textarea id="description_en" name="description_en" rows="4" required><?= $this->field('description_en') ?></textarea>
    </div>
   </div>
   <p class="pt-help">Jedno lub dwa zdania. Widać je na karcie wydarzenia i w jego szczegółach.</p>
  <?php $this->groupEnd() ?>

  <div class="pt-columns">
   <?php $this->groupStart('Plakat', 'event-poster') ?>
    <?php $this->mediaField('poster', $this->record['poster'] ?? '/utils/images/fachowiec.webp', 'Plakat wydarzenia', 'image', 'SVG, PNG, JPG, WebP lub AVIF do 8 MB. JPG i PNG zapisujemy jako WebP (szersze niż 1920 px zmniejszamy). Wgrany plik trafia też do biblioteki mediów.', ['fallback' => '/utils/images/fachowiec.webp']) ?>
   <?php $this->groupEnd() ?>
   <?php $this->groupStart('Bilety', 'event-tickets') ?>
    <label for="ticket_url">Link do sprzedaży biletów</label>
    <input id="ticket_url" name="ticket_url" type="url" value="<?= $this->field('ticket_url') ?>" placeholder="https://…" inputmode="url">
    <p class="pt-help">Opcjonalnie. Bez linku strona pokaże informację, że bilety pojawią się wkrótce.</p>
   <?php $this->groupEnd() ?>
  </div>

  <div class="pt-savebar">
   <label class="pt-switch"><input type="checkbox" name="is_published"<?= !empty($this->record['is_published']) ? ' checked' : '' ?>><span>Pokaż na stronie</span></label>
   <div class="pt-actions">
    <a class="pt-button pt-ghost" href="/admin/cms?section=events">Anuluj</a>
    <button class="pt-button pt-primary">Zapisz wydarzenie</button>
   </div>
  </div>
 </form>
 <?php if (!$isNew): ?>
  <form method="post" class="pt-danger-zone" data-confirm="Usunąć wydarzenie „<?= $this->field('title') ?>”? Tej operacji nie można cofnąć.">
   <?php $this->csrf() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
   <p><strong>Usuń wydarzenie</strong><br><span class="pt-muted">Zniknie ze strony i z archiwum. Zamiast tego możesz je ukryć, wyłączając „Pokaż na stronie”.</span></p>
   <button class="pt-button pt-danger">Usuń wydarzenie</button>
  </form>
 <?php endif ?>
<?php endif ?>
