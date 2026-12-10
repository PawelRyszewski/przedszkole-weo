<?php $hasMenu = false; ?>
<?php if (!empty($menu['week'])): $start = new DateTimeImmutable($menu['week']); ?>
<p class="week-range"><?= e($start->format('d.m.Y')) ?> – <?= e($start->modify('+4 days')->format('d.m.Y')) ?></p>
<?php endif ?>
<div class="week-grid">
    <?php foreach (KubusHome::DAYS as $day => $dayLabel): ?>
        <?php
        $meals = array_filter($menu['meals'] ?? [], fn($meal) => !empty($meal['enabled']) && ($meal['days'][$day] ?? '') !== '');
        if (!$meals) continue;
        $hasMenu = true;
        ?>
        <section class="week-day">
            <h2><?= e($dayLabel) ?></h2>
            <dl>
                <?php foreach ($meals as $key => $meal): ?>
                    <dt><?= e(KubusHome::MEALS[$key]) ?>
                        <?php if (!empty($meal['show_time']) && !empty($meal['time'])): ?><time><?= e($meal['time']) ?></time><?php endif ?>
                    </dt>
                    <dd><?= nl2br(e($meal['days'][$day])) ?></dd>
                <?php endforeach ?>
            </dl>
        </section>
    <?php endforeach ?>
</div>
<?php if (!$hasMenu): ?><p>Aktualny tygodniowy jadłospis nie został dostarczony.</p><?php endif ?>
