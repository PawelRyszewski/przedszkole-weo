<?php
$menu = KubusHome::menuData($this->settings);
$post = $this->error && isset($_POST['week']) ? $_POST : [];
?>
<form method="post" class="kubus-editor">
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="meal_menu">
    <section class="pt-panel">
        <label for="meal-week">Poniedziałek rozpoczynający tydzień</label>
        <input type="date" id="meal-week" name="week" value="<?= $this->e($post['week'] ?? $menu['week'] ?? '') ?>">
        <p class="pt-help">Datę możesz zostawić pustą. Ukrycie posiłku lub godziny zachowuje wpisane dane.</p>
    </section>
    <?php foreach (KubusHome::MEALS as $key => $label): ?>
        <?php $meal = $post ? ($post['meals'][$key] ?? []) : ($menu['meals'][$key] ?? []); ?>
        <fieldset class="pt-panel kubus-fieldset">
            <legend><?= $label ?></legend>
            <div class="kubus-controls">
                <label class="kubus-check"><input type="checkbox" name="meals[<?= $key ?>][enabled]" value="1" <?= !empty($meal['enabled']) ? 'checked' : '' ?>> Pokaż posiłek</label>
                <label class="kubus-check"><input type="checkbox" name="meals[<?= $key ?>][show_time]" value="1" <?= !empty($meal['show_time']) ? 'checked' : '' ?>> Pokaż godzinę na stronie</label>
                <div><label for="time-<?= $key ?>">Godzina</label><input id="time-<?= $key ?>" type="time" name="meals[<?= $key ?>][time]" value="<?= $this->e($meal['time'] ?? '') ?>"></div>
            </div>
            <div class="kubus-day-fields">
            <?php foreach (KubusHome::DAYS as $day => $name): ?>
                <div>
                    <label for="meal-<?= $key . '-' . $day ?>"><?= $name ?></label>
                    <textarea id="meal-<?= $key . '-' . $day ?>" name="meals[<?= $key ?>][days][<?= $day ?>]" rows="3" maxlength="1600"><?= $this->e($meal['days'][$day] ?? '') ?></textarea>
                </div>
            <?php endforeach ?>
            </div>
        </fieldset>
    <?php endforeach ?>
    <div><button class="pt-button pt-primary">Zapisz jadłospis</button></div>
</form>
