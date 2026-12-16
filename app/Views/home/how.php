<?php $steps = content('steps'); ?>
<section class="brix-section brix-how" id="how" aria-labelledby="brix-how-title">
  <div class="brix-container">
    <div class="brix-section-head">
      <h2 class="brix-h2" id="brix-how-title" data-reveal>How Does BRIX COD Work?</h2>
    </div>

    <div class="brix-steps" data-steps>
      <div class="brix-steps__line" aria-hidden="true"><i></i><span><?= icon('package') ?></span></div>
      <ol>
        <?php foreach ($steps as $i => $s): ?>
        <li class="brix-step" data-step>
          <span class="brix-step__num" aria-hidden="true"><?= $i + 1 ?></span>
          <div class="brix-step__copy">
            <h3 class="brix-h3"><?= e($s['title']) ?></h3>
            <p><?= e($s['body']) ?></p>
          </div>
          <div class="brix-step__ui" aria-hidden="true">
            <?php if ($i === 0): ?>
            <div class="brix-appcard"><?= brand_mark() ?><span><b>BRIX COD</b>Smart COD checkout for Shopify</span></div>
            <span class="brix-appcard__btn"><span>Install</span><span><?= icon('check') ?> Installed</span></span>
            <?php elseif ($i === 1): ?>
            <ul class="brix-togs">
              <?php foreach (['COD button on product pages', 'OTP for +91 numbers', 'COD fee: ₹49', 'Shipping by PIN code'] as $k => $t): ?><li style="--i:<?= $k ?>"><?= e($t) ?><i class="brix-switch"></i></li><?php endforeach; ?>
            </ul>
            <?php else: ?>
            <ul class="brix-orders">
              <?php foreach ([['#1042', '₹1,348', 'Delivered', true], ['#1043', '₹899', 'Shipped', false], ['#1044', '₹2,150', 'Placed', false]] as $k => [$no, $amt, $st, $solid]): ?><li style="--i:<?= $k ?>"><b><?= $no ?></b><span><?= $amt ?></span><span class="brix-pill<?= $solid ? ' brix-pill--solid' : '' ?>"><?= $st ?></span></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
