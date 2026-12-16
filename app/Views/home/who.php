<?php
$who = content('who');
$setup = content('setup');
$on = $who[0]['kit'];
?>
<section class="brix-section brix-who" aria-labelledby="brix-who-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-who-title" data-reveal>Who Is BRIX COD For?</h2>
      <p class="brix-lead" data-reveal>Built for Shopify stores where Cash on Delivery matters, in India and beyond. Pick your kind of store to see what to switch on first.</p>
    </div>

    <div class="brix-setup" data-setup data-reveal>
      <div class="brix-setup__stores" role="radiogroup" aria-label="Your kind of store">
        <?php foreach ($who as $i => $w): ?>
        <button type="button" class="brix-setup__store" role="radio" aria-checked="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-kit="<?= e(json_encode($w['kit'])) ?>">
          <?= icon($w['icon']) ?>
          <span><b><?= e($w['title']) ?></b><span><?= e($w['body']) ?></span></span>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="brix-setup__sheet">
        <div class="brix-setup__head"><p class="brix-h3">Suggested first setup</p><p role="status"><span data-setup-count><?= count($on) ?></span> switched on</p></div>
        <div class="brix-setup__groups">
          <?php foreach ($setup as $group => $items): ?>
          <div>
            <p class="brix-setup__group"><?= e($group) ?></p>
            <ul>
              <?php foreach ($items as $item): $is = in_array($item, $on, true); ?>
              <li data-setup-item="<?= e($item) ?>"><span><?= e($item) ?><span class="brix-sr">: <span data-setup-state><?= $is ? 'on' : 'off' ?></span></span></span><i class="brix-switch<?= $is ? ' is-on' : '' ?>" aria-hidden="true"></i></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endforeach; ?>
        </div>
        <p class="brix-setup__fine">A starting point, not a limit. Every plan includes every feature, so you can switch on the rest whenever you like.</p>
      </div>
    </div>
  </div>
</section>
