<?php
$homePage = CmsContent::query("SELECT title_seo,description FROM pages WHERE route='home' LIMIT 1")[0] ?? [];
$fields = [
    'brand_name' => ['Nazwa placówki', 1], 'hero_title' => ['Nagłówek powitania', 1], 'hero_lead' => ['Opis powitania', 2],
    'about_title' => ['Nagłówek „O przedszkolu”', 1], 'about_summary' => ['Opis przedszkola', 3], 'recruitment' => ['Informacja o zapisach', 2],
    'home_address' => ['Adres w stopce strony głównej', 2], 'home_phone' => ['Telefon w stopce strony głównej', 1],
    'home_email' => ['E-mail w stopce strony głównej', 1], 'address' => ['Adres w stopce podstron', 2],
    'phone' => ['Telefon w stopce podstron', 1], 'email' => ['E-mail w stopce podstron', 1],
];
$post = $this->error && ($_POST['action'] ?? '') === 'settings';
?>
<form method="post" class="kubus-editor">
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
    <section class="pt-panel" aria-labelledby="notices-heading">
        <h2 id="notices-heading">Ważne informacje</h2>
        <div class="kubus-notice-fields">
        <?php foreach (KubusHome::notices() as $notice): $id = (int) $notice['id']; ?>
            <details class="kubus-note">
                <summary><?= $this->e($notice['title'] ?: 'Komunikat ' . $id) ?></summary>
                <label class="kubus-check"><input type="checkbox" name="notice_visible_<?= $id ?>" value="1" <?= ($post ? isset($_POST['notice_visible_' . $id]) : $notice['is_visible']) ? 'checked' : '' ?>> Pokaż kartę na stronie</label>
                <label for="notice-title-<?= $id ?>">Tytuł</label>
                <input id="notice-title-<?= $id ?>" name="notice_title_<?= $id ?>" maxlength="160" value="<?= $this->e($post ? ($_POST['notice_title_' . $id] ?? '') : $notice['title']) ?>">
                <label for="notice-content-<?= $id ?>">Treść <small>(możesz użyć podstawowego HTML)</small></label>
                <textarea id="notice-content-<?= $id ?>" name="notice_content_<?= $id ?>" rows="6" maxlength="22000"><?= $this->e($post ? ($_POST['notice_content_' . $id] ?? '') : $notice['content']) ?></textarea>
            </details>
        <?php endforeach ?>
        </div>
    </section>
    <fieldset class="pt-panel kubus-fieldset" id="seo">
        <legend>Wyszukiwarki</legend>
        <label for="seo-title">Tytuł strony głównej</label>
        <input id="seo-title" name="seo_title_pl" maxlength="255" value="<?= $this->e($post ? ($_POST['seo_title_pl'] ?? '') : ($homePage['title_seo'] ?? '')) ?>">
        <label for="seo-description">Opis strony głównej</label>
        <textarea id="seo-description" name="seo_description_pl" rows="2" maxlength="500"><?= $this->e($post ? ($_POST['seo_description_pl'] ?? '') : ($homePage['description'] ?? '')) ?></textarea>
        <label class="kubus-check"><input type="checkbox" name="site_ready" value="1" <?= ($post ? isset($_POST['site_ready']) : ($this->settings['site_ready'] ?? '') === '1') ? 'checked' : '' ?>> Zezwól na indeksację witryny</label>
    </fieldset>
    <div><button class="pt-button pt-primary">Zapisz stronę główną</button></div>
</form>
