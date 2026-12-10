<div class="services">
<?php foreach (($this->route === 'home' ? array_slice($this->services,0,5) : $this->services) as $i=>$service): ?><article class="card primary-card"><span class="num"><?= sprintf('%02d', $i+1) ?> / OFERTA</span><h3><a href="<?= $this->e(PogbudUrls::pagePath($service)) ?>"><?= $this->e($service['title']) ?></a></h3><p><?= $this->e($service['description']) ?></p><a class="service-more" href="<?= $this->e(PogbudUrls::pagePath($service)) ?>">Zobacz zakres <span class="sr-only"><?= $this->e($service['title']) ?></span> </a></article><?php endforeach ?>
</div>
