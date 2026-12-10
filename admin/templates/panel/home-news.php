<?php
$news = KubusHome::newsData($this->settings);
$retryNews = $this->error && ($_POST['action'] ?? '') === 'home_news';
$mode = $retryNews ? ($_POST['news_mode'] ?? 'latest') : $news['mode'];
$count = $retryNews ? ($_POST['news_count'] ?? 2) : $news['count'];
$selected = $retryNews ? ($_POST['news_articles'] ?? []) : $news['articles'];
$selected = is_array($selected) ? array_map('intval', array_filter($selected, 'is_scalar')) : [];
$articles = KubusHome::newsArticles();
?>
<form method="post" class="pt-panel pt-home-news" id="home-news" data-home-news>
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="home_news">
    <h2>Aktualności na stronie głównej</h2>
    <div class="pt-columns">
        <fieldset class="kubus-fieldset">
            <legend>Dobór artykułów</legend>
            <label class="kubus-check"><input type="radio" name="news_mode" value="latest" <?= $mode !== 'manual' ? 'checked' : '' ?>> Pokaż najnowsze</label>
            <label class="kubus-check"><input type="radio" name="news_mode" value="manual" <?= $mode === 'manual' ? 'checked' : '' ?>> Wybierz artykuły ręcznie</label>
        </fieldset>
        <div data-news-mode="latest">
            <label for="news-count">Liczba najnowszych artykułów</label>
            <select name="news_count" id="news-count">
                <?php foreach ([2, 3, 4, 5] as $limit): ?>
                <option value="<?= $limit ?>"<?= (string) $limit === (string) $count ? ' selected' : '' ?>><?= $limit ?></option>
                <?php endforeach ?>
            </select>
        </div>
    </div>
    <div class="pt-news-articles" data-news-mode="manual">
        <label for="news-search">Szukaj opublikowanych aktualności</label>
        <input id="news-search" type="search" placeholder="Wpisz tytuł lub datę" data-news-search>
        <p class="pt-help" role="status" data-news-count></p>
        <div class="pt-news-choices" aria-label="Opublikowane aktualności" tabindex="0">
            <?php foreach ($articles as $article):
                $id = (int) $article['id']; ?>
                <label class="kubus-check pt-news-choice">
                    <input type="checkbox" name="news_articles[]" value="<?= $id ?>"<?= in_array($id, $selected, true) ? ' checked' : '' ?>>
                    <span><?= $this->e($article['title']) ?><?php if ($date = KubusHome::articleDate($article)): ?> <time datetime="<?= $date->format('Y-m-d') ?>"><?= $date->format('d.m.Y') ?></time><?php endif ?></span>
                </label>
            <?php endforeach ?>
            <p class="pt-empty" data-news-empty<?= $articles ? ' hidden' : '' ?>>Nie znaleziono aktualności.</p>
        </div>
    </div>
    <button class="pt-button pt-primary">Zapisz aktualności</button>
</form>
