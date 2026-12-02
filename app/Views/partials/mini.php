<?php
/**
 * Interactive mini product UIs, one per feature. Behaviour lives in
 * assets/js/minis.js (keyed by data-mini). All values are sample data.
 * @var string $key
 */
$uid = 'm' . substr(md5($key . random_bytes(4)), 0, 6);
?>
<?php if ($key === 'popup'): ?>
<div class="brix-mini brix-mini-popup" data-mini="popup">
  <div class="brix-mini-popup__bar">
    <span>Cash on Delivery</span>
    <span class="brix-mini-popup__dots" aria-hidden="true"><i class="is-on"></i><i></i><i></i><i></i></span>
  </div>
  <div class="brix-mini-popup__views" aria-live="polite">
    <div class="brix-mini-popup__view is-active">
      <div class="brix-ui-field"><span>Phone</span><b>+91 98XXX XXX10</b></div>
      <div class="brix-ui-field"><span>Full name</span><b>Priya S.</b></div>
    </div>
    <div class="brix-mini-popup__view">
      <div class="brix-ui-field"><span>Address</span><b>12, MG Road, Pune</b></div>
      <div class="brix-ui-field brix-ui-field--ok"><span>PIN code</span><b>411001 <?= icon('check') ?></b></div>
    </div>
    <div class="brix-mini-popup__view">
      <div class="brix-ui-sum"><span>Handloom kurta</span><span>₹1,299</span></div>
      <div class="brix-ui-sum"><span>COD fee</span><span>₹49</span></div>
      <div class="brix-ui-sum brix-ui-sum--total"><span>Total</span><span>₹1,348</span></div>
    </div>
    <div class="brix-mini-popup__view brix-mini-popup__done">
      <span class="brix-tick"><?= icon('check') ?></span>
      <b>Order placed</b><small>Created in Shopify as Cash on Delivery</small>
    </div>
  </div>
  <button type="button" class="brix-mini__btn" data-mini-next>Continue <?= icon('arrow-right') ?></button>
</div>

<?php elseif ($key === 'otp'): ?>
<div class="brix-mini brix-mini-otp" data-mini="otp">
  <label class="brix-mini-otp__label" for="<?= $uid ?>-0">Type any 6 digits</label>
  <div class="brix-mini-otp__boxes" role="group" aria-label="One-time code">
    <?php for ($i = 0; $i < 6; $i++): ?>
    <input id="<?= $uid ?>-<?= $i ?>" class="brix-mini-otp__box" inputmode="numeric" pattern="[0-9]" maxlength="1" autocomplete="one-time-code" aria-label="Digit <?= $i + 1 ?>">
    <?php endfor; ?>
  </div>
  <p class="brix-mini-otp__status" aria-live="polite"><span class="brix-mini-otp__wait"><?= icon('message') ?> OTP sent by SMS to +91 98XXX XXX10</span><span class="brix-mini-otp__ok"><?= icon('check') ?> Number verified. Order can be placed.</span></p>
</div>

<?php elseif ($key === 'buttons'): ?>
<div class="brix-mini brix-mini-place" data-mini="buttons" data-at="product">
  <div class="brix-mini-place__chips" role="radiogroup" aria-label="Button placement">
    <button type="button" role="radio" aria-checked="true" data-place="product">Product page</button>
    <button type="button" role="radio" aria-checked="false" data-place="combo">Combo page</button>
    <button type="button" role="radio" aria-checked="false" data-place="cart">Cart drawer</button>
    <button type="button" role="radio" aria-checked="false" data-place="theme">Theme drawer</button>
  </div>
  <div class="brix-mini-place__frame" aria-hidden="true">
    <div class="brix-mini-place__page">
      <i class="brix-sk brix-sk--img"></i>
      <div class="brix-mini-place__copy"><i class="brix-sk"></i><i class="brix-sk brix-sk--s"></i>
        <span class="brix-mini-place__btn brix-mini-place__btn--product">Buy with COD</span>
        <span class="brix-mini-place__btn brix-mini-place__btn--combo">COD on this combo</span>
      </div>
    </div>
    <div class="brix-mini-place__drawer"><i class="brix-sk"></i><i class="brix-sk brix-sk--s"></i><span class="brix-mini-place__btn brix-mini-place__btn--drawer">Order with COD</span></div>
  </div>
  <label class="brix-switch-row"><input type="checkbox" class="brix-switch" data-replace> <span>Replace “Buy it now”</span></label>
