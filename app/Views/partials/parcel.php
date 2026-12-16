<?php
/**
 * A parcel with a Cash on Delivery label on it. Sample details only.
 * @var ?string $amount   what the courier collects
 * @var ?string $caption  line above the amount
 * @var ?string $code     line under the barcode, also the barcode's seed
 * @var ?string $attr     extra attributes for the label (hooks for scripts)
 */
$amount = $amount ?? '₹1,348';
$code = $code ?? 'Order #1042 · PIN 411001';
?>
<div class="brix-parcel" aria-hidden="true">
  <?= art('parcel') ?>
  <div class="brix-label"<?= isset($attr) ? ' ' . $attr : '' ?>>
    <p class="brix-label__top"><b>COD</b><span>Cash on Delivery</span></p>
    <p class="brix-label__amt"><small><?= e($caption ?? 'Collect') ?></small><?= e($amount) ?></p>
    <?= barcode($code, '', 30) ?>
    <p class="brix-label__id"><?= e($code) ?></p>
  </div>
</div>
