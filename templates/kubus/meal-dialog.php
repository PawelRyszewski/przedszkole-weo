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
