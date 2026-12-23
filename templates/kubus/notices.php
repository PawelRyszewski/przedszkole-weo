<?php
$today = date('Y-m-d');
$notices = array_filter(KubusHome::notices(), fn($notice) =>
    KubusHome::noticeStatus($notice, $today) === 'visible' && ($notice['title'] !== '' || $notice['content'] !== ''));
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
        <div class="parents-grid">
            <?php foreach ($notices as $notice):
                $variant = KubusHome::noticeVariant($notice);
            ?>
                <?php if ($variant === 'banner'): ?>
                    <aside class="parents-strip"<?= $notice['title'] !== '' ? ' aria-label="' . e($notice['title']) . '"' : '' ?>>
                        <?php $noticeIcon($notice) ?>
                        <div class="notice-copy">
                            <?php if ($notice['title'] !== ''): ?><h3><?= e($notice['title']) ?></h3><?php endif ?>
                            <?= CmsEmail::protectHtml(CmsContent::pdfLinks($notice['content'])) ?>
                        </div>
                    </aside>
                    <?php continue ?>
                <?php endif ?>
                <?php
                $tag = $tags[$notice['block_key']] ?? '';
                $icon = $notice['selected_icon'] ?? 'auto';
                $hasIcon = $icon !== 'none' && ($icon !== 'auto' || $notice['icon'] !== '');
            ?>
                <article class="pcard pcard--<?= e($variant) ?>">
                    <?php if ($tag !== '' || $hasIcon): ?>
                        <p class="pcard__tag<?= $tag === '' ? ' pcard__tag--icon' : '' ?>"><?php $noticeIcon($notice) ?><?= e($tag) ?></p>
                    <?php endif ?>
                    <?php if ($notice['title'] !== ''): ?><h3><?= e($notice['title']) ?></h3><?php endif ?>
                    <?php if ($notice['content'] !== ''): ?><div class="notice-copy"><?= CmsEmail::protectHtml(CmsContent::pdfLinks($notice['content'])) ?></div><?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?php endif ?>
