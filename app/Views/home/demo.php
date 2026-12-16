<?php
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
$log = [
    'phone'    => ['Phone', 'phone'],
    'otp'      => ['OTP check', 'shield'],
    'shipping' => ['Shipping rule', 'truck'],
    'payment'  => ['Payment', 'cash'],
    'order'    => ['Shopify order', 'package'],
    'events'   => ['GA4 and Meta Pixel', 'activity'],
];
?>
<section class="brix-section brix-try brix-on-black" id="challenge" aria-labelledby="brix-try-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-try-title" data-reveal>Place a COD order and see both sides of it.</h2>
      <p class="brix-lead" data-reveal>Be the shopper, and watch what your store gets at every step. Everything here is sample data and stays in your browser.</p>
    </div>

    <div class="brix-try__grid" data-demo data-reveal>
      <!-- The shopper -->
      <div class="brix-try__shopper brix-on-white">
        <p class="brix-try__who">What your shopper sees</p>
        <form class="brix-pop" data-pop novalidate autocomplete="off">
          <div class="brix-pop__bar"><b>Cash on Delivery</b><span data-pop-step>Step 1 of 4</span></div>
          <div class="brix-pop__meter" aria-hidden="true"><i data-pop-meter></i></div>
          <div class="brix-pop__item"><span class="brix-pop__thumb" aria-hidden="true"><?= art('kurta') ?></span><span><b>Handloom kurta</b><span>Size M · Qty 1</span></span><b>₹1,299</b></div>

          <fieldset class="brix-pop__pane" data-pane="phone">
            <legend class="brix-sr">Phone number</legend>
            <div class="brix-seg" role="radiogroup" aria-label="Where is the shopper?">
              <button type="button" role="radio" aria-checked="true" data-country="in">In India</button>
              <button type="button" role="radio" aria-checked="false" data-country="out">Outside India</button>
            </div>
            <label class="brix-pop__label" for="try-phone">Phone number</label>
            <div class="brix-pop__phone"><span data-cc>+91</span><input class="brix-input" id="try-phone" inputmode="numeric" maxlength="10" value="9800000010" data-phone aria-describedby="try-phone-help"></div>
            <p class="brix-pop__help" id="try-phone-help" data-phone-help>Your shopper gets a one-time code by SMS here. This demo sends nothing.</p>
          </fieldset>

          <fieldset class="brix-pop__pane" data-pane="otp" hidden>
            <legend class="brix-sr">One-time code</legend>
            <p class="brix-pop__sms"><?= icon('message') ?><span>Sample SMS: your code is <b data-sms>482916</b></span></p>
            <label class="brix-pop__label" for="try-otp">Enter the 6-digit code</label>
            <input class="brix-input brix-pop__otp" id="try-otp" inputmode="numeric" maxlength="6" data-otp aria-describedby="try-otp-help">
            <p class="brix-pop__help" id="try-otp-help" data-otp-help>The order cannot be placed without it.</p>
          </fieldset>

          <fieldset class="brix-pop__pane" data-pane="address" hidden>
            <legend class="brix-sr">Delivery address</legend>
            <label class="brix-pop__label" for="try-name">Full name</label>
            <input class="brix-input" id="try-name" maxlength="60" value="Priya S." data-name>
            <label class="brix-pop__label" for="try-addr">Address</label>
            <input class="brix-input" id="try-addr" maxlength="120" value="12, MG Road, Pune" data-addr>
            <label class="brix-pop__label" for="try-pin" data-pin-label>PIN code</label>
            <input class="brix-input" id="try-pin" inputmode="numeric" maxlength="6" value="411001" data-pin aria-describedby="try-pin-help">
            <p class="brix-pop__help" id="try-pin-help" data-pin-help>Try 110001 or 781001 to see another shipping rule.</p>
          </fieldset>

          <fieldset class="brix-pop__pane" data-pane="review" hidden>
            <legend class="brix-sr">Payment and review</legend>
            <div class="brix-pop__pay" role="radiogroup" aria-label="How to pay">
              <button type="button" role="radio" aria-checked="true" data-pay="cod"><b>Cash on Delivery</b><span>₹49 COD fee</span></button>
              <button type="button" role="radio" aria-checked="false" data-pay="online"><b>Pay Online</b><span>5% off</span></button>
            </div>
            <div aria-live="polite">
              <div class="brix-ui-sum"><span>Handloom kurta</span><span>₹1,299</span></div>
              <div class="brix-ui-sum"><span>Shipping</span><span data-sum-ship>₹39</span></div>
              <div class="brix-ui-sum"><span data-sum-label>COD fee</span><span data-sum-adj>₹49</span></div>
              <div class="brix-ui-sum brix-ui-sum--total"><span data-sum-total-label>Pay on delivery</span><span data-sum-total>₹1,387</span></div>
            </div>
          </fieldset>

          <div class="brix-pop__pane brix-pop__pane--done" data-pane="done" hidden>
            <span class="brix-tick" aria-hidden="true"><?= icon('check') ?></span>
            <p class="brix-h3" tabindex="-1" data-done-title>Order placed</p>
            <p data-done-text>Priya pays ₹1,387 when the parcel arrives.</p>
          </div>

          <div class="brix-pop__foot">
            <button type="submit" class="brix-btn" data-pop-next><span>Send OTP</span><?= icon('arrow-right', 'brix-btn__arrow') ?></button>
            <button type="button" class="brix-btn brix-btn--ghost" data-pop-back hidden><span>Back</span></button>
          </div>
        </form>
      </div>

      <!-- The store -->
      <div class="brix-try__store">
        <p class="brix-try__who">What your store gets</p>
        <div class="brix-order">
          <div class="brix-order__head"><p class="brix-h3">Order <span data-order-no>#1043</span></p><span class="brix-pill" data-order-state>Not placed yet</span></div>
          <dl class="brix-order__log" data-log aria-live="polite">
            <?php foreach ($log as $key => [$label, $ico]): ?>
            <div data-log-row="<?= $key ?>"><dt><?= icon($ico) ?><?= e($label) ?></dt><dd data-log-val>Waiting for the shopper</dd></div>
            <?php endforeach; ?>
          </dl>
          <div class="brix-order__track">
            <ol data-track><?php foreach (['Placed', 'Shipped', 'Delivered'] as $t): ?><li><?= $t ?></li><?php endforeach; ?></ol>
            <button type="button" class="brix-btn brix-btn--ghost brix-btn--sm" data-webhook disabled><?= icon('webhook') ?><span data-webhook-label>Send a status update</span></button>
          </div>
        </div>
        <div class="brix-order__after" data-after hidden>
          <p>That is the whole flow. Put it on your own store.</p>
          <a class="brix-btn" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
