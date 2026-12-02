<?php
$why = content('why');
$pr = content('problem');
$what = content('what');
$inbox = [
    // [old text, old sub, old pill, old tone] , [new text, new sub, new pill, new tone]
    [['+91 00000 00000', 'Number never checked', 'Fake?', 'red'], ['+91 98XXX XXX10', 'OTP verified before the order', 'Verified', 'green']],
    [['“Near the temple”', 'Address the courier cannot find', 'Incomplete', 'amber'], ['12, MG Road, Pune 411001', 'Confirmed in the order review', 'Confirmed', 'green']],
    [['6 orders · 1 IP · 10 min', 'Nobody stops repeat orders', 'Suspicious', 'red'], ['5 repeat orders stopped', 'Per-IP limit', 'Blocked', 'gray']],
    [['#1043 · parcel refused', 'Shipping paid both ways', 'RTO', 'red'], ['#1043 · paid before dispatch', 'Prepaid discount on Pay Online', 'Prepaid', 'violet']],
    [['Left at checkout step 4 of 6', 'Wanted COD, got the full checkout', 'Abandoned', 'amber'], ['Placed in one popup', 'Phone, address, review, done', 'Placed', 'blue']],
];
?>
<section class="brix-section brix-problem" id="problem" aria-labelledby="brix-problem-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>01</b> The COD problem</p>
        <h2 class="brix-h2" id="brix-problem-title">COD brings orders. But does it bring <span class="brix-grad">profitable</span> orders?</h2>
      </div>
      <div class="brix-problem__why" data-reveal>
        <?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>

    <div class="brix-compare" data-compare data-mode="old" data-reveal>
      <div class="brix-compare__switch" role="tablist" aria-label="Compare COD setups">
        <button type="button" role="tab" id="brix-tab-old" aria-selected="true" aria-controls="brix-compare-stage" data-mode-set="old"><?= icon('x') ?> Traditional COD</button>
        <button type="button" role="tab" id="brix-tab-new" aria-selected="false" aria-controls="brix-compare-stage" data-mode-set="new"><?= icon('check') ?> With BRIX COD</button>
        <span class="brix-compare__thumb" aria-hidden="true"></span>
      </div>

      <div class="brix-compare__stage" id="brix-compare-stage" role="tabpanel" aria-live="polite">
        <div class="brix-compare__lists">
          <ul class="brix-compare__list brix-compare__list--old">
            <?php foreach ($pr['traditional'] as $i => $item): ?>
            <li style="--i:<?= $i ?>"><span class="brix-compare__ico"><?= icon('x') ?></span><span><b><?= e($item['title']) ?></b><small><?= e($item['body']) ?></small></span></li>
            <?php endforeach; ?>
          </ul>
          <ul class="brix-compare__list brix-compare__list--new">
            <?php foreach ($pr['brix'] as $i => $item): ?>
            <li style="--i:<?= $i ?>"><span class="brix-compare__ico"><?= icon($item['icon']) ?></span><span><b><?= e($item['title']) ?></b><small><?= e($item['body']) ?></small></span></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="brix-compare__visual" aria-hidden="true">
          <div class="brix-inbox">
            <div class="brix-inbox__head">
              <span><b>Today's COD orders</b><small>Sample store</small></span>
              <span class="brix-inbox__state brix-inbox__state--old"><?= icon('shield-alert') ?> 5 need attention</span>
              <span class="brix-inbox__state brix-inbox__state--new"><?= icon('shield') ?> Under control</span>
            </div>
            <ul class="brix-inbox__rows">
              <?php foreach ($inbox as $i => [$o, $n]): ?>
              <li class="brix-inbox__row" style="--i:<?= $i ?>">
                <span class="brix-inbox__face brix-inbox__face--old"><span><b><?= e($o[0]) ?></b><small><?= e($o[1]) ?></small></span><span class="brix-pill brix-pill--<?= $o[3] ?>"><?= e($o[2]) ?></span></span>
                <span class="brix-inbox__face brix-inbox__face--new"><span><b><?= e($n[0]) ?></b><small><?= e($n[1]) ?></small></span><span class="brix-pill brix-pill--<?= $n[3] ?>"><?= e($n[2]) ?></span></span>
              </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="brix-what" data-reveal>
      <div class="brix-what__intro">
        <?= brand_mark('brix-what__mark') ?>
        <h3 class="brix-h3"><?= e($what['title']) ?></h3>
        <p><?= e($what['body']) ?></p>
        <a class="brix-link" href="/features">See every feature in detail <?= icon('arrow-right') ?></a>
      </div>
      <div>
        <p class="brix-what__caption">You can use it to:</p>
        <ul class="brix-what__list">
          <?php foreach ($what['list'] as $i => $li): ?>
          <li><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><?= e($li) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
