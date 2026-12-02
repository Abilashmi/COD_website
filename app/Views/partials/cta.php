<?php
use App\Models\Plan;

$c = content('cta');
$hasFree = (bool) array_filter(Plan::all(), static fn ($p) => $p['is_free']);
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-cta" aria-labelledby="brix-cta-title">
  <div class="brix-cta__bg" aria-hidden="true">
    <span class="brix-cta__blob brix-cta__blob--a"></span>
    <span class="brix-cta__blob brix-cta__blob--b"></span>
    <span class="brix-cta__blob brix-cta__blob--c"></span>
    <span class="brix-cta__grid"></span>
  </div>
  <div class="brix-container brix-cta__inner">
    <div class="brix-cta__copy" data-reveal>
      <p class="brix-eyebrow brix-eyebrow--light"><span>Get started</span></p>
      <h2 class="brix-h2 brix-cta__title" id="brix-cta-title"><?= e($c['title']) ?></h2>
      <p class="brix-cta__body"><?= e($c['body']) ?></p>
      <div class="brix-cta__actions">
        <a class="brix-btn brix-btn--light brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span><?= e($c['button']) ?></span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--outline-light brix-btn--lg" href="/pricing"><span>See plans</span></a>
      </div>
      <ul class="brix-cta__facts">
        <li><?= icon('check') ?> Every plan has every COD feature</li>
        <li><?= icon('check') ?> OTP for Indian numbers</li>
        <?php if ($hasFree): ?><li><?= icon('check') ?> Free plan available</li><?php endif; ?>
      </ul>
    </div>
    <div class="brix-cta__visual" aria-hidden="true" data-reveal>
      <div class="brix-cta__panel">
        <div class="brix-cta__panel-head"><span class="brix-dots"><i></i><i></i><i></i></span><span>COD orders · sample data</span></div>
        <div class="brix-cta__rows">
          <div class="brix-cta__row"><span class="brix-cta__ava">PS</span><span><b>#1042</b><small>OTP verified</small></span><span class="brix-pill brix-pill--green">Delivered</span></div>
          <div class="brix-cta__row"><span class="brix-cta__ava">AK</span><span><b>#1043</b><small>Pay Online · 5% off</small></span><span class="brix-pill brix-pill--violet">Prepaid</span></div>
          <div class="brix-cta__row"><span class="brix-cta__ava">RM</span><span><b>#1044</b><small>COD fee ₹49</small></span><span class="brix-pill brix-pill--blue">Shipped</span></div>
        </div>
        <div class="brix-cta__chart"><?php foreach ([38, 52, 46, 68, 60, 82, 74, 90] as $h): ?><i style="--h:<?= $h ?>%"></i><?php endforeach; ?></div>
      </div>
      <div class="brix-cta__chip brix-cta__chip--a"><?= icon('shield') ?> OTP verified</div>
      <div class="brix-cta__chip brix-cta__chip--b"><?= icon('lock') ?> Per-IP limit on</div>
    </div>
  </div>
</section>
