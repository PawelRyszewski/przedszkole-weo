<aside aria-label="Jadłospis" class="meal-card" id="jadlospis">
    <details open>
        <summary class="meal-toggle">
            <svg class="icon" aria-hidden="true"><use href="#i-cutlery"></use></svg>
            <span>Jadłospis</span>
            <svg class="icon" aria-hidden="true"><use href="#i-chevron"></use></svg>
        </summary>
        <div class="meal-body">
            <?php
            $icons = ['breakfast' => 'bowl', 'lunch' => 'cutlery', 'snack' => 'apple', 'dinner' => 'cutlery'];
            foreach (KubusHome::MEALS as $key => $label): $meal = $menu['meals'][$key] ?? [];
            ?>
                <?php if (!empty($meal['enabled'])): ?>
                    <p class="meal-summary">
                        <svg class="icon" aria-hidden="true"><use href="#i-<?= $icons[$key] ?>"></use></svg>
                        <strong><?= e($label) ?></strong>
                        <?php if (!empty($meal['show_time']) && !empty($meal['time'])): ?><time><?= e($meal['time']) ?></time><?php endif ?>
                    </p>
                <?php endif ?>
            <?php endforeach ?>
            <a class="meal-link" href="/jadlospis">Zobacz jadłospis tygodnia <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg></a>
        </div>
    </details>
</aside>
