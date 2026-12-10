<?php
// Offer page sections. The layout follows the client's reference (overview with a list of every
// service next to photos, a highlighted principle, benefits, steps, questions and a contact band);
// texts, services, photos and questions come from the CMS.
$contactRequest = PogbudUrls::slug('kontakt') . '#zgloszenie';
$withImage = array_values(array_filter($this->services, fn($service) => CmsContent::image($service['img'] ?? '', '') !== ''));
$preferred = ['remonty-mieszkan-i-domow', 'ukladanie-plytek', 'docieplenie-budynkow', 'adaptacje-biur'];
usort($withImage, fn($a, $b) => (array_search($a['url'], $preferred, true) === false ? 99 : array_search($a['url'], $preferred, true)) <=> (array_search($b['url'], $preferred, true) === false ? 99 : array_search($b['url'], $preferred, true)));
$showcase = array_slice($withImage, 0, 4);
$facts = $this->homeFacts();
?>
<section class="section offer-overview" aria-labelledby="offer-overview-title"><div class="wrap offer-overview__grid">
 <div class="offer-overview__text">
  <div class="eyebrow">Zakres usług</div>
  <h2 id="offer-overview-title">Wszystko, czym się zajmujemy</h2>
  <ul class="offer-facts" aria-label="Oferta w liczbach">
   <li><strong><?= $facts['services'] ?></strong><span><?= $this->noun($facts['services'], 'usługa', 'usługi', 'usług') ?> w ofercie</span></li>
   <?php if ($facts['places']): ?><li><strong><?= $facts['places'] ?></strong><span><?= $this->noun($facts['places'], 'miejscowość', 'miejscowości', 'miejscowości') ?> w poradnikach</span></li><?php endif ?>
   <li><strong><?= $this->icon('map-pin') ?></strong><span>Warszawa i okolice</span></li>
  </ul>
  <p>Naprawy, remonty i wykończenia w mieszkaniach, domach i lokalach firm. Każda pozycja prowadzi do opisu prac - sprawdź, co obejmuje, zanim wyślesz zapytanie.</p>
  <ul class="offer-checklist">
   <?php foreach ($this->services as $service): ?><li><?= $this->icon('circle-check') ?><a href="<?= $this->e(PogbudUrls::pagePath($service)) ?>"><?= $this->e($service['title']) ?></a></li><?php endforeach ?>
  </ul>
  <div class="subpage-actions"><a class="btn urgent" href="<?= $this->e($contactRequest) ?>"><?= $this->icon('mail') ?>Zapytaj o wycenę</a><a class="subpage-text-link" href="#wspolpraca">Jak wygląda współpraca <?= $this->icon('arrow-right') ?></a></div>
 </div>
 <?php if ($showcase): ?><div class="offer-showcase">
  <?php foreach ($showcase as $service): $image = (string) $service['img']; ?><figure class="offer-showcase__item"><a href="<?= $this->e(PogbudUrls::pagePath($service)) ?>"><img src="<?= $this->e($this->thumbnail($image)) ?>" alt="<?= $this->e($service['img_title'] ?? '') ?>" width="640" height="427" loading="lazy" decoding="async"><figcaption><span><?= $this->e($service['title']) ?></span><?= $this->icon('arrow-right') ?></figcaption></a></figure><?php endforeach ?>
 </div><?php endif ?>
</div></section>

<section class="offer-principle"><div class="wrap offer-principle__inner">
 <span class="offer-principle__icon"><?= $this->icon('clipboard-check') ?></span>
 <div><h2>Zakres, koszt i termin znasz przed rozpoczęciem prac</h2><p>Najpierw omawiamy stan miejsca, materiały i kolejność robót. Prace zaczynamy dopiero wtedy, gdy warunki są uzgodnione.</p></div>
</div></section>

<section class="section subpage-body offer-body"><div class="wrap"><article class="subpage-copy"><?= PogbudUrls::rewriteContent($this->page['content']) ?></article></div></section>

