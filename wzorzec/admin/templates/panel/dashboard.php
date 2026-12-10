<section class="pt-stats" aria-label="Podsumowanie">
 <?php if ($this->eventsActive()): ?>
 <a class="pt-stat" href="/admin/cms?section=events"><strong><?= $this->stats['upcoming'] ?></strong><span>nadchodzące wydarzenia</span></a>
 <a class="pt-stat" href="/admin/cms?section=events"><strong><?= $this->stats['drafts'] ?></strong><span>nieopublikowane wydarzenia</span></a>
 <?php else: ?>
 <a class="pt-stat" href="/admin/cms?section=pages&amp;group=offer#own-pages"><strong><?= $this->stats['services'] ?></strong><span>usługi w ofercie</span></a>
 <a class="pt-stat" href="/admin/cms?section=pages#own-pages"><strong><?= $this->stats['pages'] ?></strong><span>opublikowane podstrony</span></a>
 <?php endif ?>
 <a class="pt-stat" href="/admin/cms?section=gallery"><strong><?= $this->stats['photos'] ?></strong><span>zdjęcia w galerii</span></a>
 <a class="pt-stat" href="/admin/cms?section=faq"><strong><?= $this->stats['faq'] ?></strong><span>pytania w FAQ</span></a>
</section>

<section class="pt-panel" id="stats" aria-labelledby="stats-title">
 <div class="pt-panel-heading"><h2 id="stats-title">Odwiedziny strony</h2><a class="pt-button pt-small" href="/admin/cms?section=stats<?= isset($_GET['month']) && is_string($_GET['month']) ? '&amp;month=' . $this->e($_GET['month']) : '' ?>"><?= $this->eventsActive() ? 'Wszystkie podstrony i wydarzenia' : 'Wszystkie podstrony' ?> →</a></div>
 <?php $statsBase = '/admin/cms?'; $statsAnchor = '#stats'; require __DIR__ . '/stats-summary.php'; ?>
</section>

<div class="pt-columns pt-columns-wide">
 <section class="pt-panel"><h2>Treści serwisu</h2><p>Ofertę, usługi i obszary działania edytujesz w Podstronach. Hierarchia stron buduje rozwijane menu i ścieżkę nawigacji.</p><a class="pt-button pt-primary" href="/admin/cms?section=pages">Edytuj strony</a></section>

 <section class="pt-panel" aria-labelledby="todo">
  <h2 id="todo">Do zrobienia</h2>
  <?php if ($this->todo): ?>
   <ul class="pt-todo">
    <?php foreach ($this->todo as [$text, $href, $label]): ?>
     <li><span><?= $this->e($text) ?></span><a href="<?= $this->e($href) ?>"><?= $this->e($label) ?> →</a></li>
    <?php endforeach ?>
   </ul>
  <?php else: ?>
   <p class="pt-empty">Wszystko gotowe. Strona jest aktualna.</p>
  <?php endif ?>
 </section>
</div>

<section class="pt-panel" aria-labelledby="quick">
 <h2 id="quick">Szybkie akcje</h2>
 <div class="pt-quick">
  <a href="/admin/cms?section=pages&new=1#editor"><strong>Dodaj podstronę</strong><span>Oferta, usługa lub obszar działania</span></a>
  <a href="/admin/cms?section=gallery#upload"><strong>Dodaj zdjęcia</strong><span>Własne zdjęcia wykonanych prac</span></a>
  <a href="/admin/cms?section=settings"><strong>Zmień stronę główną</strong><span>SEO, nagłówek, zdjęcia i kontakt</span></a>
  <a href="/admin/cms?section=faq&new=1#editor"><strong>Dodaj pytanie do FAQ</strong><span>Pojawi się na stronie głównej i w FAQ</span></a>
 </div>
</section>
