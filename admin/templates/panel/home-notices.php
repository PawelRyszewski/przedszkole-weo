<?php
$notices = KubusHome::notices();
$failedSave = $this->error && ($_POST['action'] ?? '') === 'notice_save';
$failedId = $failedSave ? filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT) : false;
?>
<section class="pt-panel kubus-notices" aria-labelledby="notices-heading">
    <h2 id="notices-heading">Ważne informacje</h2>
    <details class="kubus-note kubus-note-add"<?= $failedId === 0 ? ' open' : '' ?>>
        <summary class="pt-button pt-primary"><?= $this->icon('plus') ?> Dodaj kartę</summary>
        <form method="post" class="kubus-editor kubus-note-form">
            <?php $this->csrf() ?>
            <input type="hidden" name="action" value="notice_save">
            <?php $notice = []; $id = 0; $retry = $failedId === 0; require __DIR__ . '/notice-fields.php'; ?>
            <label class="kubus-check"><input type="checkbox" name="notice_visible" value="1" <?= !$retry || isset($_POST['notice_visible']) ? 'checked' : '' ?>> Pokaż kartę na stronie</label>
            <div><button class="pt-button pt-primary">Zapisz nową kartę</button></div>
        </form>
    </details>

    <?php if (!$notices): ?><p>Brak kart. Dodaj pierwszą, aby uzupełnić sekcję.</p><?php endif ?>
    <div class="kubus-notice-fields">
        <?php foreach ($notices as $notice):
            $id = (int) $notice['id'];
            $retry = $failedId === $id;
            $visible = (bool) $notice['is_visible'];
        ?>
        <article class="kubus-note" aria-labelledby="notice-heading-<?= $id ?>">
            <div class="kubus-notice-heading">
                <h3 id="notice-heading-<?= $id ?>"><?= $this->e($notice['title'] ?: 'Komunikat ' . $id) ?></h3>
                <span class="pt-badge <?= $visible ? 'pt-badge-live' : 'pt-badge-draft' ?>"><?= $visible ? 'Widoczna' : 'Ukryta' ?></span>
            </div>
            <details class="kubus-note-edit"<?= $retry ? ' open' : '' ?>>
                <summary class="pt-button pt-primary pt-small"><?= $this->icon('pencil') ?> Edytuj kartę</summary>
                <form method="post" class="kubus-editor kubus-note-form">
                    <?php $this->csrf() ?>
                    <input type="hidden" name="action" value="notice_save">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <?php require __DIR__ . '/notice-fields.php'; ?>
                    <div><button class="pt-button pt-primary">Zapisz kartę</button></div>
                </form>
            </details>
            <div class="kubus-notice-actions">
                <form method="post">
                    <?php $this->csrf() ?>
                    <input type="hidden" name="action" value="notice_visibility">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="hidden" name="notice_visible" value="<?= $visible ? '0' : '1' ?>">
                    <button class="pt-button pt-small"><?= $this->icon($visible ? 'eye-off' : 'eye') ?> <?= $visible ? 'Ukryj kartę' : 'Pokaż kartę' ?></button>
                </form>
                <details class="kubus-notice-delete">
                    <summary class="pt-button pt-small pt-danger"><?= $this->icon('trash-2') ?> Usuń kartę</summary>
                    <form method="post">
                        <?php $this->csrf() ?>
                        <input type="hidden" name="action" value="notice_delete">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <p>Karta i jej treść zostaną trwale usunięte.</p>
                        <button class="pt-button pt-danger">Potwierdź usunięcie</button>
                    </form>
                </details>
            </div>
        </article>
        <?php endforeach ?>
    </div>
</section>
