<?php
// Home page. Texts of the hero, sections and FAQ come from the CMS; numbers are counted from its records.
$email = filter_var($this->setting('email'), FILTER_VALIDATE_EMAIL) ? $this->setting('email') : '';
$phone = $this->telephone();
$contactUrl = PogbudUrls::slug('kontakt');
$offerUrl = PogbudUrls::slug('oferta');
$areaUrl = PogbudUrls::slug('zasieg-dzialania');
$galleryUrl = PogbudUrls::slug('realizacje');
$facts = $this->homeFacts();
$featured = array_slice($this->services, 0, 5);

?>
<section class="hero hero--triage"><div class="hero-bg" aria-hidden="true"></div><div class="wrap hero-grid">
<div class="intro">
<div class="eyebrow eyebrow--live"><span class="pulse" aria-hidden="true"></span><?= $this->e($this->setting('hero_location')) ?></div>
<h1><?= $this->e($this->setting('hero_title')) ?> <span><?= $this->e($this->setting('hero_accent')) ?></span></h1>
<p class="lead"><?= $this->e($this->setting('hero_subtitle')) ?></p>
<div class="triage" role="group" aria-labelledby="triage-label">
<p class="triage__label" id="triage-label">Od czego zaczynamy?</p>
<a class="triage-card triage-card--urgent" href="#zgloszenie" data-intake-kind="awaria"><span class="triage-card__icon"><?= $this->icon('siren') ?></span><span class="triage-card__text"><strong>Mam awarię</strong></span><span class="triage-card__go"><?= $this->icon('arrow-right') ?></span></a>
<a class="triage-card" href="#zgloszenie" data-intake-kind="remont"><span class="triage-card__icon"><?= $this->icon('paint-roller') ?></span><span class="triage-card__text"><strong>Planuję remont</strong></span><span class="triage-card__go"><?= $this->icon('arrow-right') ?></span></a>
</div>
<div class="hero-note"><a href="#cennik">Zobacz zasady wyceny</a><a href="#jak">Jak przygotować się do prac</a></div>
</div>
<div class="visual-stage">
<div class="visual"><img class="hero-photo" src="<?= $this->e(CmsContent::image($this->setting('hero_background'), '/utils/images/fachowiec.webp')) ?>" width="1150" height="958" alt="<?= $this->e($this->settings['hero_image_alt'] ?? '') ?>" fetchpriority="high"></div>
<div class="brief" aria-label="Co przygotować do zgłoszenia"><span class="brief__head"><?= $this->icon('clipboard-check') ?>Do zgłoszenia przygotuj</span><ul><li><?= $this->icon('check') ?>Miejscowość</li><li><?= $this->icon('check') ?>Opis i zdjęcia</li><li><?= $this->icon('check') ?>Pilność</li></ul></div>
</div>
</div></section>

<div class="facts"><div class="wrap"><ul class="facts__list">
<li><a href="<?= $this->e($offerUrl) ?>"><b data-count="<?= $facts['services'] ?>"><?= $facts['services'] ?></b><span><?= $this->noun($facts['services'], 'usługa w ofercie', 'usługi w ofercie', 'usług w ofercie') ?></span></a></li>
<?php if ($facts['places']): ?><li><a href="<?= $this->e($areaUrl) ?>"><b data-count="<?= $facts['places'] ?>"><?= $facts['places'] ?></b><span><?= $this->noun($facts['places'], 'miejscowość w poradnikach', 'miejscowości w poradnikach', 'miejscowości w poradnikach') ?></span></a></li><?php endif ?>
<?php if ($facts['articles']): ?><li><a href="<?= $this->e($areaUrl) ?>"><b data-count="<?= $facts['articles'] ?>"><?= $facts['articles'] ?></b><span><?= $this->noun($facts['articles'], 'poradnik lokalny', 'poradniki lokalne', 'poradników lokalnych') ?></span></a></li><?php endif ?>
<?php if ($facts['photos']): ?><li><a href="<?= $this->e($galleryUrl) ?>"><b data-count="<?= $facts['photos'] ?>"><?= $facts['photos'] ?></b><span><?= $this->noun($facts['photos'], 'kadr w galerii', 'kadry w galerii', 'kadrów w galerii') ?></span></a></li><?php endif ?>
</ul></div></div>

