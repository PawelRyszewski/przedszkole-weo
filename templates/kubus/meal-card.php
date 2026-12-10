<aside aria-label="Jadłospis" class="meal-card" id="jadlospis">
    <details open>
        <summary class="meal-toggle">
            <svg class="icon" aria-hidden="true"><use href="#i-cutlery"></use></svg>
            <span>Jadłospis</span>
            <svg class="icon" aria-hidden="true"><use href="#i-chevron"></use></svg>
        </summary>
        <div class="meal-body">
            <?php if ($menu['mode'] === 'table'): ?>
                <?php
                $icons = ['breakfast' => 'bowl', 'lunch' => 'cutlery', 'snack' => 'apple', 'dinner' => 'cutlery'];
                foreach (KubusHome::MEALS as $key => $label):
                    $meal = $menu['meals'][$key] ?? [];
                    if (empty($meal['enabled'])) continue;
                ?>
                    <p class="meal-summary">
                        <svg class="icon" aria-hidden="true"><use href="#i-<?= $icons[$key] ?>"></use></svg>
                        <strong><?= e($label) ?></strong>
                        <?php if (!empty($meal['show_time']) && !empty($meal['time'])): ?><time><?= e($meal['time']) ?></time><?php endif ?>
                    </p>
                <?php endforeach ?>
            <?php endif ?>
            <a class="meal-link" href="/jadlospis" data-dialog="meal-dialog">Zobacz aktualny jadłospis <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
        </div>
    </details>
</aside>

<dialog class="site-dialog meal-dialog<?= $menu['mode'] === 'table' ? ' meal-dialog--weekly' : '' ?>" id="meal-dialog" aria-labelledby="meal-dialog-title">
    <div class="dialog-header">
        <div>
            <h2 id="meal-dialog-title">Jadłospis</h2>
            <?php require __DIR__ . '/meal-range.php' ?>
        </div>
        <form method="dialog">
            <button type="submit" class="dialog-close" aria-label="Zamknij jadłospis">
                <svg class="icon" aria-hidden="true"><use href="#i-close"></use></svg>
            </button>
        </form>
    </div>
    <div class="dialog-body" tabindex="0">
        <?php require __DIR__ . '/weekly-menu.php' ?>
    </div>
</dialog>
