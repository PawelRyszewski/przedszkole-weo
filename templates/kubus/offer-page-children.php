<section class="offer-directory" id="oferta-zajecia" aria-labelledby="oferta-zajecia-title">
    <h2 id="oferta-zajecia-title">Zajęcia i plan tygodnia</h2>
    <ul class="offer-cards" role="list">
        <?php foreach ($children as $item): ?>
        <li>
            <a class="offer-card" href="<?= e(CmsSite::pagePath($item)) ?>">
                <span class="offer-card__mark" aria-hidden="true">
                    <img src="/utils/vendor/lucide/<?= e(KubusOffer::cardIcon($item, $settings)) ?>.svg" alt="" width="24" height="24">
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
