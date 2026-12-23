<?php
$root = $this->staffPage;
if (!$root || !$this->editorAvailable) { return; }
$url = '/admin/cms?section=staff';
$defaultCover = '/utils/images/sekcje/kadra-640.webp';
$nameOf = fn($member) => CmsSite::cardTitle($root['title'], $member['title']);
?>
<?php if (!$this->editing): ?>
    <section class="pt-panel pt-staff-cover" aria-labelledby="staff-page-title">
        <img src="<?= $this->e(CmsContent::image($root['img'], $defaultCover)) ?>" width="160" height="100" alt="">
        <div>
            <h2 id="staff-page-title"><?= $this->e($root['title']) ?></h2>
            <?php if ($root['is_published']): ?>
                <a href="<?= $this->e($this->pageLink($root)) ?>" target="_blank" rel="noopener">Zobacz stronę kadry <?= $this->icon('external-link') ?></a>
            <?php else: ?>
                Strona kadry jest ukryta. <a href="/admin/cms?section=pages&amp;id=<?= (int) $root['id'] ?>">Zmień publikację</a>
            <?php endif ?>
        </div>
        <a class="pt-button" href="<?= $url ?>&amp;id=<?= (int) $root['id'] ?>"><?= $this->icon('pencil') ?> Edytuj zdjęcie i opis</a>
    </section>
    <section class="pt-panel" aria-labelledby="staff-title">
        <?php $total = count($this->records); ?>
        <h2 id="staff-title">Pracownicy <span class="pt-count"><?= $total ?></span></h2>
        <?php if (!$this->records): ?>
            <p class="pt-empty">Lista jest pusta. Wybierz „Dodaj pracownika”, aby utworzyć pierwszy profil.</p>
        <?php elseif ($total > 1): ?>
            <form method="post" id="move-staff" data-order-list="staff-order-list" data-order-action="reorder_staff" data-order-field="staff_order">
                <?php $this->csrf() ?>
                <input type="hidden" name="action" value="move_staff">
                <input type="hidden" name="staff_order_version" data-order-version value="<?= $this->e(implode(',', array_column($this->records, 'id'))) ?>">
                <p class="pt-help" data-order-hint="Przeciągnij pracownika za uchwyt lub użyj strzałek. Kolejność na stronie zapisuje się automatycznie.">Użyj strzałek, aby zmienić kolejność pracowników na stronie.</p>
            </form>
        <?php endif ?>
        <div id="staff-order-list">
        <?php foreach ($this->records as $index => $member):
            $id = (int) $member['id'];
            $name = $nameOf($member);
            $edit = $url . '&amp;id=' . $id;
            $photo = CmsContent::image($member['img']);
        ?>
            <article id="staff-<?= $id ?>" data-order-key="<?= $id ?>" class="pt-row pt-staff-member<?= $member['is_published'] ? '' : ' is-hidden' ?>">
                <div class="pt-row-main">
                    <?php if ($total > 1): ?>
                        <span class="pt-order-grip" data-order-grip aria-hidden="true" hidden><?= $this->icon('grip-vertical') ?></span>
                    <?php endif ?>
                    <?php if ($photo): ?>
                        <img class="pt-thumb" loading="lazy" src="<?= $this->e($this->mediaThumb($photo, CmsMedia::nameFromUrl($photo))) ?>" alt="" width="64" height="64">
                    <?php endif ?>
                    <div>
                        <h3><a href="<?= $edit ?>"><?= $this->e($name) ?></a></h3>
                        <?php if ($member['content_short']): ?><p class="pt-muted"><?= $this->e($member['content_short']) ?></p><?php endif ?>
                    </div>
                </div>
                <?php if ($total > 1): ?>
                    <div class="pt-order-actions">
                        <button class="pt-button pt-ghost" form="move-staff" name="staff_move" value="up:<?= $id ?>" data-direction="up" aria-label="Przesuń „<?= $this->e($name) ?>” wyżej"<?= $index === 0 ? ' disabled' : '' ?>>↑</button>
                        <button class="pt-button pt-ghost" form="move-staff" name="staff_move" value="down:<?= $id ?>" data-direction="down" aria-label="Przesuń „<?= $this->e($name) ?>” niżej"<?= $index === $total - 1 ? ' disabled' : '' ?>>↓</button>
                    </div>
                <?php endif ?>
                <div class="pt-staff-tools">
                    <?php $this->visibilityToggle($id, $member['is_published'], $name); ?>
                    <a class="pt-button pt-small" href="<?= $edit ?>" aria-label="Edytuj profil <?= $this->e($name) ?>"><?= $this->icon('pencil') ?> Edytuj</a>
                    <a class="pt-button pt-small pt-danger" href="<?= $edit ?>&amp;remove=1" aria-label="Usuń profil <?= $this->e($name) ?>"><?= $this->icon('trash-2') ?> Usuń</a>
                </div>
            </article>
        <?php endforeach ?>
        </div>
    </section>
