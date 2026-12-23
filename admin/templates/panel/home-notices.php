<?php
$notices = KubusHome::notices();
$canReorder = count($notices) > 1;
$canSchedule = KubusHome::noticeDatesAvailable();
$today = date('Y-m-d');
$statusLabels = ['hidden' => 'Ukryta', 'scheduled' => 'Zaplanowana', 'expired' => 'Po terminie', 'visible' => 'Widoczna'];
$failedSave = $this->error && ($_POST['action'] ?? '') === 'notice_save';
$failedId = $failedSave ? filter_var($_POST['id'] ?? '0', FILTER_VALIDATE_INT) : false;
?>
<section class="pt-panel kubus-notices" aria-labelledby="notices-heading">
    <h2 id="notices-heading">Ważne informacje</h2>
    <?php if (!$canSchedule): ?><p class="pt-help">Daty widoczności kart będą dostępne po aktualizacji bazy danych.</p><?php endif ?>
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
    <?php if ($canReorder): ?>
    <form method="post" id="move-notice" data-order-list="notice-order-list" data-order-action="reorder_notices" data-order-field="notice_order">
        <?php $this->csrf(); ?>
        <input type="hidden" name="action" value="move_notice">
        <input type="hidden" name="notice_order_version" data-order-version value="<?= $this->noticeOrderVersion(array_column($notices, 'id')) ?>">
        <p class="pt-help" data-order-hint="Przeciągnij kartę za uchwyt lub użyj strzałek. Kolejność na stronie głównej zapisuje się automatycznie.">Użyj strzałek, aby zmienić kolejność kart na stronie głównej.</p>
        <p class="pt-help pt-order-status" role="status" data-order-status></p>
    </form>
    <?php endif ?>
    <div class="kubus-notice-fields" id="notice-order-list">
        <?php foreach ($notices as $index => $notice):
            $id = (int) $notice['id'];
            $retry = $failedId === $id;
            $visible = (bool) $notice['is_visible'];
            $status = KubusHome::noticeStatus($notice, $today);
            $visibleFrom = $notice['visible_from'] ?? null;
            $visibleTo = $notice['visible_to'] ?? null;
            $title = $this->e($notice['title'] ?: 'Komunikat ' . $id);
        ?>
        <article class="kubus-note" data-order-key="<?= $id ?>" aria-labelledby="notice-heading-<?= $id ?>">
            <div class="kubus-notice-heading">
                <?php if ($canReorder): ?>
                    <span class="pt-order-grip" data-order-grip aria-hidden="true" hidden><?= $this->icon('grip-vertical') ?></span>
                <?php endif ?>
                <div class="kubus-notice-title">
                    <h3 id="notice-heading-<?= $id ?>"><?= $title ?></h3>
                    <span class="pt-badge <?= $status === 'visible' ? 'pt-badge-live' : 'pt-badge-draft' ?>"><?= $statusLabels[$status] ?></span>
                    <?php if ($visibleFrom || $visibleTo): ?>
                        <p class="pt-help kubus-notice-period">
                            <?php if ($visibleFrom): ?>od <time datetime="<?= $this->e($visibleFrom) ?>"><?= $this->e(KubusHome::dateLabel($visibleFrom)) ?></time><?php endif ?>
                            <?php if ($visibleTo): ?>do <time datetime="<?= $this->e($visibleTo) ?>"><?= $this->e(KubusHome::dateLabel($visibleTo)) ?></time><?php endif ?>
                        </p>
                    <?php endif ?>
                </div>
                <?php if ($canReorder): ?>
                    <div class="pt-order-actions">
                        <button class="pt-button pt-ghost" form="move-notice" name="notice_move" value="up:<?= $id ?>" data-direction="up" aria-label="Przesuń „<?= $title ?>” wyżej"<?= $index === 0 ? ' disabled' : '' ?>>↑</button>
                        <button class="pt-button pt-ghost" form="move-notice" name="notice_move" value="down:<?= $id ?>" data-direction="down" aria-label="Przesuń „<?= $title ?>” niżej"<?= $index === count($notices) - 1 ? ' disabled' : '' ?>>↓</button>
                    </div>
                <?php endif ?>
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

<dialog id="notice-date-dialog" class="pt-picker pt-notice-date" aria-labelledby="notice-date-title">
    <form method="dialog">
        <div class="pt-picker-head">
            <h2 id="notice-date-title">Data wydarzenia</h2>
            <button type="button" class="pt-picker-close" aria-label="Zamknij"><?= $this->icon('x') ?></button>
        </div>
        <div class="pt-notice-date-body">
            <div>
                <label for="notice-event-date">Wybierz datę</label>
                <input type="date" id="notice-event-date" required min="1000-01-01" max="9999-12-31" value="<?= $this->e($today) ?>" autofocus aria-describedby="notice-date-hint">
                <p id="notice-date-hint" class="pt-help">Dzień tygodnia uzupełni się automatycznie. Daty w opisie i okres widoczności karty edytujesz osobno.</p>
            </div>
            <div class="pt-notice-date-sample" aria-live="polite"></div>
        </div>
        <div class="pt-picker-foot">
            <button type="submit" class="pt-button pt-primary" value="save">Wstaw datę</button>
            <button type="submit" class="pt-button pt-ghost" value="cancel" formnovalidate>Anuluj</button>
            <button type="submit" class="pt-button pt-danger" value="remove" formnovalidate>Usuń datę</button>
        </div>
    </form>
</dialog>
