<?php
$weekEscape = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
[$columns, $rows] = KubusHome::menuTable($menu);
?>
<?php if ($columns): ?>
<div class="week-plan-container">
<table class="week-plan<?= isset($columns['fruit']) ? ' week-plan--fruit' : '' ?>" aria-label="Jadłospis według dni tygodnia" role="table">
    <thead role="rowgroup">
        <tr role="row">
            <th scope="col" role="columnheader" class="week-plan__day-heading">Dzień tygodnia</th>
            <?php foreach ($columns as $key => $column): ?>
            <th scope="col" role="columnheader" class="week-plan__col--<?= $key ?>">
                <?= $weekEscape($column['label']) ?>
                <?php if ($column['time'] !== ''): ?><time><?= $weekEscape($column['time']) ?></time><?php endif ?>
            </th>
            <?php endforeach ?>
        </tr>
    </thead>
    <tbody role="rowgroup">
        <?php foreach ($rows as $dayLabel => $row): ?>
        <tr role="row">
            <th scope="row" role="rowheader"><?= $dayLabel ?></th>
            <?php foreach ($row as $key => $text):
                $hasNumbers = preg_match('/\s*(\(\d+(?:,\s*\d+)*\))$/u', $text, $numbers, PREG_OFFSET_CAPTURE);
            ?>
            <td role="cell" class="week-plan__col--<?= $key ?><?= $text === '' ? ' week-plan__empty' : '' ?>">
                <?php if ($key !== 'fruit' || mb_strtolower($text) !== 'owoce'): ?>
                <span class="week-plan__mobile-label" aria-hidden="true"><?= $weekEscape($columns[$key]['label']) ?>
                <?php if ($columns[$key]['time'] !== ''): ?> <time><?= $weekEscape($columns[$key]['time']) ?></time><?php endif ?></span>
                <?php endif ?>
                <?php if ($text === ''): ?>
                    <span aria-label="Brak wpisu">-</span>
                <?php else: ?>
                    <?= nl2br($weekEscape($hasNumbers ? substr($text, 0, $numbers[0][1]) : $text)) ?>
                    <?php if ($hasNumbers): ?><span class="week-plan__allergen-numbers"><?= $weekEscape($numbers[1][0]) ?></span><?php endif ?>
                <?php endif ?>
            </td>
            <?php endforeach ?>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
</div>
<?php else: ?>
<p>Aktualny tygodniowy jadłospis nie został dostarczony.</p>
<?php endif ?>
<?php if ($menu['allergens'] !== ''): ?>
    <div class="week-plan__allergens">
        <strong>Informacja o alergenach</strong>
        <p><?= nl2br($weekEscape($menu['allergens'])) ?></p>
    </div>
<?php endif ?>
