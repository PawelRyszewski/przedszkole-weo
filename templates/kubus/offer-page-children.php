<?php
$offerIcons = [
    'zajecia-dydaktyczne' => 'speech', 'plan-zajec' => 'calendar', 'gimnastyka' => 'ball',
    'rytmika' => 'music', 'j-angielski' => 'speech', 'religia' => 'tablet',
    'zajecia-plastyczne' => 'camera',
];
?>
<section class="offer-directory" id="oferta-zajecia" aria-labelledby="oferta-zajecia-title">
    <h2 id="oferta-zajecia-title">Zajęcia i plan tygodnia</h2>
    <ul class="offer-cards" role="list">
        <?php foreach ($children as $item):
            $icon = $offerIcons[$item['url']] ?? 'speech';
            $cover = CmsContent::image($item['img'] ?? '', '');
        ?>
        <li>
            <a class="offer-card" href="<?= e(CmsSite::pagePath($item)) ?>">
                <span class="offer-card__mark" aria-hidden="true">
                    <?php if ($cover): ?>
                    <img src="<?= e($cover) ?>" alt="" width="56" height="56" loading="lazy" decoding="async">
                    <?php else: ?>
                    <svg class="icon"><use href="#i-<?= e($icon) ?>"></use></svg>
                    <?php endif ?>
                </span>
                <span class="offer-card__copy">
                    <strong><?= e($item['title']) ?></strong>
                    <?php if ($item['event_date']): ?><time datetime="<?= e($item['event_date']) ?>"><?= e($item['event_date']) ?></time><?php endif ?>
                    <?php if ($item['content_short']): ?><span><?= e($item['content_short']) ?></span><?php endif ?>
                </span>
                <svg class="icon offer-card__arrow" aria-hidden="true"><use href="#i-arrow"></use></svg>
            </a>
        </li>
        <?php endforeach ?>
    </ul>
</section>