<section id="uslugi" class="section services-section"><div class="wrap"><div class="section-head" data-reveal><div><div class="eyebrow">01 / Oferta</div><h2>Zakres prac</h2></div><a class="link-arrow" href="<?= $this->e($offerUrl) ?>">Zobacz całą ofertę <?= $this->icon('arrow-right') ?></a></div>
<div class="services">
<?php foreach ($featured as $i => $service): ?><article class="card primary-card" data-reveal style="--i:<?= $i ?>"><span class="card__icon"><?= $this->serviceIcon($service) ?></span><span class="num"><?= sprintf('%02d', $i + 1) ?> / OFERTA</span><h3><a href="<?= $this->e(PogbudUrls::pagePath($service)) ?>"><?= $this->e($service['title']) ?></a></h3><p><?= $this->e($service['description']) ?></p><a class="service-more" href="<?= $this->e(PogbudUrls::pagePath($service)) ?>">Zobacz zakres <span class="sr-only"><?= $this->e($service['title']) ?></span> <?= $this->icon('arrow-right') ?></a></article><?php endforeach ?>
<?php if (count($this->services) > count($featured)): ?><a class="card card--all" href="<?= $this->e($offerUrl) ?>" data-reveal style="--i:<?= count($featured) ?>"><span class="card__icon"><?= $this->icon('layout-grid') ?></span><span class="num">CAŁA OFERTA</span><strong class="card--all__count"><?= count($this->services) ?></strong><span class="card--all__label"><?= $this->noun(count($this->services), 'usługa', 'usługi', 'usług') ?> w jednym miejscu</span><span class="service-more">Przejdź do oferty <?= $this->icon('arrow-right') ?></span></a><?php endif ?>
</div>
</div></section>

<?php require __DIR__.'/intake.php'; ?>

<?php $this->section('jak'); $this->section('cennik'); ?>

<?php if ($this->photos): ?><section id="realizacje" class="section works"><div class="wrap"><div class="section-head" data-reveal><div><div class="eyebrow">Zakres prac w obrazach</div><h2>Galeria wykończeń</h2></div><a class="link-arrow" href="<?= $this->e($galleryUrl) ?>">Zobacz całą galerię <?= $this->icon('arrow-right') ?></a></div>
<div class="mosaic"><?php foreach ($this->photos as $i => $photo): ?><figure class="mosaic__item" data-reveal style="--i:<?= $i ?>"><a href="<?= $this->e($this->photoUrl($photo)) ?>"><img src="<?= $this->e($this->photoUrl($photo, $i !== 0)) ?>" alt="<?= $this->e($photo['title']) ?>" width="900" height="675" loading="lazy" decoding="async"><figcaption><?= $this->e($photo['title']) ?></figcaption></a></figure><?php endforeach ?></div>
</div></section><?php endif ?>

<?php $this->section('zasieg'); ?>

<section class="section story"><div class="wrap story__grid"><div class="story__head" data-reveal><div class="eyebrow">O usługach</div><h2>Remonty i interwencje</h2></div><div class="prose story__body" data-reveal><?= PogbudUrls::rewriteContent($this->page['content']) ?></div></div></section>

<?php if ($this->faq): ?><section id="poradnik" class="section guide-section"><div class="wrap editorial"><div data-reveal><div class="eyebrow">Przed rozpoczęciem prac</div><h2>Zanim zaczniesz remont</h2></div><div class="guide-list" data-reveal><?php foreach ($this->faq as $i=>$question): ?><details<?= $i === count($this->faq)-1 ? ' id="pilne"' : '' ?>><summary><?= $this->e($question['question_pl']) ?></summary><p><?= $this->e($question['answer_pl']) ?></p></details><?php endforeach ?></div></div></section><?php endif ?>

<div class="quickbar" data-quickbar hidden><?php if ($phone): ?><a class="btn urgent" href="tel:<?= $this->e($phone) ?>"><?= $this->icon('phone') ?>Zadzwoń</a><?php else: ?><a class="btn urgent" href="#zgloszenie" data-intake-kind="awaria"><?= $this->icon('siren') ?>Zgłoś awarię</a><?php endif ?><a class="btn" href="#zgloszenie" data-intake-kind="remont">Zapytaj o remont</a></div>
