<?php
$notices = array_filter(KubusHome::notices(), fn($notice) => $notice['is_visible'] && ($notice['title'] !== '' || $notice['content'] !== ''));
$layout = fn($notice) => ($notice['layout'] ?? 'auto') === 'auto' ? ($notice['block_key'] === 'standards' ? 'banner' : 'auto') : $notice['layout'];
$cards = array_filter($notices, fn($notice) => $layout($notice) !== 'banner');
$tags = [
    'photographer' => 'Wydarzenie', 'activities' => 'Zajęcia fakultatywne', 'health' => 'Zdrowie',
    'language' => 'Kultura języka', 'media' => 'Tablety i telefony',
];
$noticeIcon = static function (array $notice) {
    $icon = $notice['selected_icon'] ?? 'auto';
    if ($icon === 'auto' && $notice['icon'] !== '') {
        echo '<svg class="icon" aria-hidden="true"><use href="#i-' . e($notice['icon']) . '"></use></svg>';
    } elseif (!in_array($icon, ['auto', 'none'], true) && isset(KubusHome::NOTICE_ICONS[$icon])) {
        echo '<img class="icon" src="/utils/vendor/lucide/' . e($icon) . '.svg" width="24" height="24" alt="">';
    }
};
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
            <?php foreach ($cards as $notice):
                $style = $layout($notice);
                $key = $notice['block_key'];
                $variant = $style === 'auto' ? ($key === 'photographer' ? 'photo' : $key) : $style;
                $tag = $tags[$key] ?? '';
                $icon = $notice['selected_icon'] ?? 'auto';
                $hasIcon = $icon !== 'none' && ($icon !== 'auto' || $notice['icon'] !== '');
            ?>
                <article class="pcard pcard--<?= e($variant) ?>">
                    <?php if ($tag !== '' || $hasIcon): ?>
                        <p class="pcard__tag<?= $tag === '' ? ' pcard__tag--icon' : '' ?>"><?php $noticeIcon($notice) ?><?= e($tag) ?></p>
                    <?php endif ?>
                    <?php if ($notice['title'] !== ''): ?><h3><?= e($notice['title']) ?></h3><?php endif ?>
                    <?php if ($notice['content'] !== ''): ?><div class="notice-copy"><?= $notice['content'] ?></div><?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
        <?php endif ?>
        <?php foreach ($notices as $notice): ?>
            <?php if ($layout($notice) !== 'banner') continue; ?>
            <aside class="parents-strip"<?= $notice['title'] !== '' ? ' aria-label="' . e($notice['title']) . '"' : '' ?>>
                <?php $noticeIcon($notice) ?>
                <div class="notice-copy">
                    <?php if ($notice['title'] !== ''): ?><h3><?= e($notice['title']) ?></h3><?php endif ?>
                    <?= $notice['content'] ?>
                </div>
            </aside>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>
