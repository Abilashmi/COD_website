<?php
/**
 * Rich-text field. Without JavaScript it is a plain HTML textarea; admin.js
 * turns it into a toolbar + contenteditable editor bound to the textarea.
 *
 * @var string $name
 * @var string $label
 * @var string $value stored (already sanitised) HTML
 * @var array $errors
 * @var string $help
 * @var int $rows
 */
use App\Controllers\Admin\Ui;

$id = 'rte-' . Ui::id($name);
?>
<div class="<?= Ui::fieldClass($errors, $name) ?>">
    <label class="brix-a-label" id="<?= e($id) ?>-label" for="<?= e($id) ?>"><?= e($label) ?></label>
    <?php if ($help !== ''): ?><p class="brix-a-help" id="<?= e($id) ?>-help"><?= e($help) ?></p><?php endif; ?>
    <div class="brix-a-rte" data-rte data-rte-label="<?= e($id) ?>-label">
        <textarea class="brix-a-input brix-a-rte__source" id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) $rows ?>" spellcheck="false"<?= Ui::invalid($errors, $name) ?>><?= e($value) ?></textarea>
    </div>
    <?= Ui::error($errors, $name) ?>
</div>
