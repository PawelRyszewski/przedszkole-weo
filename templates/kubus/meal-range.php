<?php if ($menu['date_from'] !== '' && $menu['date_to'] !== ''): ?>
<p class="week-range">
    <strong>od <time datetime="<?= e($menu['date_from']) ?>"><?= e((new DateTimeImmutable($menu['date_from']))->format('d.m.Y')) ?></time>
    <span aria-hidden="true">-</span> <time datetime="<?= e($menu['date_to']) ?>"><?= e((new DateTimeImmutable($menu['date_to']))->format('d.m.Y')) ?></time></strong>
</p>
<?php endif ?>
