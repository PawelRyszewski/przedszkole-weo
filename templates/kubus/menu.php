<ul class="nav-list" role="list">
<?php foreach (CmsSite::menu('main') as $link): ?>
    <li><a href="<?= e($link['url']) ?>"<?= $link['url'] === $canonicalPath ? ' aria-current="page"' : '' ?><?= $link['external'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($link['label']) ?></a></li>
<?php endforeach ?>
</ul>
