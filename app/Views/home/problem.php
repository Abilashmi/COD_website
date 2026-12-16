<?php
$why = content('why');
$pr = content('problem');
?>
<section class="brix-section brix-problem" id="problem" aria-labelledby="brix-problem-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-problem-title" data-reveal><?= e($why['title']) ?></h2>
      <div class="brix-problem__why" data-reveal>
        <?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>

    <div class="brix-versus" data-versus>
      <div class="brix-versus__head">
        <div class="brix-versus__side">
          <h3 class="brix-h3">Traditional COD</h3>
          <div class="brix-versus__art" aria-hidden="true"><?= art('returned') ?><span class="brix-stamp">RETURNED</span></div>
        </div>
        <div class="brix-versus__side brix-on-black">
          <h3 class="brix-h3">COD with BRIX COD</h3>
          <div class="brix-versus__art" aria-hidden="true"><?= partial('parcel') ?><span class="brix-stamp">DELIVERED</span></div>
        </div>
      </div>
      <ul class="brix-versus__rows">
        <?php foreach ($pr['traditional'] as $i => $t): $a = $pr['answers'][$i]; ?>
        <li data-versus-row>
          <div class="brix-versus__was"><h4><span><?= e($t['title']) ?></span></h4><p><?= e($t['body']) ?></p></div>
          <div class="brix-versus__now brix-on-black"><div><h4><?= e($a['title']) ?></h4><p><?= e($a['body']) ?></p></div></div>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <p class="brix-problem__fine">OTP and prepaid discounts can help. Results depend on your products, prices and shoppers.</p>
  </div>
</section>
