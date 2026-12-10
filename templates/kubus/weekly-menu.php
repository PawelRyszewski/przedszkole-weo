<?php if ($menu['mode'] === 'image'): ?>
    <?php if ($menuImage = CmsContent::image($menu['image'], '')): ?>
        <figure class="week-image">
            <img src="<?= e($menuImage) ?>" alt="<?= e($menu['image_alt'] ?: 'Jadłospis przedszkola') ?>" loading="lazy" decoding="async">
            <figcaption><a class="under-link" href="<?= e($menuImage) ?>">Otwórz grafikę w pełnym rozmiarze</a></figcaption>
        </figure>
    <?php else: ?>
        <p>Aktualny tygodniowy jadłospis nie został dostarczony.</p>
    <?php endif ?>
<?php else: ?>
    <?php
    $menuRows = [];
    foreach (array_keys(KubusHome::DAYS) as $day) {
        foreach ($menu['meals'] as $key => $meal) {
            if (isset(KubusHome::MEALS[$key]) && !empty($meal['enabled']) && ($meal['days'][$day] ?? '') !== '') {
                $menuRows[$day][$key] = $meal;
            }
        }
    }
    ?>
    <?php if ($menuRows): ?>
    <table class="week-table" aria-label="Posiłki według dni tygodnia">
        <thead><tr><th scope="col">Posiłek</th><th scope="col">Menu</th></tr></thead>
        <?php foreach ($menuRows as $day => $meals): ?>
        <tbody>
            <tr class="week-table-day"><th scope="rowgroup" colspan="2"><?= e(KubusHome::DAYS[$day]) ?></th></tr>
            <?php foreach ($meals as $key => $meal): ?>
                <tr>
                    <th scope="row">
                        <?= e(KubusHome::MEALS[$key]) ?>
                        <?php if (!empty($meal['show_time']) && !empty($meal['time'])): ?><time><?= e($meal['time']) ?></time><?php endif ?>
                    </th>
                    <td><?= nl2br(e($meal['days'][$day])) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
        <?php endforeach ?>
    </table>
    <?php else: ?>
    <p>Aktualny tygodniowy jadłospis nie został dostarczony.</p>
    <?php endif ?>
    <?php if ($menu['allergens'] !== ''): ?>
        <p class="week-allergens"><strong>Informacja o alergenach</strong><?= nl2br(e($menu['allergens'])) ?></p>
    <?php endif ?>
<?php endif ?>
