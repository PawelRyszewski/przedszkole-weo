<section class="pt-panel" aria-labelledby="routine-list-title">
    <div class="pt-panel-heading">
        <h2 id="routine-list-title">Rozkłady dnia</h2>
        <?php if (!$newRoutine): ?>
            <a class="pt-button pt-primary" href="<?= $this->e($this->routineAdminUrl('new')) ?>"><?= $this->icon('plus') ?> Dodaj rozkład</a>
        <?php endif ?>
    </div>
    <?php $keys = KubusResources::routineKeys($this->settings); ?>
    <form method="post" data-order-list="routine-order-list" data-order-action="reorder_routines" data-order-field="routine_order">
        <?php $this->csrf(); ?>
        <input type="hidden" name="action" value="move_routine">
        <input type="hidden" name="routine_order_version" data-order-version value="<?= KubusResources::routineOrderVersion($keys) ?>">
        <?php if (count($keys) > 1): ?>
            <p class="pt-help" data-order-hint="Przeciągnij za uchwyt lub użyj strzałek, aby zmienić kolejność przycisków na stronie głównej.">Strzałki zmieniają kolejność przycisków na stronie głównej.</p>
        <?php endif ?>
        <ol class="pt-routine-list" id="routine-order-list" aria-labelledby="routine-list-title">
            <?php foreach ($keys as $index => $itemKey):
                $item = KubusResources::schedule($this->settings, $itemKey);
                $title = $this->e(KubusResources::scheduleTitle($itemKey, $item));
            ?>
                <li class="pt-routine-item" data-order-key="<?= $this->e($itemKey) ?>">
                    <?php if (count($keys) > 1): ?>
                        <span class="pt-routine-grip pt-order-grip" data-order-grip aria-hidden="true" hidden><?= $this->icon('grip-vertical') ?></span>
                    <?php endif ?>
                    <a class="pt-routine-name" href="<?= $this->e($this->routineAdminUrl($itemKey)) ?>"<?= $itemKey === $key ? ' aria-current="page"' : '' ?>>
                        <span><?= $title ?></span>
                        <?php if (!KubusResources::scheduleVisible($itemKey, $item)): ?><small class="pt-count">Ukryty</small><?php endif ?>
                    </a>
                    <?php if (count($keys) > 1): ?>
                        <div class="pt-routine-actions pt-order-actions">
                            <button class="pt-button pt-ghost" name="routine_move" value="up:<?= $this->e($itemKey) ?>" data-direction="up" aria-label="Przesuń „<?= $title ?>” wyżej"<?= $index === 0 ? ' disabled' : '' ?>>↑</button>
                            <button class="pt-button pt-ghost" name="routine_move" value="down:<?= $this->e($itemKey) ?>" data-direction="down" aria-label="Przesuń „<?= $title ?>” niżej"<?= $index === count($keys) - 1 ? ' disabled' : '' ?>>↓</button>
                        </div>
                    <?php endif ?>
                </li>
            <?php endforeach ?>
        </ol>
        <p class="pt-help pt-order-status" role="status" data-order-status></p>
    </form>
</section>
