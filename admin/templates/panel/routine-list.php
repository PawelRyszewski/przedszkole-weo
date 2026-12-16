<section class="pt-panel" aria-labelledby="routine-list-title">
    <div class="pt-panel-heading">
        <h2 id="routine-list-title">Rozkłady dnia</h2>
        <?php if (!$newRoutine): ?>
            <a class="pt-button pt-primary" href="<?= $this->e($this->routineAdminUrl('new')) ?>"><?= $this->icon('plus') ?> Dodaj rozkład</a>
        <?php endif ?>
    </div>
    <nav class="pt-segments pt-routine-list" aria-labelledby="routine-list-title">
        <?php foreach (KubusResources::routineKeys($this->settings) as $itemKey):
            $item = KubusResources::schedule($this->settings, $itemKey);
            $visible = KubusResources::scheduleVisible($itemKey, $item);
        ?>
            <a href="<?= $this->e($this->routineAdminUrl($itemKey)) ?>"<?= $itemKey === $key ? ' aria-current="page"' : '' ?>>
                <span><?= $this->e(KubusResources::scheduleTitle($itemKey, $item)) ?></span>
                <?php if (!$visible): ?><small class="pt-count">Ukryty</small><?php endif ?>
            </a>
        <?php endforeach ?>
    </nav>
</section>
