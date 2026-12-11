<?php
/**
 * Media picker field.
 *
 * @var string $name hidden input name (holds the media id)
 * @var string $label
 * @var array|null $media media_library row
 * @var string $folder default upload folder for the picker
 * @var string $help
 * @var bool $withAlt show the alt text input
 * @var string $alt alt text to show in it
 */
use App\Controllers\Admin\Ui;

$fid = 'mf-' . Ui::id($name);
$altId = $fid . '-alt';
?>
<div class="brix-a-media-field<?= $media ? ' has-image' : '' ?>" data-media-field data-folder="<?= e($folder) ?>" role="group" aria-labelledby="<?= e($fid) ?>">
    <p class="brix-a-label" id="<?= e($fid) ?>"><?= e($label) ?></p>
    <input type="hidden" name="<?= e($name) ?>" value="<?= $media ? (int) $media['id'] : '' ?>" data-media-input>
    <button type="button" class="brix-a-media-field__preview" data-media-choose aria-label="Choose <?= e(strtolower($label)) ?>">
        <img<?= $media ? ' src="' . e($media['path']) . '"' : ' hidden' ?> alt="" data-media-img>
        <span class="brix-a-media-field__empty" data-media-empty<?= $media ? ' hidden' : '' ?>><?= icon('image') ?><span>Choose image</span></span>
    </button>
    <p class="brix-a-media-field__name" data-media-name><?= $media ? e($media['original_name']) . ($media['width'] ? ' · ' . (int) $media['width'] . '×' . (int) $media['height'] : '') : '' ?></p>
    <div class="brix-a-media-field__actions">
        <button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-media-choose><?= icon('image') ?> <span data-media-choose-label><?= $media ? 'Replace' : 'Choose image' ?></span></button>
        <button type="button" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-media-remove<?= $media ? '' : ' hidden' ?>><?= icon('x') ?> Remove</button>
    </div>
    <?php if ($withAlt): ?>
        <div class="brix-a-media-field__alt" data-media-alt-wrap<?= $media ? '' : ' hidden' ?>>
            <div class="brix-a-label-row">
                <label class="brix-a-label" for="<?= e($altId) ?>">Alt text</label>
                <span class="brix-a-counter" data-counter-for="<?= e($altId) ?>"></span>
            </div>
            <input class="brix-a-input brix-a-input--sm" type="text" id="<?= e($altId) ?>" name="<?= e($name) ?>_alt" value="<?= e($alt) ?>"
                   maxlength="255" placeholder="Describe the image for screen readers and search" data-media-alt<?= Ui::counter(125) ?><?= $media ? '' : ' disabled' ?>>
            <p class="brix-a-help">Saved to the image in the media library, so it applies wherever the image is used.</p>
        </div>
    <?php endif; ?>
    <?php if ($help !== ''): ?><p class="brix-a-help"><?= e($help) ?></p><?php endif; ?>
</div>
