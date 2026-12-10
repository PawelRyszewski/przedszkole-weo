<?php if (!$this->editing): ?>
 <?php $visible = 0; $total = count($this->records); ?>
 <section class="pt-panel" aria-labelledby="faq-title">
  <div class="pt-panel-heading"><h2 id="faq-title">Pytania <span class="pt-count"><?= $total ?></span></h2></div>
  <p class="pt-help">Pierwsze cztery widoczne pytania są na stronie głównej, wszystkie na stronie FAQ. Przeciągnij pytanie za uchwyt, żeby zmienić kolejność; zapisuje się od razu. Strzałki działają też z klawiatury.</p>
  <?php if ($this->records): ?><div class="pt-list-head pt-faq-cols" aria-hidden="true"><span></span><span>Pytanie</span><span>Widoczność na stronie</span><span></span></div><?php endif ?>
  <div data-sortable-faq>
  <?php foreach ($this->records as $index => $row): $live = (int) $row['is_published'] === 1; if ($live) { $visible++; } $id = (int) $row['id']; ?>
   <article class="pt-row pt-row-plain pt-faq-row pt-faq-cols<?= $live ? '' : ' is-hidden' ?>" id="faq-<?= $id ?>" data-id="<?= $id ?>">
    <span class="pt-drag-handle" title="Przeciągnij, żeby zmienić kolejność"><?= $this->icon('grip-vertical') ?><span class="pt-order"><?= $index + 1 ?></span></span>
    <div class="pt-row-main">
     <h3><a href="/admin/cms?section=faq&id=<?= $id ?>#editor"><?= $this->e($row['question_pl']) ?></a></h3>
     <p class="pt-row-tags">
      <span class="pt-badge <?= $live ? 'pt-badge-live' : 'pt-badge-draft' ?>" data-status data-live-text="Widoczne" data-hidden-text="Ukryte"><?= $live ? 'Widoczne' : 'Ukryte' ?></span>
      <span class="pt-badge" data-home-badge<?= $live && $visible <= 4 ? '' : ' hidden' ?>>Na stronie głównej</span>
      <span class="pt-muted" lang="en"><?= $this->e($row['question_en']) ?></span>
     </p>
    </div>
    <?php $this->visibilityToggle($id, $live, $row['question_pl']); ?>
    <div class="pt-row-actions">
     <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_faq"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="up"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń wyżej: <?= $this->e($row['question_pl']) ?>"<?= $index === 0 ? ' disabled' : '' ?>>↑</button></form>
     <form method="post" class="pt-inline"><?php $this->csrf() ?><input type="hidden" name="action" value="move_faq"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="direction" value="down"><button class="pt-button pt-small pt-ghost" aria-label="Przesuń niżej: <?= $this->e($row['question_pl']) ?>"<?= $index === $total - 1 ? ' disabled' : '' ?>>↓</button></form>
     <a class="pt-button pt-small" href="/admin/cms?section=faq&id=<?= $id ?>#editor">Edytuj</a>
     <form method="post" class="pt-inline" data-confirm="<?= $this->e('Usunąć pytanie „' . $row['question_pl'] . '”? Tej operacji nie można cofnąć.') ?>">
      <?php $this->csrf() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $id ?>">
      <button class="pt-button pt-small pt-danger" aria-label="<?= $this->e('Usuń pytanie „' . $row['question_pl'] . '”') ?>">Usuń</button>
     </form>
    </div>
   </article>
  <?php endforeach ?>
  </div>
  <?php if (!$this->records): ?><p class="pt-empty">Brak pytań. <a href="/admin/cms?section=faq&new=1#editor">Dodaj pierwsze</a>.</p><?php endif ?>
 </section>
<?php elseif ($this->editorAvailable): ?>
 <?php $isNew = empty($this->record['id']); ?>
 <a class="pt-back" href="/admin/cms?section=faq">← Wszystkie pytania</a>
 <form id="editor" class="pt-editor" method="post">
  <?php $this->csrf() ?>
  <input type="hidden" name="action" value="faq">
  <input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
  <h2><?= $isNew ? 'Nowe pytanie' : 'Edycja pytania' ?></h2>
  <div class="pt-columns">
   <?php foreach (['pl' => 'Po polsku', 'en' => 'Po angielsku'] as $lang => $label): ?>
    <?php $this->groupStart($label, 'faq-' . $lang) ?>
     <label for="question_<?= $lang ?>">Pytanie</label>
     <input id="question_<?= $lang ?>" name="question_<?= $lang ?>" value="<?= $this->field('question_' . $lang) ?>" maxlength="500" required<?= $lang === 'en' ? ' lang="en"' : '' ?>>
     <label for="answer_<?= $lang ?>">Odpowiedź</label>
     <textarea id="answer_<?= $lang ?>" name="answer_<?= $lang ?>" rows="6" required<?= $lang === 'en' ? ' lang="en"' : '' ?>><?= $this->field('answer_' . $lang) ?></textarea>
    <?php $this->groupEnd() ?>
   <?php endforeach ?>
  </div>
  <?php if ($isNew): ?><p class="pt-help">Nowe pytanie trafi na koniec listy. Kolejność zmienisz strzałkami na liście.</p><?php endif ?>
  <div class="pt-savebar">
   <label class="pt-switch"><input type="checkbox" name="is_published"<?= ($this->record['is_published'] ?? 1) ? ' checked' : '' ?>><span>Pokaż na stronie</span></label>
   <div class="pt-actions"><a class="pt-button pt-ghost" href="/admin/cms?section=faq">Anuluj</a><button class="pt-button pt-primary">Zapisz pytanie</button></div>
  </div>
 </form>
 <?php if (!$isNew): ?>
  <form method="post" class="pt-danger-zone" data-confirm="Usunąć to pytanie? Tej operacji nie można cofnąć.">
   <?php $this->csrf() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $this->field('id', 0) ?>">
   <p><strong>Usuń pytanie</strong><br><span class="pt-muted">Zamiast usuwać, możesz je ukryć przełącznikiem powyżej.</span></p>
   <button class="pt-button pt-danger">Usuń pytanie</button>
  </form>
 <?php endif ?>
<?php endif ?>