<section class="section service-catalog" id="zakres-uslug" aria-labelledby="service-catalog-title"><div class="wrap">
 <div class="section-head"><div><div class="eyebrow">Wybierz temat</div><h2 id="service-catalog-title">Co możemy wykonać?</h2></div><p>Sprawdź konkretną usługę. Zakres, materiały i termin ustalamy dla Twojego zlecenia.</p></div>
 <div class="service-catalog__grid">
  <?php foreach ($this->services as $i => $service): $image = CmsContent::image($service['img'] ?? '', ''); ?><article class="service-tile<?= $image ? ' has-photo' : '' ?>">
   <?php if ($image): ?><a class="service-tile__photo" href="<?= $this->e(PogbudUrls::pagePath($service)) ?>" tabindex="-1" aria-hidden="true"><img src="<?= $this->e($this->thumbnail($image)) ?>" alt="" width="640" height="427" loading="lazy" decoding="async"></a><?php endif ?>
   <div class="service-tile__body">
    <div class="service-tile__top"><span class="subpage-symbol"><?= $this->serviceIcon($service) ?></span><span><?= sprintf('%02d', $i + 1) ?></span></div>
    <h3><a href="<?= $this->e(PogbudUrls::pagePath($service)) ?>"><?= $this->e($service['title']) ?></a></h3>
    <p><?= $this->e($this->serviceSummary($service)) ?></p>
    <a class="subpage-text-link" href="<?= $this->e(PogbudUrls::pagePath($service)) ?>">Zobacz zakres <span class="sr-only"><?= $this->e($service['title']) ?></span><?= $this->icon('arrow-right') ?></a>
   </div>
  </article><?php endforeach ?>
 </div>
</div></section>

<section class="section offer-steps" id="wspolpraca" aria-labelledby="offer-steps-title"><div class="wrap">
 <div class="eyebrow">Od zapytania do odbioru</div><h2 id="offer-steps-title">Jak wygląda współpraca?</h2>
 <ol class="offer-steps__list">
  <li><span class="offer-steps__label">Krok 1</span><div><h3><?= $this->icon('message-square-text') ?>Opisujesz potrzebę</h3><p>Podaj miejscowość, zakres i pilność. Zdjęcia, wymiary albo projekt pomogą od razu przejść do konkretów.</p></div></li>
  <li><span class="offer-steps__label">Krok 2</span><div><h3><?= $this->icon('scan-search') ?>Omawiamy szczegóły</h3><p>Rozmawiamy o stanie miejsca, materiałach i kolejności robót. Dopytujemy o to, czego nie widać na zdjęciach.</p></div></li>
  <li><span class="offer-steps__label">Krok 3</span><div><h3><?= $this->icon('calendar-check') ?>Ustalamy warunki</h3><p>Przed rozpoczęciem uzgadniamy zakres, koszt i termin, żeby obie strony wiedziały, czego się spodziewać.</p></div></li>
  <li><span class="offer-steps__label">Krok 4</span><div><h3><?= $this->icon('hard-hat') ?>Realizacja i odbiór</h3><p>Pracujemy w uzgodnionym zakresie, a na koniec razem sprawdzamy wykonane elementy.</p></div></li>
 </ol>
</div></section>

<?php if ($this->faq): ?><section class="section offer-faq" id="pytania" aria-labelledby="offer-faq-title"><div class="wrap offer-faq__grid">
 <div><div class="eyebrow">Przed rozpoczęciem prac</div><h2 id="offer-faq-title">Najczęstsze pytania</h2><p>Nie znalazłeś odpowiedzi? Opisz swoją sytuację w zgłoszeniu - odpiszemy na konkretne pytania.</p><?php $faqPage = $this->routePages['faq']['pl'] ?? null; if ($faqPage && (int) $faqPage['is_published'] === 1): ?><a class="subpage-text-link" href="<?= $this->e(PogbudUrls::pagePath($faqPage)) ?>">Wszystkie pytania <?= $this->icon('arrow-right') ?></a><?php endif ?></div>
 <div class="guide-list"><?php foreach ($this->faq as $question): ?><details><summary><?= $this->e($question['question_pl']) ?></summary><p><?= $this->e($question['answer_pl']) ?></p></details><?php endforeach ?></div>
</div></section><?php endif ?>