</div>

<?php elseif ($key === 'fees'): ?>
<div class="brix-mini brix-mini-fees" data-mini="fees">
  <div class="brix-seg" role="radiogroup" aria-label="COD fee type">
    <button type="button" role="radio" aria-checked="true" data-fee="fixed">Fixed ₹49</button>
    <button type="button" role="radio" aria-checked="false" data-fee="pct">2% of order</button>
  </div>
  <div class="brix-ui-sum"><span>Order</span><span>₹1,299</span></div>
  <div class="brix-ui-sum"><span>COD fee</span><span data-fee-out>₹49</span></div>
  <div class="brix-ui-sum brix-ui-sum--muted"><span>Coupon SAVE10 <small>(cap ₹100)</small></span><span>−₹100</span></div>
  <div class="brix-ui-sum brix-ui-sum--total"><span>Total</span><span data-fee-total>₹1,248</span></div>
</div>

<?php elseif ($key === 'shipping'): ?>
<form class="brix-mini brix-mini-ship" data-mini="shipping" novalidate>
  <label class="brix-mini-ship__label" for="<?= $uid ?>-pin">Check a PIN code</label>
  <div class="brix-mini-ship__row">
    <input id="<?= $uid ?>-pin" class="brix-ui-input" inputmode="numeric" maxlength="6" placeholder="e.g. 411001" value="411001">
    <button type="submit" class="brix-mini__btn brix-mini__btn--sm">Check</button>
  </div>
  <div class="brix-mini-ship__out" aria-live="polite">
    <div><span>Rule</span><b data-ship-rule>PIN 4xxxxx · West zone</b></div>
    <div><span>Shipping</span><b data-ship-rate>₹39</b></div>
    <div><span>Delivery by</span><b data-ship-date>—</b></div>
  </div>
  <div class="brix-mini-ship__slots" role="radiogroup" aria-label="Time slot">
    <button type="button" role="radio" aria-checked="true">9–12</button>
    <button type="button" role="radio" aria-checked="false">12–3</button>
    <button type="button" role="radio" aria-checked="false">3–6</button>
  </div>
  <p class="brix-mini__note">Sample rules: by zone, PIN code, weight or order value.</p>
</form>

<?php elseif ($key === 'products'): ?>
<div class="brix-mini brix-mini-prods" data-mini="products">
  <?php foreach ([['Handloom kurta', true, false], ['Cotton dupatta', true, false], ['Gift card', false, false], ['Festive combo', true, true]] as $i => [$n, $on, $unlisted]): ?>
  <label class="brix-mini-prods__row">
    <span class="brix-mini-prods__thumb brix-mini-prods__thumb--<?= $i ?>" aria-hidden="true"></span>
    <span class="brix-mini-prods__name"><?= e($n) ?><?php if ($unlisted): ?> <em>Unlisted</em><?php endif; ?></span>
    <span class="brix-mini-prods__state" data-on="COD on" data-off="COD off"><?= $on ? 'COD on' : 'COD off' ?></span>
    <input type="checkbox" class="brix-switch"<?= $on ? ' checked' : '' ?> aria-label="COD for <?= e($n) ?>">
  </label>
  <?php endforeach; ?>
</div>

<?php elseif ($key === 'paycards'): ?>
<div class="brix-mini brix-mini-pay" data-mini="paycards" role="radiogroup" aria-label="Payment choice">
  <button type="button" class="brix-mini-pay__card" role="radio" aria-checked="true" data-pay="online">
    <span class="brix-mini-pay__radio" aria-hidden="true"></span>
    <b>Pay Online</b><small>₹1,234 <s>₹1,299</s></small><em>5% off</em>
  </button>
  <button type="button" class="brix-mini-pay__card" role="radio" aria-checked="false" data-pay="cod">
    <span class="brix-mini-pay__radio" aria-hidden="true"></span>
    <b>Cash on Delivery</b><small>₹1,299 + ₹49 fee</small>
  </button>
</div>

