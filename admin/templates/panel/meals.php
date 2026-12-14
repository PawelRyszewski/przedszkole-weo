<?php
$menu = KubusHome::menuData($this->settings);
$post = $this->error && isset($_POST['mode']) ? $_POST : [];
$mode = in_array($post['mode'] ?? '', ['table', 'image'], true) ? $post['mode'] : $menu['mode'];
$tablePost = $post && $mode === 'table';
$imagePost = $post && $mode === 'image';
$fruitEnabled = $tablePost && isset($post['fruit_enabled']) ? $post['fruit_enabled'] === '1' : $menu['fruit_enabled'];
$catalog = require __DIR__ . '/meal-templates.php';
?>
<?php require __DIR__ . '/meal-export.php'; ?>
<form method="post" enctype="multipart/form-data" class="kubus-editor" data-meal-editor>
    <?php $this->csrf() ?>
    <input type="hidden" name="action" value="meal_menu">
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Obowiązywanie jadłospisu</legend>
        <div class="pt-columns">
            <div>
                <label for="meal-from">Data od</label>
                <input type="date" id="meal-from" name="date_from" value="<?= $this->e($post['date_from'] ?? $menu['date_from']) ?>">
            </div>
            <div>
                <label for="meal-to">Data do</label>
                <input type="date" id="meal-to" name="date_to" value="<?= $this->e($post['date_to'] ?? $menu['date_to']) ?>">
            </div>
        </div>
        <p class="pt-help">Podaj obie daty lub pozostaw oba pola puste. Zakres pojawi się pod tytułem jadłospisu.</p>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset">
        <legend>Format jadłospisu</legend>
        <div class="kubus-controls">
            <label class="kubus-check"><input type="radio" name="mode" value="table" <?= $mode === 'table' ? 'checked' : '' ?>> Tabela posiłków</label>
            <label class="kubus-check"><input type="radio" name="mode" value="image" <?= $mode === 'image' ? 'checked' : '' ?>> Grafika</label>
        </div>
        <p class="pt-help">Na stronie pojawi się wybrany format. Poprzednio zapisane dane drugiego formatu pozostaną dostępne.</p>
    </fieldset>
    <fieldset class="pt-panel kubus-fieldset" data-meal-mode="image">
        <legend>Grafika jadłospisu</legend>
        <div class="pt-category-row">
            <div>
                <label for="meal-image-template">Szablon graficzny</label>
                <select id="meal-image-template" data-meal-image-template>
                    <option value="">Wybierz z listy</option>
                    <?php foreach ($catalog['images'] as $label => $image): ?>
                    <option value="<?= $this->e($image) ?>"><?= $this->e($label) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <button class="pt-button" type="button" data-load-meal-image-template disabled>Użyj grafiki</button>
        </div>
        <details class="pt-meal-template-preview" data-meal-image-preview hidden>
            <summary>Podgląd grafiki</summary>
            <img class="pt-meal-template-image" alt="" decoding="async">
        </details>
        <p role="status" data-meal-image-template-status></p>
        <?php $this->mediaField('meal_image', $imagePost && is_string($_POST['meal_image'] ?? null) ? $_POST['meal_image'] : $menu['image'], 'Grafika jadłospisu', 'image', '', ['fallback' => '', 'category' => $this->mealCategory()]); ?>
        <label for="meal-image-alt">Opis alternatywny grafiki <span class="pt-muted">(opcjonalnie)</span></label>
        <textarea id="meal-image-alt" name="image_alt" rows="2" maxlength="350"><?= $this->e($imagePost ? ($_POST['image_alt'] ?? '') : $menu['image_alt']) ?></textarea>
    </fieldset>
    <fieldset class="kubus-editor kubus-meal-fields" data-meal-mode="table">
        <legend class="pt-sr">Tabela posiłków</legend>
        <?php
        $templates = $catalog['weeks'];
        $renderWeek = static function (array $menu): void {
            require dirname(__DIR__, 3) . '/templates/kubus/meal-week.php';
        };
        ?>
        <section class="pt-panel" aria-labelledby="meal-templates-heading">
            <h2 id="meal-templates-heading">Szablony jadłospisu</h2>
            <div class="pt-category-row">
                <div>
                    <label for="meal-template">Wybierz szablon</label>
                    <select id="meal-template" data-meal-template>
                        <option value="">Wybierz z listy</option>
                        <?php foreach (array_keys($templates) as $index => $label): ?>
                        <option value="<?= $index ?>"><?= $this->e($label) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <button class="pt-button" type="button" data-load-meal-template disabled>Wczytaj szablon</button>
            </div>
            <p class="pt-help">Szablon uzupełni tygodniową tabelę, owoce i informację o alergenach. Sprawdź je przed zapisaniem i ustaw daty obowiązywania.</p>
            <p role="status" data-meal-template-status></p>
            <details class="pt-meal-template-preview" data-meal-preview hidden>
                <summary>Podgląd tygodnia</summary>
                <div data-meal-preview-body></div>
            </details>
            <?php foreach ($templates as $label => $week):
                $example = ['allergens' => $catalog['allergens'], 'fruit_days' => array_fill_keys(array_keys(KubusHome::DAYS), 'Owoce'), 'meals' => []];
                foreach (['breakfast', 'lunch', 'snack'] as $column => $key) {
                    $example['meals'][$key] = [
                        'enabled' => true,
                        'days' => array_combine(array_keys(KubusHome::DAYS), array_column($week, $column)),
                    ];
                }
            ?>
            <template data-meal-preview-template>
                <?php $renderWeek($example); ?>
                <?php if (isset($catalog['images'][$label])): ?><p><a href="<?= $this->e($catalog['images'][$label]) ?>" target="_blank" rel="noopener">Otwórz grafikę źródłową</a></p><?php endif ?>
            </template>
            <?php endforeach ?>
            <script type="application/json" data-meal-templates><?= json_encode(['weeks' => array_values($templates), 'allergens' => $catalog['allergens']], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
        </section>
        <?php foreach (KubusHome::MEALS as $key => $label): ?>
            <?php $meal = $tablePost ? ($post['meals'][$key] ?? []) : ($menu['meals'][$key] ?? []); ?>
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
        <fieldset class="pt-panel kubus-fieldset">
            <legend>Owoce</legend>
            <div class="kubus-controls">
                <input type="hidden" name="fruit_enabled" value="0">
                <label class="kubus-check"><input type="checkbox" name="fruit_enabled" value="1"<?= $fruitEnabled ? ' checked' : '' ?>> Pokaż owoce w jadłospisie</label>
            </div>
            <p class="pt-help">Ukrycie kolumny zachowuje wpisy. Kolumna pojawia się, gdy opcja jest włączona i uzupełniono co najmniej jeden dzień.</p>
            <div class="kubus-day-fields">
            <?php foreach (KubusHome::DAYS as $day => $name): ?>
                <div>
                    <label for="meal-fruit-<?= $day ?>"><?= $name ?></label>
                    <input id="meal-fruit-<?= $day ?>" name="fruit_days[<?= $day ?>]" maxlength="160" value="<?= $this->e(($tablePost ? $post['fruit_days'] : $menu['fruit_days'])[$day] ?? '') ?>">
                </div>
            <?php endforeach ?>
            </div>
        </fieldset>
        <section class="pt-panel">
            <label for="meal-allergens">Informacja o alergenach <span class="pt-muted">(opcjonalnie)</span></label>
            <textarea id="meal-allergens" name="allergens" rows="3" maxlength="2000"><?= $this->e($tablePost ? ($_POST['allergens'] ?? '') : $menu['allergens']) ?></textarea>
            <p class="pt-help">Podpis pojawi się pod tabelą jadłospisu.</p>
        </section>
    </fieldset>
    <div class="pt-form-actions"><button class="pt-button pt-primary">Zapisz jadłospis</button></div>
</form>
