<?php
$labelId = 'label-' . $resourceKey;
$labelValue = $post ? ($_POST['button_label'] ?? '') : ($data['button_label'] ?? '');
?>
<div>
    <label for="<?= $this->e($labelId) ?>">Nazwa przycisku</label>
    <input id="<?= $this->e($labelId) ?>" name="button_label" type="text"
        value="<?= $this->e($labelValue) ?>" placeholder="<?= $this->e(KubusResources::defaultLabel($resourceKey, $data)) ?>"
        maxlength="<?= KubusResources::MAX_BUTTON_LABEL ?>" aria-describedby="<?= $this->e($labelId) ?>-help">
    <p class="pt-help" id="<?= $this->e($labelId) ?>-help">
        <?= match (true) {
            $resourceKey === 'activity-plan' => 'Zostaw puste, aby wyświetlać „Plan zajęć” z wybranym rokiem.',
            isset(KubusResources::PROCEDURES[$resourceKey]) => 'Zostaw puste, aby użyć domyślnej nazwy procedury.',
            default => 'Zostaw puste, aby przywrócić domyślną nazwę na stronie głównej.',
        } ?>
    </p>
</div>