<?php elseif ($key === 'prepaid'): ?>
<div class="brix-mini brix-mini-prepaid" data-mini="prepaid">
  <div class="brix-mini-prepaid__top">
    <label for="<?= $uid ?>-pct">Prepaid discount</label>
    <output data-pct-out for="<?= $uid ?>-pct">5%</output>
  </div>
  <input id="<?= $uid ?>-pct" type="range" class="brix-range" min="0" max="15" step="1" value="5" data-pct>
  <div class="brix-ui-sum"><span>On a ₹2,499 order <small>(cap ₹100)</small></span><span data-pct-save>−₹100</span></div>
  <div class="brix-mini-prepaid__modes"><span class="is-on">Shopify Function</span><span>Show-only</span><span>Shiprocket code</span></div>
</div>

<?php elseif ($key === 'analytics'): ?>
<div class="brix-mini brix-mini-events" data-mini="analytics">
  <div class="brix-mini-events__src">
    <span class="brix-mini-events__order"><?= icon('package') ?> COD order #1042</span>
    <button type="button" class="brix-mini__btn brix-mini__btn--sm" data-send>Send event</button>
  </div>
  <div class="brix-mini-events__lanes" aria-live="polite">
    <div class="brix-mini-events__lane"><b>GA4</b><span class="brix-mini-events__pulse"></span><small data-lane-state>waiting</small></div>
    <div class="brix-mini-events__lane"><b>Meta Pixel</b><span class="brix-mini-events__pulse"></span><small data-lane-state>waiting</small></div>
  </div>
  <p class="brix-mini__note">Browser + server</p>
</div>

<?php elseif ($key === 'status'): ?>
<div class="brix-mini brix-mini-status" data-mini="status">
  <div class="brix-mini-status__order"><span>#1042 · Priya S.</span><span class="brix-pill brix-pill--blue" data-status-pill>Shipped</span></div>
  <ol class="brix-mini-status__track" aria-hidden="true"><li class="is-on"></li><li></li><li></li><li></li><li></li></ol>
  <button type="button" class="brix-mini__btn brix-mini__btn--sm brix-mini__btn--ghost" data-webhook><?= icon('webhook') ?> Simulate webhook</button>
</div>

<?php elseif ($key === 'dashboard'): ?>
<div class="brix-mini brix-mini-dash" data-mini="dashboard">
  <div class="brix-mini-dash__head">
    <b>COD orders</b>
    <div class="brix-seg brix-seg--xs" role="radiogroup" aria-label="Date range">
      <button type="button" role="radio" aria-checked="true" data-range="7">7D</button>
      <button type="button" role="radio" aria-checked="false" data-range="30">30D</button>
    </div>
  </div>
  <div class="brix-mini-dash__body">
    <div class="brix-mini-dash__chart" aria-hidden="true">
      <?php foreach ([42, 58, 50, 72, 64, 86, 78] as $h): ?><i style="--h:<?= $h ?>%"></i><?php endforeach; ?>
    </div>
    <div class="brix-mini-dash__side">
      <div class="brix-mini-dash__kpi"><small>Orders</small><b data-kpi="orders">128</b></div>
      <div class="brix-mini-dash__kpi"><small>Shipping</small><b data-kpi="ship">₹5.2k</b></div>
    </div>
  </div>
  <p class="brix-mini__note"><?= icon('clock') ?> Shop time zone · Asia/Kolkata · sample data</p>
</div>

<?php elseif ($key === 'protection'): ?>
<div class="brix-mini brix-mini-guard" data-mini="protection">
  <div class="brix-mini-guard__rules">
    <span><?= icon('message') ?> OTP limit</span><span><?= icon('phone') ?> Per-phone limit</span><span><?= icon('globe') ?> Per-IP limit</span>
  </div>
  <div class="brix-mini-guard__log" aria-live="polite">
    <p class="brix-mini-guard__hint">Same IP, three orders in a row:</p>
  </div>
  <div class="brix-mini-guard__foot">
    <button type="button" class="brix-mini__btn brix-mini__btn--sm" data-attempt>Place test order</button>
    <code title="Phone numbers are stored hashed">+91 98… → 9f2c·e81a</code>
  </div>
</div>
<?php endif; ?>
