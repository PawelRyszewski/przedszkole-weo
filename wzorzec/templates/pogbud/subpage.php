<?php
$slug = $this->page['url'];
$contactUrl = PogbudUrls::slug('kontakt');
$requestUrl = $slug === 'kontakt' ? '#zgloszenie' : $contactUrl . '#zgloszenie';
$image = CmsContent::image($this->page['img'] ?? '', '');
$email = filter_var($this->setting('email'), FILTER_VALIDATE_EMAIL) ? $this->setting('email') : '';
$eyebrow = ['o-nas'=>'O naszej pracy','remonty-biur'=>'Dla firm i inwestorów','oferta'=>'Prace dopasowane do potrzeb','kontakt'=>'Zacznijmy od rozmowy','zasieg-dzialania'=>'Warszawa i okolice'][$slug];
$facts = $this->homeFacts();
?>
<div class="expanded-page" data-page="<?= $this->e($slug) ?>">
<section class="page-heading subpage-hero"><div class="wrap">
<?php require __DIR__.'/breadcrumbs.php'; ?>
<div class="subpage-hero__grid"><div class="subpage-hero__intro"><div class="eyebrow"><?= $this->e($eyebrow) ?></div><h1><?= $this->e($this->page['title']) ?></h1><p class="subpage-lead"><?= $this->e($this->page['content_short']) ?></p><div class="subpage-actions"><a class="btn urgent" href="<?= $this->e($requestUrl) ?>"><?= $this->icon('mail') ?><?= $slug==='kontakt' ? 'Przygotuj wiadomość' : 'Zapytaj o realizację' ?></a><?php if ($slug==='oferta'): ?><a class="btn alt" href="#zakres-uslug">Przejrzyj zakres usług</a><?php elseif ($slug==='zasieg-dzialania'): ?><a class="btn alt" href="#miejscowosci">Znajdź miejscowość</a><?php else: ?><a class="subpage-text-link" href="<?= $this->e(PogbudUrls::slug('oferta')) ?>">Poznaj ofertę <?= $this->icon('arrow-right') ?></a><?php endif ?></div></div>
<?php if ($image): ?><div class="subpage-hero__media<?= in_array($slug,['kontakt','zasieg-dzialania'],true) ? ' has-panel' : '' ?>"><figure class="subpage-hero__photo"><img src="<?= $this->e($image) ?>" alt="<?= $this->e($this->page['img_title']) ?>" width="1536" height="1024" fetchpriority="high"><?php if ($caption = $this->photoCaption($image, (string) $this->page['img_title'])): ?><figcaption><?= $this->e($caption) ?></figcaption><?php endif ?></figure>
<?php if ($slug==='kontakt'): ?><aside class="hero-panel contact-panel" aria-label="Dane kontaktowe"><p class="hero-panel__title"><?= $this->icon('mail') ?>Napisz lub zadzwoń</p><?php if ($this->telephone()): ?><a class="contact-panel__phone" href="tel:<?= $this->e($this->telephone()) ?>"><?= $this->icon('phone') ?><?= $this->e($this->settings['phone']) ?></a><?php endif ?><?php if ($email): ?><a class="contact-panel__email" href="mailto:<?= $this->e($email) ?>"><?= $this->e($email) ?></a><?php endif ?><?php if ($this->setting('address')): ?><address><?= $this->e($this->setting('address')) ?></address><?php endif ?><p class="hero-panel__meta"><?= $this->icon('map-pin') ?>Warszawa i okolice · <a href="<?= $this->e(PogbudUrls::slug('zasieg-dzialania')) ?>">Sprawdź zasięg</a></p></aside>
<?php elseif ($slug==='zasieg-dzialania'): ?><aside class="hero-panel coverage-panel" aria-label="Zasięg w liczbach"><p class="hero-panel__title"><?= $this->icon('map-pin') ?>Blisko Ciebie</p><dl><div><dt>Miejscowości w poradnikach</dt><dd><?= $facts['places'] ?></dd></div><div><dt>Poradniki lokalne</dt><dd><?= $facts['articles'] ?></dd></div></dl></aside><?php endif ?>
</div><?php endif ?>
</div></div></section>
<?php if ($slug!=='oferta'): ?><section class="section subpage-body"><div class="wrap"><article class="subpage-copy"><?= PogbudUrls::rewriteContent($this->page['content']) ?></article></div></section><?php endif ?>
<?php if ($slug==='oferta'): require __DIR__.'/offer.php';
elseif ($slug==='zasieg-dzialania'): require __DIR__.'/locations.php';
elseif ($slug==='kontakt'): if ($this->contactForm && !$this->usesIntake()) { require __DIR__.'/contact-form.php'; } else { $intakeVariant = 'light'; $intakeEyebrow = 'Formularz zgłoszenia'; require __DIR__.'/intake.php'; } endif ?>
<?php if ($slug!=='kontakt'): ?><section class="subpage-next" aria-labelledby="subpage-next-title"><div class="wrap subpage-cta">
 <div class="subpage-cta__text"><div class="eyebrow">Twój następny krok</div><h2 id="subpage-next-title"><?= $slug==='remonty-biur' ? 'Zaplanujmy prace w Twojej firmie' : 'Opowiedz, co chcesz zrobić' ?></h2><p>Podaj miejscowość, zakres i oczekiwany termin. Dołącz zdjęcia lub projekt - od tego zaczniemy rozmowę.</p></div>
 <ul class="subpage-cta__contact"><?php if ($this->telephone()): ?><li><?= $this->icon('phone') ?><span>Telefon<a href="tel:<?= $this->e($this->telephone()) ?>"><?= $this->e($this->settings['phone']) ?></a></span></li><?php endif ?><?php if ($email): ?><li><?= $this->icon('mail') ?><span>E-mail<a href="mailto:<?= $this->e($email) ?>"><?= $this->e($email) ?></a></span></li><?php endif ?></ul>
 <a class="btn subpage-cta__button" href="<?= $this->e($requestUrl) ?>">Przygotuj zgłoszenie <?= $this->icon('arrow-right') ?></a>
</div></section><?php endif ?>
</div>
