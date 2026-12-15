<?php $headingId = $headingId ?? 'schedule-heading'; ?>
<div class="schedule-scroll" tabindex="0" role="region" aria-labelledby="<?= $escape($headingId) ?>">
    <table class="schedule-table<?= count($type['columns']) > 2 ? ' schedule-table--week' : '' ?>" aria-labelledby="<?= $escape($headingId) ?>">
        <thead><tr><?php foreach ($type['columns'] as $label): ?><th scope="col"><?= $escape($label) ?></th><?php endforeach ?></tr></thead>
        <tbody>
            <?php foreach ($schedule['rows'] as $row): ?>
                <tr>
                    <th scope="row"><?= $escape($row[0]) ?></th>
                    <?php foreach (array_slice($row, 1) as $cell): ?><td><?= $escape($cell) ?></td><?php endforeach ?>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
