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
                   <!-- <p class="meal-summary">
                        <svg class="icon" aria-hidden="true"><use href="#i-<?= $icons[$key] ?>"></use></svg>
                        <strong><?= e($label) ?></strong>
                        <?php if (!empty($meal['show_time']) && !empty($meal['time'])): ?><time><?= e($meal['time']) ?></time><?php endif ?>
                    </p>-->
                <?php endforeach ?>
            <?php endif ?>
            <a class="meal-link" href="/jadlospis" data-dialog="meal-dialog">Zobacz aktualny jadłospis <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
        </div>
    </details>
</aside>
