<?php
use App\Models\Plan;

$c = content('cta');
$hasFree = (bool) array_filter(Plan::all(), static fn ($p) => $p['is_free']);
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-cta" aria-labelledby="brix-cta-title">
  <div class="brix-container">
    <div class="brix-cta__copy" data-reveal>
      <?= sprite('brick', 'brix-cta__hero') ?>
      <h2 class="brix-h2 brix-cta__title" id="brix-cta-title"><?= e($c['title']) ?></h2>
      <p class="brix-cta__body"><?= e($c['body']) ?></p>
      <div class="brix-cta__actions">
        <a class="brix-btn brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span><?= e($c['button']) ?></span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--ghost brix-btn--lg" href="/pricing"><span>See plans</span></a>
      </div>
      <ul class="brix-cta__facts">
        <li><?= icon('check') ?> Every plan has every COD feature</li>
        <li><?= icon('check') ?> OTP for Indian numbers</li>
        <?php if ($hasFree): ?><li><?= icon('check') ?> Free plan available</li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="brix-road" aria-hidden="true"><span class="brix-road__rider"><?= sprite('courier') ?></span></div>
</section>
