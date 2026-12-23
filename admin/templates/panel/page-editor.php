<?php
$isNew = empty($this->record['id']);
$id = (int) ($this->record['id'] ?? 0);
$fixedPath = $this->record['public_path'] ?? '';
$isAbout = !$isNew && CmsSite::pagePath($this->record) === KubusAbout::PATH;
$retryPage = $this->error && ($_POST['action'] ?? '') === 'page';
$checked = fn($name, $value) => $retryPage ? isset($_POST[$name]) : !empty($value);
?>
<?php if (rtrim($fixedPath, '/') === '/kontakt'): ?>
    <p class="pt-note">Dane kontaktowe, numer konta i mapę zmienisz w zakładce <a href="/admin/cms?section=contact">Ustawienia</a>. Te dane mają pierwszeństwo przed wpisami w treści.</p>
<?php endif ?>
<form method="post" enctype="multipart/form-data" class="kubus-editor" id="editor" data-live-form>
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="page">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="noindex_fields" value="1">
    <section class="pt-panel">
        <?php if ($isAbout): ?>
            <div class="pt-panel-heading">
                <h2><?= $this->e($this->record['title']) ?></h2>
                <a class="pt-button pt-ghost" href="#about-procedures">Procedury dla rodziców</a>
            </div>
        <?php else: ?>
            <h2><?= $isNew ? 'Nowa podstrona' : $this->e($this->record['title']) ?></h2>
        <?php endif ?>
        <div class="pt-columns">
            <div><label for="title">Tytuł</label><input id="title" name="title" maxlength="255" value="<?= $this->field('title') ?>" <?= $isNew ? 'data-slug-source' : '' ?> required></div>
            <div>
                <label for="url">Adres</label>
                <?php if ($fixedPath): ?>
                    <input id="url" value="<?= $this->e($fixedPath) ?>" readonly>
                    <p class="pt-help">Adres zachowany z poprzedniej witryny.</p>
                <?php else: ?>
                    <input id="url" name="url" maxlength="160" value="<?= $this->field('url') ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" data-slug-target required>
                <?php endif ?>
            </div>
            <div>
                <label for="parent-id">Strona nadrzędna</label>
                <select id="parent-id" name="parent_id">
                    <option value="0">Bez strony nadrzędnej</option>
                    <?php foreach ($this->records as $parent): if ((int) $parent['id'] === $id || $this->isHiddenPage($parent) || $this->childSection((int) $parent['id'])) continue; ?>
                    <option value="<?= (int) $parent['id'] ?>" <?= (int) ($this->record['parent_id'] ?? 0) === (int) $parent['id'] ? 'selected' : '' ?><?= KubusOffer::isRoot($parent) ? ' data-offer-parent' : '' ?>><?= $this->e($parent['title']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div>
                <label for="page-group-id">Kategoria w panelu</label>
                <?php
                $chosenCategory = $retryPage ? ($_POST['page_group_id'] ?? 'auto') : $this->pageCategoryKey((int) ($this->record['page_group_id'] ?? 0));
                ?>
                <select id="page-group-id" name="page_group_id">
                    <option value="auto"<?= $chosenCategory === 'auto' ? ' selected' : '' ?>>Automatyczna</option>
                    <?php foreach (array_diff_key($this->pageCategoryLabels(), ['all' => true]) as $key => $label):
                        $value = str_starts_with($key, 'custom-') ? substr($key, 7) : $key;
                    ?>
                    <option value="<?= $this->e($value) ?>"<?= in_array($chosenCategory, [$key, $value], true) ? ' selected' : '' ?>><?= $this->e($label) ?></option>
                    <?php endforeach ?>
                </select>
                <details class="pt-page-group-new"<?= $this->field('page_group_new') !== '' ? ' open' : '' ?>>
                    <summary>Utwórz kategorię</summary>
                    <label class="pt-sr" for="page-group-new">Nazwa nowej kategorii</label>
                    <input id="page-group-new" name="page_group_new" maxlength="100" placeholder="Nazwa nowej kategorii" value="<?= $this->field('page_group_new') ?>">
                    <p class="pt-help">Zapisanie strony przypisze ją do wpisanej kategorii.</p>
                </details>
            </div>
        </div>
        <?php
        $offerIcon = $this->record['offer_icon'] ?? $this->settings[KubusOffer::iconSetting($id)] ?? 'auto';
        $defaultIcon = KubusOffer::defaultIcon($this->record['url'] ?? '');
        ?>
        <div data-offer-icon-picker>
            <label for="offer-icon">Ikona na liście ofert</label>
            <div class="pt-offer-icon-picker">
                <select id="offer-icon" name="offer_icon" aria-describedby="offer-icon-help">
                    <option value="auto" data-icon-src="/utils/vendor/lucide/<?= $this->e($defaultIcon) ?>.svg">Domyślna (<?= $this->e(KubusOffer::ICONS[$defaultIcon]) ?>)</option>
                    <?php foreach (KubusOffer::ICONS as $key => $label): ?>
                        <option value="<?= $this->e($key) ?>" data-icon-src="/utils/vendor/lucide/<?= $this->e($key) ?>.svg"<?= $key === $offerIcon ? ' selected' : '' ?>><?= $this->e($label) ?></option>
                    <?php endforeach ?>
                </select>
                <img data-offer-icon-preview src="/utils/vendor/lucide/<?= $this->e(isset(KubusOffer::ICONS[$offerIcon]) ? $offerIcon : $defaultIcon) ?>.svg" width="24" height="24" alt="">
            </div>
            <p class="pt-help" id="offer-icon-help">Ikona na kafelku podstrony w „Ofercie edukacyjnej”. Zdjęcie nagłówka ustawisz osobno.</p>
        </div>
        <label for="content-short">Krótki opis na liście</label>
        <textarea id="content-short" name="content_short" rows="2" maxlength="400"><?= $this->field('content_short') ?></textarea>
    </section>
    <section class="pt-panel">
        <h2>Treść strony</h2>
        <label for="content">Treść</label>
        <?php if ($fixedPath === KubusResources::SCHEDULES['activity-plan']['url']): ?>
            <input type="hidden" name="content_version" value="<?= $this->field('content_version', hash('sha256', (string) $this->record['content'])) ?>">
        <?php endif ?>
        <div class="pt-editor-media-category">
            <label for="editor-upload-category">Kategoria nowych obrazów w edytorze</label>
            <select id="editor-upload-category">
                <option value="0">Bez kategorii</option>
                <?php $this->categoryOptions(); ?>
            </select>
        </div>
        <textarea id="content" name="content" class="cms-editor" rows="14"<?= $this->error && isset($_POST['content']) ? ' data-retry' : '' ?>><?= $this->field('content') ?></textarea>
        <?php if ($isAbout):
            $aboutPhoto = KubusAbout::activitiesImage($this->settings);
            $photoValue = CmsContent::image($this->record['about_activities_image'] ?? $aboutPhoto['src']);
            $photoAlt = $this->record['about_activities_alt'] ?? $aboutPhoto['alt'];
        ?>
            <fieldset id="about-activities-photo" class="pt-columns">
                <legend>Zdjęcie w treści</legend>
                <?php $this->mediaField('about_activities_image', $photoValue, 'Zdjęcie przy sekcji „Zajęcia i wsparcie dzieci”', 'image',
                    'Zdjęcie zmieni się po zapisaniu podstrony.', ['allowEmpty' => true, 'fallback' => '']); ?>
                <div>
                    <label for="about-activities-alt">Tekst alternatywny zdjęcia w treści</label>
                    <input id="about-activities-alt" name="about_activities_alt" value="<?= $this->e($photoAlt) ?>" maxlength="255">
                </div>
            </fieldset>
        <?php endif ?>
        <div class="pt-columns">
            <?php if (rtrim($fixedPath, '/') === '/orkiestra-kubusia-puchatka'): ?>
                <?php $this->mediaField('page_image', $this->record['img'] ?? '', 'Zdjęcie w nagłówku', 'image',
                    'Możesz wybrać zdjęcie z treści Orkiestry. Usuń wybór i zapisz podstronę, aby przywrócić ilustrację instrumentów.',
                    ['allowEmpty' => true, 'fallback' => '/utils/images/sekcje/orkiestra-640.webp']); ?>
            <?php else: ?>
                <?php $this->mediaField('page_image', $this->record['img'] ?? '', 'Zdjęcie w nagłówku', 'image', '',
                    ['allowEmpty' => true, 'fallback' => '']); ?>
            <?php endif ?>
            <div><label for="page-image-alt">Tekst alternatywny zdjęcia</label><input id="page-image-alt" name="page_image_alt" maxlength="255" value="<?= $this->field('img_title') ?>"></div>
        </div>
    </section>
    <section class="pt-panel">
        <h2>Publikacja i wyszukiwarki</h2>
        <label class="kubus-check"><input type="checkbox" name="is_published" value="1" <?= $checked('is_published', $this->record['is_published'] ?? false) ? 'checked' : '' ?>> Pokaż na stronie</label>
        <label class="kubus-check"><input type="checkbox" name="noindex" value="1" <?= $checked('noindex', $this->record['is_hide'] ?? false) ? 'checked' : '' ?>> Wyłącz indeksację podstrony</label>
        <label for="title-seo">Tytuł SEO</label>
        <input id="title-seo" name="title_seo" maxlength="255" value="<?= $this->field('title_seo') ?>">
        <label for="description">Opis SEO</label>
        <textarea id="description" name="description" rows="3" maxlength="1500"><?= $this->field('description') ?></textarea>
    </section>
    <div class="pt-row-actions">
        <button class="pt-button pt-primary">Zapisz podstronę</button>
        <a class="pt-button pt-ghost" href="<?= $this->e($this->pageListQuery()) ?>#own-pages">Wróć do listy</a>
    </div>
</form>
<?php if ($isAbout) require __DIR__ . '/about-procedures.php'; ?>
