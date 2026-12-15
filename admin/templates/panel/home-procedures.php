<section class="pt-panel" aria-labelledby="home-procedures">
    <h2 id="home-procedures">Procedury dla rodziców</h2>
    <p class="pt-help">Widoczne procedury pojawiają się pod skrótami na stronie głównej.</p>
    <div class="pt-procedures">
        <?php foreach (KubusResources::PROCEDURES as $slug => [$title]):
            $data = KubusResources::procedure($this->settings, $slug);
            $inputId = 'file-' . $slug;
            $post = $this->error && ($_POST['action'] ?? '') === 'parent_procedure' && ($_POST['resource'] ?? '') === $slug;
        ?>
            <form method="post" enctype="multipart/form-data">
                <?php $this->csrf() ?>
                <input type="hidden" name="action" value="parent_procedure">
                <input type="hidden" name="resource" value="<?= $this->e($slug) ?>">
                <fieldset class="kubus-fieldset">
                    <legend><?= $this->e($title) ?></legend>
                    <?php $resourceKey = $slug; require __DIR__ . '/resource-label.php'; ?>
                    <?php require __DIR__ . '/resource-file.php'; ?>
                    <label class="kubus-check"><input type="checkbox" name="resource_visible" value="1" <?= ($post ? isset($_POST['resource_visible']) : $data['visible']) ? 'checked' : '' ?>> Pokaż na stronie głównej</label>
                    <button class="pt-button pt-primary">Zapisz procedurę</button>
                </fieldset>
            </form>
        <?php endforeach ?>
    </div>
</section>
