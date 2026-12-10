<?php if ($this->route === '404'): ?>
<section class="section"><div class="wrap prose"><div class="eyebrow">404</div><h1>Nie znaleziono strony</h1><p>Sprawdź adres albo przejdź do oferty.</p><a class="btn" href="<?= $this->e(PogbudUrls::slug('oferta')) ?>">Zobacz ofertę</a></div></section>
<?php else: $crumbs=$this->breadcrumbs(); ?>
<?php if ($crumbs): $base=preg_replace('~'.preg_quote($this->path(),'~').'$~','',$this->canonical()); $entries=[['@type'=>'ListItem','position'=>1,'name'=>'Start','item'=>$base.'/']]; foreach ($crumbs as $i=>$crumb) { $entries[]=['@type'=>'ListItem','position'=>$i+2,'name'=>$crumb['title'],'item'=>$base.$crumb['href']]; } ?><script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$entries],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR) ?></script><?php endif ?>
<?php if ($this->expandedSubpage()): require __DIR__.'/subpage.php'; else: ?>
<section class="page-heading"><div class="wrap"><?php require __DIR__.'/breadcrumbs.php'; ?><h1><?= $this->e($this->event['title'] ?? $this->page['title'] ?? '') ?></h1></div></section>
<?php [$body, $toc] = $this->event ? ['', []] : $this->headingAnchors(PogbudUrls::rewriteContent($this->page['content'] ?? '')); $body = $this->faqAccordion($body); ?>
<section class="section"><div class="wrap page-grid"><article class="prose">
<?php if ($this->event): ?><p><?= nl2br($this->e($this->event['description_'.$this->lang] ?? '')) ?></p>
<?php else: ?><?= $body ?><?php endif ?>
<?php if (($this->page['url'] ?? '') === 'oferta'): require __DIR__.'/services.php'; endif ?>
<?php if ($this->route === 'faq'): ?><div class="guide-list"><?php foreach ($this->faq as $q): ?><details><summary><?= $this->e($q['question_'.$this->lang] ?: $q['question_pl']) ?></summary><p><?= $this->e($q['answer_'.$this->lang] ?: $q['answer_pl']) ?></p></details><?php endforeach ?></div><?php endif ?>
<?php if ($this->route === 'gallery'): $albums=CmsContent::query('SELECT title,url,public_path FROM pages WHERE parent_id=? AND is_published=1 ORDER BY queue,id',[(int)$this->page['id']]); if ($albums): ?><h2>Albumy zdjęć</h2><nav class="album-links" aria-label="Albumy galerii"><ul><?php foreach ($albums as $album): ?><li><a href="<?= $this->e(PogbudUrls::pagePath($album)) ?>"><?= $this->e($album['title']) ?></a></li><?php endforeach ?></ul></nav><?php endif; require __DIR__.'/photos.php'; endif ?>
<?php if ($this->route === 'events'): foreach ($this->events as $event): ?><h2><a href="<?= $this->e($this->eventUrl($event)) ?>"><?= $this->e($event['title']) ?></a></h2><p><?= $this->e($event['description_'.$this->lang]) ?></p><?php endforeach; endif ?>
<?php if ($this->route === 'contact'): ?>
<?php if ($this->telephone()): ?><p><a class="btn urgent" href="tel:<?= $this->e($this->telephone()) ?>"><?= $this->e($this->settings['phone']) ?></a></p><?php endif ?>
<?php if (filter_var($this->setting('email'), FILTER_VALIDATE_EMAIL)): ?><p><a href="mailto:<?= $this->e($this->setting('email')) ?>"><?= $this->e($this->setting('email')) ?></a></p><?php endif ?>
<?php if ($this->setting('address')): ?><address><?= $this->e($this->setting('address')) ?></address><?php endif ?>
<?php endif ?>
</article>
<aside class="page-aside" aria-label="Informacje o stronie i kontakt">
<?php $image=CmsContent::image($this->page['img'] ?? '', ''); if ($image): $caption=$this->photoCaption($image, (string) ($this->page['img_title'] ?? '')); ?><figure class="page-photo"><img src="<?= $this->e($image) ?>" alt="<?= $this->e($this->page['img_title'] ?? '') ?>" width="900" height="<?= str_starts_with($image, '/utils/images/generated/') ? 600 : 720 ?>"><?php if ($caption !== ''): ?><figcaption><?= $this->e($caption) ?></figcaption><?php endif ?></figure><?php endif ?>
<div class="page-aside__sticky">
<?php if (count($toc) >= 3): ?><nav class="page-toc" aria-labelledby="page-toc-title"><p class="page-toc__title" id="page-toc-title">Na tej stronie</p><ol><?php foreach ($toc as [$anchor, $label]): ?><li><a href="#<?= $this->e($anchor) ?>"><?= $this->e($label) ?></a></li><?php endforeach ?></ol></nav><?php endif ?>
<?php $asideEmail = filter_var($this->setting('email'), FILTER_VALIDATE_EMAIL) ? $this->setting('email') : ''; ?>
<div class="page-cta"><p class="page-cta__title">Potrzebujesz wyceny?</p><p>Opisz zakres i miejscowość, dołącz zdjęcia - odpiszemy, jak możemy pomóc.</p><a class="btn page-cta__button" href="<?= $this->e(PogbudUrls::slug('kontakt')) ?>#zgloszenie"><?= $this->icon('mail') ?>Przygotuj zgłoszenie</a><?php if ($this->telephone()): ?><a class="page-cta__contact" href="tel:<?= $this->e($this->telephone()) ?>"><?= $this->icon('phone') ?><?= $this->e($this->settings['phone']) ?></a><?php endif ?><?php if ($asideEmail): ?><a class="page-cta__contact" href="mailto:<?= $this->e($asideEmail) ?>"><?= $this->icon('mail') ?><?= $this->e($asideEmail) ?></a><?php endif ?>
<ul class="page-cta__facts"><li><?= $this->icon('map-pin') ?>Warszawa i okolice</li><li><?= $this->icon('clipboard-check') ?>Zakres i koszt ustalamy przed startem</li><li><?= $this->icon('shield-check') ?>2 lata pisemnej gwarancji</li></ul></div>
</div>
</aside>
</div></section>
<?php if (!empty($this->page['parent_id']) && !str_contains($this->page['content'] ?? '', 'seo-article')): $related=array_slice(array_values(array_filter($this->services,fn($item)=>(int)$item['id'] !== (int)$this->page['id'])),0,4); if ($related): ?><section class="section related" aria-labelledby="related-title"><div class="wrap"><div class="related__head"><h2 id="related-title">Powiązane usługi</h2><a class="related__all" href="<?= $this->e(PogbudUrls::slug('oferta')) ?>">Cała oferta <?= $this->icon('arrow-right') ?></a></div><ul class="related__list"><?php foreach ($related as $item): $thumb=CmsContent::image($item['img'] ?? '', ''); ?><li><a href="<?= $this->e(PogbudUrls::pagePath($item)) ?>"><?php if ($thumb): ?><img src="<?= $this->e($this->thumbnail($thumb)) ?>" alt="" width="640" height="427" loading="lazy" decoding="async"><?php endif ?><span><?= $this->e($item['title']) ?></span></a></li><?php endforeach ?></ul></div></section><?php endif; endif ?>
<?php endif ?>
<?php endif ?>
