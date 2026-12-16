<?php
$h = content('hero');
$journey = content('journey');
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-hero" aria-labelledby="brix-hero-title">
  <div class="brix-container">
    <div class="brix-hero__top">
      <h1 class="brix-display brix-hero__title" id="brix-hero-title"><span><span>Turn Cash on Delivery</span></span> <span><span>Into a Growth Channel.</span></span></h1>
      <div class="brix-hero__side">
        <p class="brix-lead"><?= e($h['lead']) ?></p>
      </div>
      <div class="brix-hero__actions">
        <a class="brix-btn brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--ghost brix-btn--lg" href="#challenge"><span>Try a COD order</span></a>
      </div>
    </div>

    <div class="brix-journey" data-journey>
      <div class="brix-stage brix-on-black" data-stage>
        <div class="brix-stage__world" data-world aria-hidden="true">
          <div class="brix-phone" data-phone>
            <div class="brix-phone__screen">
              <div class="brix-shop">
                <p class="brix-shop__bar"><b>Your store</b><?= icon('menu') ?></p>
                <div class="brix-shop__img"><?= art('kurta') ?></div>
                <p class="brix-shop__name">Handloom kurta</p>
                <p class="brix-shop__price">₹1,299</p>
                <span class="brix-shop__btn" data-buy>Buy with Cash on Delivery</span>
              </div>
              <div class="brix-sheet" data-sheet>
                <p class="brix-sheet__bar"><b>Cash on Delivery</b><?= icon('x') ?></p>
                <div class="brix-sheet__panes" data-panes>
                  <div class="brix-sheet__pane">
                    <div class="brix-ui-field"><span>Phone</span><b>+91 98XXX XXX10</b></div>
                    <p class="brix-sheet__cap">Enter the OTP sent by SMS</p>
                    <div class="brix-code"><?php foreach (str_split('482916') as $d): ?><i><b data-digit><?= $d ?></b></i><?php endforeach; ?></div>
                    <div class="brix-sheet__ok" data-verified><?= icon('check') ?> Number verified</div>
                  </div>
                  <div class="brix-sheet__pane">
                    <div class="brix-ui-field"><span>Deliver to</span><b>12, MG Road, Pune 411001</b></div>
                    <div class="brix-ui-sum"><span>Handloom kurta</span><span>₹1,299</span></div>
                    <div class="brix-ui-sum"><span>COD fee</span><span>₹49</span></div>
                    <div class="brix-ui-sum brix-ui-sum--total"><span>Pay on delivery</span><span>₹1,348</span></div>
                    <span class="brix-shop__btn" data-place>Place COD order</span>
                  </div>
                  <div class="brix-sheet__pane brix-sheet__pane--done">
                    <span class="brix-tick"><?= icon('check') ?></span>
                    <b>Order placed</b>
                    <p>#1042 · Cash on Delivery</p>
                  </div>
                </div>
              </div>
            </div>
            <span class="brix-tap" data-tap></span>
          </div>

          <div class="brix-stage__parcel" data-parcel>
            <?= partial('parcel', ['attr' => 'data-label']) ?>
            <span class="brix-stamp brix-stage__stamp" data-stamp>DELIVERED</span>
          </div>

          <div class="brix-stage__door" data-door>
            <?= art('door') ?>
            <div class="brix-stage__cash" data-cash><?= art('note') ?></div>
          </div>
          <div class="brix-stage__paid" data-paid><?= icon('check') ?><span><b>₹1,348 collected</b>Order #1042 delivered</span></div>
          <span class="brix-stage__ground"></span>
          <span class="brix-stage__dashes" data-dashes></span>
        </div>
        <span class="brix-stage__wipe" data-wipe aria-hidden="true"></span>
        <button type="button" class="brix-stage__pause" data-pause aria-pressed="false" hidden><span data-pause-label>Pause</span></button>
      </div>

      <ol class="brix-rail" aria-label="One COD order, start to finish">
        <?php foreach ($journey as $i => $j): ?>
        <li>
          <button type="button" class="brix-rail__btn" data-go="<?= $i ?>">
            <span class="brix-rail__bar" aria-hidden="true"><i data-fill></i></span>
            <b><?= e($j['title']) ?></b>
            <span><?= e($j['body']) ?></span>
          </button>
        </li>
        <?php endforeach; ?>
      </ol>
      <p class="brix-journey__note">Sample order. <?= e($h['fine']) ?></p>
    </div>
  </div>
</section>
