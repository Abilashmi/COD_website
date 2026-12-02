<?php
/**
 * Designed cover for posts and stories without an image.
 * @var string $seed  stable seed (slug)
 * @var string $label category or industry
 * @var string $slug  category slug (picks the icon)
 */
$v = abs(crc32((string) $seed)) % 4;
$iconName = match ($slug ?? '') {
    'cod-basics' => 'cash',
    'fake-order-protection' => 'shield',
    'fees-shipping-discounts' => 'truck',
    'tracking-analytics' => 'chart',
    default => $icon ?? 'file',
};
?>
<div class="brix-cover brix-cover--v<?= $v ?>" aria-hidden="true">
  <span class="brix-cover__grid"></span>
  <span class="brix-cover__brick brix-cover__brick--a"></span>
  <span class="brix-cover__brick brix-cover__brick--b"></span>
  <span class="brix-cover__brick brix-cover__brick--c"></span>
  <span class="brix-cover__icon"><?= icon($iconName) ?></span>
  <?php if (!empty($label)): ?><span class="brix-cover__label"><?= e($label) ?></span><?php endif; ?>
</div>
