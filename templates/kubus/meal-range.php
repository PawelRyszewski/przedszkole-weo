<?php if ($menu['date_from'] !== '' && $menu['date_to'] !== ''): ?>
<p class="week-range">
    <time datetime="<?= e($menu['date_from']) ?>"><?= e((new DateTimeImmutable($menu['date_from']))->format('d.m.Y')) ?></time>
    do <time datetime="<?= e($menu['date_to']) ?>"><?= e((new DateTimeImmutable($menu['date_to']))->format('d.m.Y')) ?></time>
</p>
<?php endif ?>