<?php else:
    $row = $this->record;
    $id = (int) ($row['id'] ?? 0);
    $intro = $id === (int) $root['id'];
    $version = $this->staffVersion($row);
    if (isset($_GET['remove'])): ?>
        <form method="post" class="pt-panel pt-staff-delete">
            <?php $this->csrf() ?>
            <input type="hidden" name="action" value="staff_delete">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="version" value="<?= $version ?>">
            <h2>Usunąć profil pracownika?</h2>
            <p><strong><?= $this->e($nameOf($row)) ?></strong></p>
            <p>Profil, powiązane pozycje menu i przekierowania zostaną trwale usunięte. Zdjęcia pozostaną w Mediach.</p>
            <div class="pt-actions">
                <a class="pt-button" href="<?= $url ?>#staff-<?= $id ?>">Anuluj</a>
                <button class="pt-button pt-danger"><?= $this->icon('trash-2') ?> Usuń na stałe</button>
            </div>
        </form>
    <?php else:
        $action = $intro ? 'staff_intro' : 'staff_save';
        $retry = $this->error && ($_POST['action'] ?? '') === $action;
        $value = fn($key, $default) => $retry && is_string($_POST[$key] ?? null) ? $_POST[$key] : $default;
        $summary = $row['content_short'] ?? '';
        if ($summary === $this->staffSummary($row['content'] ?? '')) { $summary = ''; }
        $published = $retry ? isset($_POST['is_published']) : ($row['is_published'] ?? true);
    ?>
        <form method="post" enctype="multipart/form-data" class="kubus-editor pt-staff-editor">
            <?php $this->csrf() ?>
            <input type="hidden" name="action" value="<?= $action ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="version" value="<?= $this->e($value('version', $version)) ?>">
            <section class="pt-panel">
                <h2><?= $intro ? 'Strona kadry' : ($id ? 'Edycja profilu' : 'Nowy pracownik') ?></h2>
                <div class="pt-staff-fields">
                    <div>
                        <?php if (!$intro): ?>
                            <label for="staff-name">Imię i nazwisko</label>
                            <input id="staff-name" name="staff_name" required maxlength="255" value="<?= $this->e($value('staff_name', $id ? $nameOf($row) : '')) ?>">
                        <?php endif ?>
                        <label for="staff-description"><?= $intro ? 'Wprowadzenie nad listą pracowników' : 'Opis pracownika' ?></label>
                        <textarea id="staff-description" name="content" rows="8"<?= $retry && isset($_POST['content']) ? ' data-retry' : '' ?>><?= $this->e($value('content', $row['content'] ?? '')) ?></textarea>
                        <?php if (!$intro): ?>
                            <label for="staff-short">Krótki opis na liście (opcjonalnie)</label>
                            <p id="staff-short-help" class="pt-help">Możesz wpisać samo stanowisko. Jeśli pole pozostanie puste, na liście pojawi się początek opisu pracownika.</p>
                            <textarea id="staff-short" name="content_short" rows="2" maxlength="400" aria-describedby="staff-short-help"><?= $this->e($value('content_short', $summary)) ?></textarea>
                            <label class="kubus-check"><input type="checkbox" name="is_published" value="1"<?= $published ? ' checked' : '' ?>> Pokaż pracownika na stronie</label>
                        <?php endif ?>
                    </div>
                    <div>
                        <?php $this->mediaField('page_image', $value('page_image', $row['img'] ?? ''),
                            $intro ? 'Zdjęcie główne strony kadry' : 'Zdjęcie pracownika', 'image',
                            $intro ? 'Usuń wybór i zapisz, aby przywrócić domyślną ilustrację.' : 'Zdjęcie pojawi się na liście i w nagłówku profilu.',
                            ['allowEmpty' => true] + ($intro ? ['fallback' => $defaultCover, 'fallbackLabel' => 'Domyślna ilustracja kadry'] : ['fallback' => ''])); ?>
                        <label for="staff-alt">Tekst alternatywny zdjęcia</label>
                        <input id="staff-alt" name="page_image_alt" maxlength="255" value="<?= $this->e($value('page_image_alt', $row['img_title'] ?? '')) ?>">
                    </div>
                </div>
            </section>
            <div class="pt-form-actions">
                <button class="pt-button pt-primary"><?= $intro ? 'Zapisz stronę kadry' : 'Zapisz profil' ?></button>
                <a class="pt-button pt-ghost" href="<?= $url ?>">Anuluj</a>
            </div>
        </form>
    <?php endif ?>
<?php endif ?>
