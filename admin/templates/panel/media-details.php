<?php
$item = $media['details'];
$id = $item['id'];
$name = $item['title'] ?: $item['file'];
?>
<section id="media-details" class="pt-media-details" aria-labelledby="media-details-title">
 <div class="pt-panel-heading">
  <h3 id="media-details-title"><?= $this->e($name) ?></h3>
  <a class="pt-button pt-ghost" href="<?= $this->e($this->mediaQuery()) ?>#media-<?= $id ?>"><?= $this->icon('x') ?> Zamknij</a>
 </div>
 <?php if ($item['thumb']): ?>
  <a class="pt-library-detail-image" href="<?= $this->e($item['url']) ?>" target="_blank" rel="noopener" aria-label="Otwórz obraz w nowej karcie"><img src="<?= $this->e($item['thumb']) ?>" alt="" decoding="async"></a>
 <?php endif ?>
 <?php if ($item['exists'] && $item['kind'] === 'audio'): ?>
  <audio class="pt-media-player" controls preload="none" src="<?= $this->e($item['url']) ?>" aria-label="Odsłuchaj plik"></audio>
 <?php endif ?>
     <p class="pt-media-meta"><span class="pt-badge"><?= $this->e($item['label']) ?></span><?= $item['width'] ? ' ' . $item['width'] . '×' . $item['height'] . ' px ·' : '' ?> <?= $item['exists'] ? $this->fileSize($item['bytes']) : '' ?></p>
     <p class="pt-media-category"><?= $this->e($item['category'] ?: 'Bez kategorii') ?></p>
     <form method="post" action="<?= $this->e($this->mediaQuery(['details' => $id])) ?>" class="pt-media-name">
      <?php $this->csrf() ?><input type="hidden" name="action" value="media_title"><input type="hidden" name="id" value="<?= $id ?>">
      <label for="media-name-<?= $id ?>">Nazwa</label>
      <input id="media-name-<?= $id ?>" name="title" value="<?= $this->e($item['title']) ?>" maxlength="255" placeholder="<?= $this->e($item['file']) ?>">
      <button class="pt-button">Zapisz nazwę</button>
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
      <button type="button" class="pt-button pt-ghost" data-copy="<?= $this->e($item['url']) ?>" hidden><?= $this->icon('copy') ?> Kopiuj adres</button>
      <a class="pt-button pt-ghost" href="<?= $this->e($item['url']) ?>" target="_blank" rel="noopener" aria-label="Otwórz plik „<?= $this->e($name) ?>” w nowej karcie"><?= $this->icon('external-link') ?> Otwórz</a>
      <?php if (!$item['usage']): ?>
       <form method="post" action="<?= $this->e($this->mediaQuery(['details' => $id])) ?>" class="pt-inline" data-confirm="Usunąć plik „<?= $this->e($name) ?>” z biblioteki?"><?php $this->csrf() ?><input type="hidden" name="action" value="media_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="pt-button pt-library-danger" aria-label="Usuń plik „<?= $this->e($name) ?>”"><?= $this->icon('trash-2') ?> Usuń</button></form>
      <?php endif ?>
     </div>
</section>
