<?php $steps = content('steps'); ?>
<section class="brix-section brix-section--wash brix-how" id="how" aria-labelledby="brix-how-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--center" data-reveal>
      <p class="brix-eyebrow"><b>05</b> How it works</p>
      <h2 class="brix-h2" id="brix-how-title">How Does BRIX COD Work?</h2>
      <p class="brix-lead">Three steps from install to your first tracked COD order.</p>
    </div>

    <div class="brix-how__track" data-how>
      <svg class="brix-how__line" viewBox="0 0 1200 140" preserveAspectRatio="none" aria-hidden="true">
        <path class="brix-how__path-bg" d="M40 70 C 260 -10, 380 150, 600 70 S 940 -10, 1160 70"/>
        <path class="brix-how__path" d="M40 70 C 260 -10, 380 150, 600 70 S 940 -10, 1160 70" pathLength="1"/>
      </svg>
      <ol class="brix-how__steps">
        <?php foreach ($steps as $i => $s): ?>
        <li class="brix-how__step" data-how-step="<?= $i ?>">
          <span class="brix-how__node"><?= icon($s['icon']) ?><b><?= $i + 1 ?></b></span>
          <div class="brix-how__card">
            <div class="brix-how__ui" aria-hidden="true">
              <?php if ($i === 0): ?>
                <div class="brix-how__app"><?= brand_mark('brix-how__appmark') ?><span><b>BRIX COD</b><small>Shopify app</small></span><span class="brix-how__install"><span class="brix-how__install-a">Install</span><span class="brix-how__install-b"><?= icon('check') ?> Installed</span></span></div>
              <?php elseif ($i === 1): ?>
                <ul class="brix-how__checks">
                  <?php foreach (['COD popup form', 'OTP for Indian orders', 'COD fee & discounts', 'Shipping rules'] as $j => $c): ?>
                  <li style="--j:<?= $j ?>"><span><?= e($c) ?></span><i class="brix-how__toggle"></i></li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <ul class="brix-how__orders">
                  <li style="--j:0"><b>#1042</b><span>COD · OTP verified</span><em class="brix-pill brix-pill--blue">Shipped</em></li>
                  <li style="--j:1"><b>#1043</b><span>Pay Online · 5% off</span><em class="brix-pill brix-pill--violet">Prepaid</em></li>
                  <li style="--j:2"><b>#1041</b><span>COD · ₹1,348</span><em class="brix-pill brix-pill--green">Delivered</em></li>
                </ul>
              <?php endif; ?>
            </div>
            <p class="brix-how__kicker">Step <?= $i + 1 ?></p>
            <h3 class="brix-h3"><?= e($s['title']) ?></h3>
            <p class="brix-how__body"><?= e($s['body']) ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
