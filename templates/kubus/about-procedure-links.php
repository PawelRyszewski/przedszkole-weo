    <nav class="about-procedure-links" id="<?= e($section['id']) ?>" aria-label="<?= e($section['title']) ?>" tabindex="-1">
        <?php foreach ($procedureLinks as [$label, $url, $icon, $format]): ?>
            <a class="resource-link" href="<?= e($url) ?>"<?= $format === 'PDF' ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                <img src="/utils/vendor/lucide/<?= e($icon) ?>.svg" width="24" height="24" alt="">
                <span><?= e($label) ?><small><?= e($format) ?></small></span>
                <svg class="icon" aria-hidden="true"><use href="#i-arrow"></use></svg>
            </a>
        <?php endforeach ?>
    </nav>
