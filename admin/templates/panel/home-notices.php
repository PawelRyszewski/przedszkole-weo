<?php
$notices = KubusHome::notices();
$failedSave = $this->error && ($_POST['action'] ?? '') === 'notice_save';
$failedId = $failedSave ? filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT) : false;
?>
<section class="pt-panel kubus-notices" aria-labelledby="notices-heading">
    <h2 id="notices-heading">Ważne informacje</h2>
    <details class="kubus-note"<?= $failedId === 0 ? ' open' : '' ?>>
        <summary>Dodaj kartę</summary>
        <form method="post" class="kubus-editor kubus-note-form">
            <?php $this->csrf() ?>
            <input type="hidden" name="action" value="notice_save">
            <div>
                <label for="notice-new-title">Tytuł</label>
                <input id="notice-new-title" name="notice_title" maxlength="160" value="<?= $this->e($failedId === 0 ? ($_POST['notice_title'] ?? '') : '') ?>">
            </div>
            <div>
                <label for="notice-new-content">Treść <small>(możesz użyć podstawowego HTML)</small></label>
                <textarea id="notice-new-content" name="notice_content" rows="4" maxlength="22000"><?= $this->e($failedId === 0 ? ($_POST['notice_content'] ?? '') : '') ?></textarea>
            </div>
            <label class="kubus-check"><input type="checkbox" name="notice_visible" value="1" <?= $failedId !== 0 || isset($_POST['notice_visible']) ? 'checked' : '' ?>> Pokaż kartę na stronie</label>
            <div><button class="pt-button pt-primary">Dodaj kartę</button></div>
        </form>
    </details>

    <?php if (!$notices): ?><p>Brak kart. Dodaj pierwszą, aby uzupełnić sekcję.</p><?php endif ?>
    <div class="kubus-notice-fields">
        <?php foreach ($notices as $notice):
            $id = (int) $notice['id'];
            $visible = (bool) $notice['is_visible'];
            $label = $notice['title'] ?: 'Komunikat ' . $id;
        ?>
        <article class="kubus-note" aria-labelledby="notice-heading-<?= $id ?>">
            <div class="kubus-notice-heading">
                <h3 id="notice-heading-<?= $id ?>"><?= $this->e($label) ?></h3>
                <span class="pt-badge <?= $visible ? 'pt-badge-live' : 'pt-badge-draft' ?>"><?= $visible ? 'Widoczna' : 'Ukryta' ?></span>
            </div>
            <form method="post">
                <?php $this->csrf() ?>
                <input type="hidden" name="action" value="notice_visibility">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="notice_visible" value="<?= $visible ? '0' : '1' ?>">
                <button class="pt-button pt-small"><?= $visible ? 'Ukryj kartę' : 'Pokaż kartę' ?></button>
            </form>
            <details<?= $failedId === $id ? ' open' : '' ?>>
                <summary>Edytuj kartę</summary>
                <form method="post" class="kubus-editor kubus-note-form">
                    <?php $this->csrf() ?>
                    <input type="hidden" name="action" value="notice_save">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div>
                        <label for="notice-title-<?= $id ?>">Tytuł</label>
                        <input id="notice-title-<?= $id ?>" name="notice_title" maxlength="160" value="<?= $this->e($failedId === $id ? ($_POST['notice_title'] ?? '') : $notice['title']) ?>">
                    </div>
                    <div>
                        <label for="notice-content-<?= $id ?>">Treść <small>(możesz użyć podstawowego HTML)</small></label>
                        <textarea id="notice-content-<?= $id ?>" name="notice_content" rows="6" maxlength="22000"><?= $this->e($failedId === $id ? ($_POST['notice_content'] ?? '') : $notice['content']) ?></textarea>
                    </div>
                    <div><button class="pt-button pt-primary">Zapisz kartę</button></div>
                </form>
                <details class="kubus-notice-delete">
                    <summary>Usuń kartę</summary>
                    <p>Karta i jej treść zostaną trwale usunięte.</p>
                    <form method="post">
                        <?php $this->csrf() ?>
                        <input type="hidden" name="action" value="notice_delete">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <button class="pt-button pt-danger">Potwierdź usunięcie</button>
                    </form>
                </details>
            </details>
        </article>
        <?php endforeach ?>
    </div>
</section>
