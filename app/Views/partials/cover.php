<?php
/**
 * Drawn cover for posts and stories without an image: one illustration for the
 * topic, black or white, with a barcode made from the slug so no two match.
 * @var string $seed  the slug
 * @var string $slug  category slug, when there is one
 */
$has = static fn (string $word) => str_contains((string) $seed, $word);
$art = match (true) {
    $has('button') => 'button',
    $has('otp') => 'otp',
    $has('setup'), $has('set-up') => 'store',
    default => null,
} ?? match ($slug ?? '') {
    'cod-basics' => 'cash',
    'fake-order-protection' => 'otp',
    'fees-shipping-discounts' => 'tag',
    'tracking-analytics' => 'route',
    default => ($icon ?? '') === 'store' ? 'store' : 'parcel',
};
?>
<div class="brix-cover brix-cover--<?= abs(crc32((string) $seed)) % 2 ? 'dark' : 'light' ?>" aria-hidden="true">
  <?= art($art) ?>
  <?= barcode((string) $seed, '', 60) ?>
</div>
