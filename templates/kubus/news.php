<?php
$news = KubusHome::newsData($settings);
$items = $news['mode'] === 'manual'
    ? KubusHome::newsArticles($news['articles'])
    : KubusHome::newsArticles(null, $news['count']);
$months = [1 => 'sty', 'lut', 'mar', 'kwi', 'maj', 'cze', 'lip', 'sie', 'wrz', 'paź', 'lis', 'gru'];
?>
<section class="news" id="aktualnosci" aria-labelledby="home-news-title">
    <h2 id="home-news-title">Aktualności</h2>
    <?php if ($items): ?>
    <div class="news-list">
        <?php foreach ($items as $item): ?>
        <a class="news-item" href="<?= e(CmsSite::pagePath($item)) ?>">
            <?php if ($date = KubusHome::articleDate($item)): ?>
            <time class="news-date" datetime="<?= $date->format('Y-m-d') ?>"><strong><?= $date->format('j') ?></strong><span><?= $months[(int) $date->format('n')] ?></span></time>
            <?php endif ?>
            <span class="news-copy"><strong><?= e($item['title']) ?></strong></span>
        </a>
        <?php endforeach ?>
    </div>
    <?php endif ?>
    <a class="under-link" href="/aktualnosci">Zobacz wszystkie aktualności <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
</section>
