<?php
$notices = array_filter(KubusHome::notices(), fn($notice) => $notice['is_visible'] && ($notice['title'] !== '' || $notice['content'] !== ''));
$cards = array_filter($notices, fn($notice) => $notice['block_key'] !== 'standards');
$tags = [
    'photographer' => 'Wydarzenie', 'activities' => 'Zajęcia fakultatywne', 'health' => 'Zdrowie',
    'language' => 'Kultura języka', 'media' => 'Tablety i telefony',
];
?>
<?php if ($notices): ?>
<section aria-labelledby="dla-rodzicow-title" class="sec sec--parents" id="dla-rodzicow">
    <div class="wrap sec__content">
        <header class="parents-head">
            <p class="parents-kicker">Dla rodziców</p>
            <h2 id="dla-rodzicow-title">Ważne informacje</h2>
        </header>
        <?php if ($cards): ?>
        <div class="parents-grid">
            <?php foreach ($cards as $notice): ?>
                <article class="pcard pcard--<?= $notice['block_key'] === 'photographer' ? 'photo' : e($notice['block_key']) ?>">
                    <?php if (isset($tags[$notice['block_key']])): ?>
                        <p class="pcard__tag"><svg class="icon" aria-hidden="true"><use href="#i-<?= e($notice['icon']) ?>"></use></svg><?= e($tags[$notice['block_key']]) ?></p>
                    <?php endif ?>
                    <?php if ($notice['title'] !== ''): ?><h3><?= e($notice['title']) ?></h3><?php endif ?>
                    <?php if ($notice['content'] !== ''): ?><div class="notice-copy"><?= $notice['content'] ?></div><?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
        <?php endif ?>
        <?php foreach ($notices as $notice): ?>
            <?php if ($notice['block_key'] !== 'standards') continue; ?>
            <aside class="parents-strip" aria-label="<?= e($notice['title']) ?>">
                <svg class="icon" aria-hidden="true"><use href="#i-shield"></use></svg>
                <div><strong><?= e($notice['title']) ?>.</strong> <?= $notice['content'] ?></div>
            </aside>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
