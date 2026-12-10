<nav aria-label="Nawigacja w stopce" class="footer-nav">
<span class="footer-heading">Informacje</span>
<ul role="list">
<?php foreach (CmsSite::menu('footer') as $link): ?>
    <li><a href="<?= e($link['url']) ?>"<?= $link['external'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($link['label']) ?></a></li>
<?php endforeach ?>
</ul>
</nav>
