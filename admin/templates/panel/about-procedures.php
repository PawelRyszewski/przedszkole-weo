<section class="pt-panel" id="about-procedures" aria-labelledby="about-procedures-title">
    <h2 id="about-procedures-title">Procedury dla rodziców</h2>
    <p class="pt-help">Przyciski do dokumentów znajdują się pod blokiem RODO na stronie „O przedszkolu”.</p>
    <div class="pt-procedures">
        <?php foreach (KubusResources::PROCEDURES as $slug => [$title]):
            $data = KubusResources::procedure($this->settings, $slug);
            $inputId = 'file-' . $slug;
            $post = $this->error && ($_POST['action'] ?? '') === 'parent_procedure' && ($_POST['resource'] ?? '') === $slug;
        ?>
            <form method="post" enctype="multipart/form-data" action="/admin/cms?section=pages&amp;id=<?= $id ?>">
                <?php $this->csrf() ?>
                <input type="hidden" name="action" value="parent_procedure">
                <input type="hidden" name="resource" value="<?= $this->e($slug) ?>">
                <fieldset class="kubus-fieldset">
                    <legend><?= $this->e($title) ?></legend>
                    <?php $resourceKey = $slug; require __DIR__ . '/resource-label.php'; ?>
                    <?php require __DIR__ . '/resource-file.php'; ?>
                    <label class="kubus-check"><input type="checkbox" name="resource_visible" value="1" <?= ($post ? isset($_POST['resource_visible']) : $data['visible']) ? 'checked' : '' ?>> Pokaż na stronie „O przedszkolu”</label>
                    <button class="pt-button pt-primary">Zapisz procedurę</button>
                </fieldset>
            </form>
        <?php endforeach ?>
    </div>
</section>
