<?php
$missions = [
    ['Verify a customer with OTP', 'otp', 100],
    ['Spot the suspicious COD orders', 'ghost', 120],
    ['Set a prepaid discount', 'coin', 100],
    ['Match the shipping rules', 'courier', 120],
    ['Complete a COD checkout', 'parcel', 150],
];
$badges = [
    ['otp', 'OTP Ace', 'otp', 'Verified the shopper on the first try'],
    ['fraud', 'Fraud Spotter', 'ghost', 'Caught every suspicious order, no false flags'],
    ['margin', 'Margin Keeper', 'coin', 'Set the prepaid discount right first time'],
    ['rules', 'Rule Maker', 'courier', 'Matched all four shipping rules'],
    ['first', 'First COD Order', 'parcel', 'Completed a COD checkout'],
    ['prepaid', 'Prepaid Promoter', 'card', 'Chose Pay Online at checkout'],
    ['speed', 'Speed Runner', 'trophy', 'Finished every mission in under 5 minutes'],
];
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-section brix-challenge" id="challenge" aria-labelledby="brix-game-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-game-title" data-reveal>The COD Growth Challenge.</h2>
      <p class="brix-lead" data-reveal>Run a demo store for a few minutes. Verify a shopper, catch fake orders, set up offers and shipping, then take a COD order. Every mission adds XP to your level.</p>
    </div>

    <div class="brix-game" data-game data-reveal>
      <ol class="brix-game__missions" aria-label="Missions">
        <?php foreach ($missions as $i => [$title, $ico, $xp]): ?>
        <li>
          <button type="button" class="brix-cart" data-mission-btn="<?= $i ?>" disabled>
            <span class="brix-cart__art"><?= sprite($ico) ?></span>
            <span class="brix-cart__title"><?= $i + 1 ?>. <?= e($title) ?></span>
            <span class="brix-cart__xp" data-mission-xp><?= $xp ?> XP</span>
          </button>
        </li>
        <?php endforeach; ?>
      </ol>

      <div class="brix-game__stage" data-stage tabindex="-1"></div>

      <div class="brix-game__shelf">
        <p class="brix-game__score"><b data-xp>0</b> XP in this run</p>
        <ul class="brix-game__badges" aria-label="Badges">
          <?php foreach ($badges as [$key, $name, $ico, $desc]): ?>
          <li class="brix-badge" data-badge="<?= $key ?>" title="<?= e($name . ': ' . $desc) ?>">
            <?= sprite($ico) ?><span><?= e($name) ?></span><span class="brix-sr">: <?= e($desc) ?> (<span data-badge-state>locked</span>)</span>
          </li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="brix-game__reset" data-game-reset>Start over</button>
      </div>

      <div class="brix-game__complete brix-on-black" data-complete hidden>
        <canvas class="brix-game__confetti" data-confetti aria-hidden="true"></canvas>
        <div class="brix-game__summary" role="dialog" aria-modal="false" aria-labelledby="brix-game-done-title">
          <?= sprite('trophy') ?>
          <h3 class="brix-h2" id="brix-game-done-title">Challenge complete</h3>
          <p>You are now a <b data-sum-level>COD Growth Master</b>.</p>
          <dl class="brix-game__stats">
            <div><dt>XP</dt><dd data-sum-xp>0</dd></div>
            <div><dt>Accuracy</dt><dd data-sum-acc>0%</dd></div>
            <div><dt>Time</dt><dd data-sum-time>0:00</dd></div>
            <div><dt>Badges</dt><dd data-sum-badges>0</dd></div>
          </dl>
          <p class="brix-game__best" data-sum-best></p>
          <div class="brix-game__sumactions">
            <a class="brix-btn" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install BRIX COD Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
            <button type="button" class="brix-btn brix-btn--ghost" data-game-replay><span>Play again</span></button>
          </div>
        </div>
      </div>

      <!-- Mission templates (cloned by challenge.js) -->
      <template data-tpl="intro">
        <div class="brix-m brix-m--intro">
          <?= sprite('shop') ?>
          <h3 class="brix-h2">Ready to run a COD store?</h3>
          <p class="brix-m__text">Five missions, about three minutes. Each one uses a real BRIX COD feature. Mistakes cost XP, so read the brief.</p>
          <button type="button" class="brix-btn brix-btn--lg" data-start><span>Start the challenge</span><?= icon('play', 'brix-btn__arrow') ?></button>
        </div>
      </template>

      <template data-tpl="m0">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 1 of 5 · up to 100 XP</p>
          <h3 class="brix-h3 brix-m__title">Verify a customer with OTP</h3>
          <p class="brix-m__text">A shopper wants to order with Cash on Delivery from <b>+91 98XXX XXX10</b>. Send the OTP, read the SMS, and enter the code. In India, BRIX COD places the order only after the right code is entered.</p>
          <div class="brix-m-otp">
            <div class="brix-m-otp__phone">
              <div class="brix-m-otp__notch"></div>
              <div class="brix-m-otp__sms" data-sms hidden><small>SMS · now</small><span>Your BRIX COD code is <b data-code></b>. Do not share it.</span></div>
              <p class="brix-m-otp__idle" data-idle><?= icon('message') ?> No messages yet</p>
            </div>
            <div class="brix-m-otp__form">
              <button type="button" class="brix-btn brix-btn--ghost" data-send><span>Send OTP</span></button>
              <div class="brix-m-otp__boxes" role="group" aria-label="Enter the 6-digit code">
                <?php for ($i = 0; $i < 6; $i++): ?><input class="brix-m-otp__box" inputmode="numeric" maxlength="1" aria-label="Digit <?= $i + 1 ?>" disabled><?php endfor; ?>
              </div>
              <button type="button" class="brix-btn" data-verify disabled><span>Verify &amp; continue</span></button>
            </div>
          </div>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m1">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 2 of 5 · 40 XP per correct flag, −25 per wrong flag</p>
          <h3 class="brix-h3 brix-m__title">Spot the suspicious COD orders</h3>
          <p class="brix-m__text">Five COD orders just came in. Flag the ones BRIX COD's protection would stop. Look at the OTP, phone and IP signals.</p>
          <div class="brix-m-orders" data-orders></div>
          <button type="button" class="brix-btn" data-review><span>Review my flags</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m2">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 3 of 5 · up to 100 XP</p>
          <h3 class="brix-h3 brix-m__title">Set a prepaid discount</h3>
          <p class="brix-m__text">The store owner's brief: <b>“Give 5–10% off for paying online, capped at ₹150.”</b> Set it up and check the Pay Online card.</p>
          <div class="brix-m-prepaid">
            <div class="brix-m-prepaid__controls">
              <label class="brix-tp-range"><span>Prepaid discount <output data-pct-out>0%</output></span><input type="range" class="brix-range" min="0" max="25" step="1" value="0" data-pct aria-label="Prepaid discount percentage"></label>
              <p class="brix-m__label">Maximum discount (cap)</p>
              <div class="brix-m-caps" role="radiogroup" aria-label="Maximum discount">
                <?php foreach (['50', '100', '150', '250', ''] as $cap): ?>
                <button type="button" role="radio" aria-checked="false" data-cap="<?= $cap ?>"><?= $cap === '' ? 'No cap' : '₹' . $cap ?></button>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="brix-m-prepaid__card">
              <span class="brix-m-prepaid__tag" data-tag hidden></span>
              <b>Pay Online</b>
              <span class="brix-m-prepaid__price" data-price>₹1,999</span>
              <small data-save>Product price ₹1,999</small>
            </div>
          </div>
          <button type="button" class="brix-btn" data-save-btn><span>Save setting</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m3">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 4 of 5 · 30 XP per correct rule</p>
          <h3 class="brix-h3 brix-m__title">Match the shipping rules</h3>
          <p class="brix-m__text">Dynamic shipping sets rates by zone, PIN code, weight or order value. Pick the right rule type for each request.</p>
          <div class="brix-m-rules" data-rules></div>
          <button type="button" class="brix-btn" data-check disabled><span>Check my rules</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m4">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 5 of 5 · 150 XP (+25 bonus for a prepaid order)</p>
          <h3 class="brix-h3 brix-m__title">Complete a COD checkout</h3>
          <p class="brix-m__text">Everything you set up is live. Take the shopper through the COD popup.</p>
          <div class="brix-m-co">
            <ol class="brix-m-co__steps" aria-hidden="true"><li class="is-on">Phone</li><li>Address</li><li>Payment</li><li>Done</li></ol>
            <div class="brix-m-co__body" data-co></div>
          </div>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>
    </div>
  </div>
</section>
