<?php
$homePage = CmsContent::query("SELECT title_seo,description FROM pages WHERE route='home' LIMIT 1")[0] ?? [];
$fields = [
    'brand_name' => ['Nazwa placówki', 1], 'hero_title' => ['Nagłówek powitania', 1], 'hero_lead' => ['Opis powitania', 2],
    'about_title' => ['Nagłówek „O przedszkolu”', 1], 'about_summary' => ['Opis przedszkola', 3], 'recruitment' => ['Informacja o zapisach', 2],
    'address' => ['Adres przedszkola', 2], 'phone' => ['Telefon stacjonarny', 1],
    'mobile_phone' => ['Telefon komórkowy', 1], 'email' => ['E-mail przedszkola', 1],
];
$post = $this->error && ($_POST['action'] ?? '') === 'settings';
?>
<nav class="pt-jump" aria-label="Części tej strony"><span>Na tej stronie:</span> <a href="#home-texts">Bloki i teksty</a> <a href="#home-procedures">Procedury</a> <a href="#home-news">Aktualności</a> <a href="#notices-heading">Ważne informacje</a></nav>
<form method="post" class="kubus-editor" id="home-texts">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="settings">
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Widoczne bloki</legend>
        <div class="kubus-check-grid">
            <?php foreach (KubusHome::BLOCKS as $key => $label): ?>
                <label class="kubus-check"><input type="checkbox" name="home_<?= $key ?>" value="1" <?= ($post ? isset($_POST['home_' . $key]) : KubusHome::enabled($this->settings, $key)) ? 'checked' : '' ?>> <?= $label ?></label>
            <?php endforeach ?>
        </div>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Teksty i kontakt</legend>
        <div class="pt-columns">
            <?php foreach ($fields as $key => [$label, $rows]): $value = $this->e($post ? ($_POST[$key] ?? '') : ($this->settings[$key] ?? '')); ?>
                <div>
                    <label for="<?= $key ?>"><?= $label ?></label>
                    <?php if ($rows === 1): ?>
                        <input id="<?= $key ?>" name="<?= $key ?>" type="<?= str_ends_with($key, 'email') ? 'email' : 'text' ?>" value="<?= $value ?>" maxlength="2000" <?= in_array($key, ['brand_name','hero_title'], true) ? 'required' : '' ?>>
                    <?php else: ?>
                        <textarea id="<?= $key ?>" name="<?= $key ?>" rows="<?= $rows ?>" maxlength="2000"><?= $value ?></textarea>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset" id="seo">
        <legend>Wyszukiwarki</legend>
        <label for="seo-title">Tytuł strony głównej</label>
        <input id="seo-title" name="seo_title_pl" maxlength="255" value="<?= $this->e($post ? ($_POST['seo_title_pl'] ?? '') : ($homePage['title_seo'] ?? '')) ?>">
        <label for="seo-description">Opis strony głównej</label>
        <textarea id="seo-description" name="seo_description_pl" rows="2" maxlength="500"><?= $this->e($post ? ($_POST['seo_description_pl'] ?? '') : ($homePage['description'] ?? '')) ?></textarea>
        <label class="kubus-check"><input type="checkbox" name="site_ready" value="1" <?= ($post ? isset($_POST['site_ready']) : ($this->settings['site_ready'] ?? '') === '1') ? 'checked' : '' ?>> Zezwól na indeksację witryny</label>
    </fieldset>
    <div class="pt-form-actions"><button class="pt-button pt-primary">Zapisz stronę główną</button></div>
</form>
<?php require __DIR__ . '/home-procedures.php'; ?>
<?php require __DIR__ . '/home-news.php'; ?>
<?php require __DIR__ . '/home-notices.php'; ?>
