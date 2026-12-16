<?php
$sections = $aboutCopy['sections'];
$contentIds = array_column($sections, 'id');
$documentIds = ['rodo', 'standardy'];
$sectionIds = array_values(array_diff($contentIds, $documentIds));
$photoSection = in_array('zajecia', $sectionIds, true) ? 'zajecia' : ($sectionIds[0] ?? null);
$photo = KubusAbout::activitiesImage($settings);
$photoUrl = CmsContent::image($photo['src']);
$isDefaultPhoto = $photoUrl === KubusAbout::DEFAULT_ACTIVITIES_IMAGE;
$photoAlt = $photo['alt'] !== '' ? $photo['alt'] : ($isDefaultPhoto ? KubusAbout::DEFAULT_ACTIVITIES_ALT : '');

$procedureLinks = [];
foreach (KubusResources::PROCEDURES as $slug => [, $icon]) {
    $procedure = KubusResources::procedure($settings, $slug);
    if (!$procedure['visible'] || KubusResources::filePath($slug, $procedure['file']) === '') { continue; }
    $procedureLinks[] = [
        KubusResources::buttonLabel($slug, $procedure),
        KubusResources::fileUrl($slug),
        $icon,
        strtoupper(KubusResources::fileExtension($procedure['file'])),
    ];
}
if ($procedureLinks) {
    $rodoPosition = array_search('rodo', $contentIds, true);
    array_splice($sections, $rodoPosition === false ? count($sections) : $rodoPosition + 1, 0, [[
        'id' => 'procedury-dla-rodzicow',
        'title' => 'Procedury dla rodziców',
    ]]);
}
?>
<div class="about-page-flow" id="about-sections">
    <?php if (count($sections) > 1): ?>
    <nav class="about-page-nav" aria-label="Na tej stronie">
        <h2>Na tej stronie</h2>
        <ul>
            <?php foreach ($sections as $section): ?><li><a href="#<?= e($section['id']) ?>"><?= e($section['title']) ?></a></li><?php endforeach ?>
        </ul>
    </nav>
    <?php endif ?>
    <div class="about-page-sections"<?= $galleryImages ? ' data-photo-gallery' : '' ?>>
        <?php foreach ($sections as $section):
            $id = $section['id'];
            if ($id === 'procedury-dla-rodzicow') {
                require __DIR__ . '/about-procedure-links.php';
                continue;
            }
            $isDocument = in_array($id, $documentIds, true);
        ?>
        <section class="about-page-panel about-page-panel--<?= e($id) ?>" id="<?= e($id) ?>" aria-labelledby="<?= e($id) ?>-title">
            <h2 id="<?= e($id) ?>-title"><?= e($section['title']) ?></h2>
            <?php if ($isDocument): ?>
            <details class="about-page-document">
                <summary>Przeczytaj dokument</summary>
                <div class="about-page-copy"><?= $section['html'] ?></div>
            </details>
            <?php else: ?>
            <?php if ($id === $photoSection && $photoUrl !== ''): ?>
            <figure class="about-page-photo about-page-photo--activities">
                <img src="<?= e($photoUrl) ?>"<?php if ($isDefaultPhoto): ?> srcset="/utils/images/przedszkole/zajecia-480.webp 480w, <?= e($photoUrl) ?> 900w" sizes="(max-width: 760px) 88vw, 360px"<?php endif ?> width="900" height="600" alt="<?= e($photoAlt) ?>" loading="lazy" decoding="async">
            </figure>
            <?php endif ?>
            <div class="about-page-copy"><?= $section['html'] ?></div>
            <?php if ($id === 'posilki'): ?><a class="under-link" href="/jadlospis">Zobacz aktualny jadłospis <span aria-hidden="true">→</span></a><?php endif ?>
            <?php endif ?>
        </section>
        <?php endforeach ?>
        <?php if ($galleryImages): ?><script type="application/json" id="photo-gallery-sizes"><?= json_encode($galleryImages, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) ?></script><?php endif ?>
    </div>
</div>
