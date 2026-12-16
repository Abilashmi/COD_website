<?php
/**
 * Drawn cover for posts and stories without an image: a pixel character on a brick wall.
 * @var string $seed  the slug: picks black or white, and the character when it names one
 * @var string $label category or industry
 * @var string $slug  category slug: picks the character otherwise
 */
$v = abs(crc32((string) $seed)) % 4;
$has = static fn (string $word) => str_contains((string) $seed, $word);
$art = match (true) {
    $has('button') => 'press',
    $has('otp') => 'otp',
    $has('setup'), $has('set-up') => 'controls',
    default => null,
} ?? match ($slug ?? '') {
    'cod-basics' => 'coin',
    'fake-order-protection' => 'ghost',
    'fees-shipping-discounts' => 'courier',
    'tracking-analytics' => 'chart',
    default => ($icon ?? '') === 'store' ? 'shop' : 'parcel',
};
?>
<div class="brix-cover brix-cover--v<?= $v ?>" aria-hidden="true">
  <?= sprite($art, 'brix-cover__art') ?>
  <?php if (!empty($label)): ?><span class="brix-cover__label"><?= e($label) ?></span><?php endif; ?>
</div>
