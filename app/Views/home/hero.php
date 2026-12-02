<?php
$h = content('hero');
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
$words = [['Turn', false], ['Cash', true], ['on', true], ['Delivery', true], ['Into', false], ['a', false], ['Growth', true], ['Channel.', true]];
?>
<section class="brix-hero" aria-labelledby="brix-hero-title">
  <div class="brix-hero__bg" aria-hidden="true">
    <span class="brix-hero__mesh"></span>
    <span class="brix-hero__grid"></span>
    <span class="brix-hero__brick brix-hero__brick--a" data-parallax="-40"></span>
    <span class="brix-hero__brick brix-hero__brick--b" data-parallax="60"></span>
    <span class="brix-hero__brick brix-hero__brick--c" data-parallax="-25"></span>
  </div>

  <div class="brix-container brix-hero__inner">
    <div class="brix-hero__copy">
      <p class="brix-hero__badge"><span class="brix-hero__pulse" aria-hidden="true"></span><?= e($h['badge']) ?></p>
      <h1 class="brix-display brix-hero__title" id="brix-hero-title">
        <?php foreach ($words as $i => [$w, $grad]): ?><span class="brix-w<?= $grad ? ' brix-grad' : '' ?>" style="--i:<?= $i ?>"><?= e($w) ?></span> <?php endforeach; ?>
      </h1>
      <p class="brix-lead brix-hero__lead"><?= e($h['lead']) ?></p>
      <div class="brix-hero__actions">
        <a class="brix-btn brix-btn--primary brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--ghost brix-btn--lg" href="#product"><span>Explore Features</span></a>
      </div>
      <p class="brix-hero__fine"><?= icon('shield') ?> <?= e($h['fine']) ?></p>
      <ul class="brix-hero__facts">
        <li><b>1</b> popup instead of the full checkout</li>
        <li><b>12</b> COD features on every plan</li>
        <li><b>+91</b> OTP check before the order</li>
      </ul>
    </div>

    <div class="brix-hero__stage">
      <div class="brix-sim" data-sim role="group" aria-label="Interactive COD checkout demo with sample data">
        <div class="brix-sim__product" data-parallax="-18">
          <div class="brix-sim__img" aria-hidden="true">
            <svg viewBox="0 0 120 120"><defs><linearGradient id="brixKurta" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#C4B5FD"/><stop offset="1" stop-color="#6D28D9"/></linearGradient></defs><path d="M38 22 52 15q8 9 16 0l14 7 18 18-10 12-6-6v58H36V46l-6 6-10-12z" fill="url(#brixKurta)"/><path d="M52 15q8 20 16 0" fill="none" stroke="#fff" stroke-width="2.4" opacity=".75"/><circle cx="60" cy="40" r="2.2" fill="#fff"/><circle cx="60" cy="50" r="2.2" fill="#fff"/><circle cx="60" cy="60" r="2.2" fill="#fff"/><path d="M36 92h48" stroke="#fff" stroke-width="3" opacity=".35"/></svg>
          </div>
          <div class="brix-sim__pinfo">
            <small>Handloom cotton kurta</small>
            <b>₹1,299</b>
            <span><?= icon('truck') ?> Delivery by Fri</span>
          </div>
          <button type="button" class="brix-sim__buy" data-sim-start><?= icon('cash') ?> Buy with COD</button>
        </div>

        <div class="brix-sim__window">
          <div class="brix-sim__head">
            <span class="brix-sim__title"><?= brand_mark('brix-sim__mark') ?> Cash on Delivery</span>
            <span class="brix-sim__step" data-sim-label>Step 1 of 4</span>
          </div>
          <div class="brix-sim__progress" aria-hidden="true"><i data-sim-bar></i></div>

          <div class="brix-sim__body">
            <div class="brix-sim__screen is-active" data-screen="phone">
              <p class="brix-sim__label">Mobile number</p>
              <div class="brix-sim__phone"><span class="brix-sim__cc">+91</span><b data-type="98XXX XXX10"></b><i class="brix-sim__caret" aria-hidden="true"></i></div>
              <button type="button" class="brix-sim__cta" data-sim-next>Send OTP <?= icon('arrow-right') ?></button>
              <p class="brix-sim__hint">OTP is sent to Indian numbers only.</p>
            </div>

            <div class="brix-sim__screen" data-screen="otp">
              <p class="brix-sim__label">Enter the code sent to +91 98XXX XXX10</p>
              <div class="brix-sim__otp" data-otp aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
              <div class="brix-sim__sms" data-sms><?= icon('message') ?> <span>Your BRIX COD code is <b>481729</b></span></div>
              <p class="brix-sim__ok" data-otp-ok><?= icon('check') ?> Number verified</p>
              <button type="button" class="brix-sim__cta" data-sim-next>Verify <?= icon('arrow-right') ?></button>
            </div>

            <div class="brix-sim__screen" data-screen="address">
              <div class="brix-ui-field"><span>Full name</span><b>Priya S.</b></div>
              <div class="brix-ui-field"><span>Address</span><b>12, MG Road, Pune</b></div>
              <div class="brix-sim__row2">
                <div class="brix-ui-field brix-ui-field--ok"><span>PIN code</span><b>411001 <?= icon('check') ?></b></div>
                <div class="brix-ui-field"><span>Delivery</span><b>Fri, 9–12</b></div>
              </div>
              <button type="button" class="brix-sim__cta" data-sim-next>Confirm address <?= icon('arrow-right') ?></button>
            </div>

            <div class="brix-sim__screen" data-screen="summary">
              <div class="brix-sim__pay">
                <div class="brix-sim__paycard"><b>Pay Online</b><small>₹1,234</small><em>5% off</em></div>
                <div class="brix-sim__paycard is-on"><b>Cash on Delivery</b><small>₹1,348</small></div>
              </div>
              <div class="brix-ui-sum"><span>Subtotal</span><span>₹1,299</span></div>
              <div class="brix-ui-sum"><span>Shipping</span><span>Free</span></div>
              <div class="brix-ui-sum"><span>COD fee</span><span>₹49</span></div>
              <div class="brix-ui-sum brix-ui-sum--total"><span>Total</span><span>₹1,348</span></div>
              <button type="button" class="brix-sim__cta brix-sim__cta--go" data-sim-next>Place COD Order</button>
            </div>

            <div class="brix-sim__screen brix-sim__done" data-screen="done">
              <svg class="brix-sim__check" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24" fill="none"/><path fill="none" d="m15 27 7 7 15-16"/></svg>
              <b>Order placed!</b>
              <p>#1042 created in Shopify as Cash on Delivery</p>
              <button type="button" class="brix-sim__replay" data-sim-replay><?= icon('refresh') ?> Replay demo</button>
            </div>
          </div>
        </div>

        <div class="brix-sim__chip brix-sim__chip--verified" data-chip="verified" data-parallax="-30">
          <span class="brix-sim__chip-icon"><?= icon('shield') ?></span>
          <span><small>Verified orders</small><b data-chip-text>Waiting for OTP</b></span>
        </div>
        <div class="brix-sim__chip brix-sim__chip--conv" data-chip="conversion" data-parallax="24">
          <span class="brix-sim__chip-icon"><?= icon('zap') ?></span>
          <span><small>COD conversion</small><b data-chip-text>1-popup checkout</b></span>
          <span class="brix-sim__steps" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
        </div>
        <div class="brix-sim__chip brix-sim__chip--guard" data-chip="protection" data-parallax="-16">
          <span class="brix-sim__chip-icon"><?= icon('lock') ?></span>
          <span><small>Fake order protection</small><b data-chip-text>Per-IP limit on</b></span>
        </div>
        <div class="brix-sim__chip brix-sim__chip--prepaid" data-chip="prepaid" data-parallax="34">
          <span class="brix-sim__chip-icon"><?= icon('percent') ?></span>
          <span><small>Prepaid conversion</small><b data-chip-text>Pay Online · 5% off</b></span>
        </div>
        <p class="brix-sim__caption"><?= icon('cursor') ?> Interactive demo · sample data</p>
      </div>
    </div>
  </div>
</section>
