<?php
$missions = [
    ['Verify a customer with OTP', 'shield', 100],
    ['Spot the suspicious COD orders', 'shield-alert', 120],
    ['Set a prepaid discount', 'percent', 100],
    ['Match the shipping rules', 'truck', 120],
    ['Complete a COD checkout', 'cash', 150],
];
$badges = [
    ['otp', 'OTP Ace', 'shield', 'Verified the shopper on the first try'],
    ['fraud', 'Fraud Spotter', 'flag', 'Caught every suspicious order, no false flags'],
    ['margin', 'Margin Keeper', 'percent', 'Set the prepaid discount right first time'],
    ['rules', 'Rule Maker', 'truck', 'Matched all four shipping rules'],
    ['first', 'First COD Order', 'package', 'Completed a COD checkout'],
    ['prepaid', 'Prepaid Promoter', 'card', 'Chose Pay Online at checkout'],
    ['speed', 'Speed Runner', 'zap', 'Finished every mission in under 5 minutes'],
];
$levels = [['COD Beginner', 0], ['Order Protector', 150], ['Conversion Optimizer', 330], ['COD Growth Master', 520]];
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-section brix-challenge" id="challenge" aria-labelledby="brix-game-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>03</b> Play</p>
        <h2 class="brix-h2" id="brix-game-title">The COD Growth <span class="brix-grad">Challenge.</span></h2>
      </div>
      <div data-reveal>
        <p class="brix-lead">Run a demo store for a few minutes. Verify a shopper, catch fake orders, set up offers and shipping, then take a COD order. Earn XP, level up and unlock badges.</p>
        <p class="brix-challenge__privacy"><?= icon('lock') ?> Progress is saved in this browser only. No sign-up, no personal data.</p>
      </div>
    </div>

    <div class="brix-game" data-game data-levels="<?= e(json_encode($levels)) ?>" data-reveal>
      <aside class="brix-game__side" aria-label="Your progress">
        <div class="brix-game__player">
          <div class="brix-game__level">
            <span class="brix-game__lvl" data-lvl-num>1</span>
            <span><small>Level</small><b data-lvl-name>COD Beginner</b></span>
          </div>
          <div class="brix-game__xpbar" role="progressbar" aria-label="XP towards next level" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-xp-progress><i data-xp-bar></i></div>
          <p class="brix-game__xptext"><b data-xp>0</b> XP <span data-xp-next>· 150 XP to Order Protector</span></p>
          <ol class="brix-game__pips" aria-hidden="true">
            <?php foreach ($levels as $i => [$name]): ?><li data-pip="<?= $i ?>" title="<?= e($name) ?>"><?= $i + 1 ?></li><?php endforeach; ?>
          </ol>
        </div>

        <ol class="brix-game__missions" aria-label="Missions">
          <?php foreach ($missions as $i => [$title, $ico, $xp]): ?>
          <li>
            <button type="button" class="brix-game__mission" data-mission-btn="<?= $i ?>" disabled>
              <span class="brix-game__mico"><?= icon($ico) ?></span>
              <span class="brix-game__mtitle"><small>Mission <?= $i + 1 ?></small><?= e($title) ?></span>
              <span class="brix-game__mxp" data-mission-xp><?= $xp ?> XP</span>
              <span class="brix-game__mstate" aria-hidden="true"><?= icon('lock', 'brix-game__lock') ?><?= icon('check', 'brix-game__done') ?></span>
            </button>
          </li>
          <?php endforeach; ?>
        </ol>

        <div class="brix-game__badges">
          <p class="brix-game__subhead">Badges <span data-badge-count>0 / <?= count($badges) ?></span></p>
          <ul>
            <?php foreach ($badges as [$key, $name, $ico, $desc]): ?>
            <li class="brix-badge" data-badge="<?= $key ?>" title="<?= e($name . ': ' . $desc) ?>">
              <span class="brix-badge__icon"><?= icon($ico) ?></span>
              <span class="brix-sr"><?= e($name) ?>: <?= e($desc) ?> (<span data-badge-state>locked</span>)</span>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <button type="button" class="brix-game__reset" data-game-reset><?= icon('refresh') ?> Reset progress</button>
      </aside>

      <div class="brix-game__main">
        <div class="brix-game__stage" data-stage tabindex="-1" aria-live="polite"></div>
      </div>

      <div class="brix-game__toast" data-toast role="status" aria-live="assertive"></div>

      <div class="brix-game__complete" data-complete hidden>
        <canvas class="brix-game__confetti" data-confetti aria-hidden="true"></canvas>
        <div class="brix-game__summary" role="dialog" aria-modal="false" aria-labelledby="brix-game-done-title">
          <span class="brix-game__trophy"><?= icon('trophy') ?></span>
          <p class="brix-eyebrow">Challenge complete</p>
          <h3 id="brix-game-done-title" data-sum-level>COD Growth Master</h3>
          <dl class="brix-game__stats">
            <div><dt>Total XP</dt><dd data-sum-xp>0</dd></div>
            <div><dt>Accuracy</dt><dd data-sum-acc>0%</dd></div>
            <div><dt>Time</dt><dd data-sum-time>0:00</dd></div>
            <div><dt>Badges</dt><dd data-sum-badges>0</dd></div>
          </dl>
          <p class="brix-game__best" data-sum-best></p>
          <div class="brix-game__sumactions">
            <a class="brix-btn brix-btn--primary" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install BRIX COD Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
            <button type="button" class="brix-btn brix-btn--ghost" data-game-replay><span>Play again</span></button>
          </div>
        </div>
      </div>

      <!-- Mission templates (cloned by home.js) -->
      <template data-tpl="intro">
        <div class="brix-m brix-m--intro">
          <span class="brix-m__icon"><?= icon('trophy') ?></span>
          <h3 class="brix-m__title">Ready to run a COD store?</h3>
          <p class="brix-m__text">Five missions, about three minutes. Each one uses a real BRIX COD feature. Mistakes cost XP, so read the brief.</p>
          <ul class="brix-m__levels">
            <?php foreach ($levels as $i => [$name, $xp]): ?><li><b>Level <?= $i + 1 ?></b><span><?= e($name) ?></span><small><?= $xp ?>+ XP</small></li><?php endforeach; ?>
          </ul>
          <button type="button" class="brix-btn brix-btn--primary brix-btn--lg" data-start><span>Start the challenge</span><?= icon('play', 'brix-btn__arrow') ?></button>
        </div>
      </template>

      <template data-tpl="m0">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 1 of 5 · up to 100 XP</p>
          <h3 class="brix-m__title">Verify a customer with OTP</h3>
          <p class="brix-m__text">A shopper wants to order with Cash on Delivery from <b>+91 98XXX XXX10</b>. Send the OTP, read the SMS, and enter the code. In India, BRIX COD places the order only after the right code is entered.</p>
          <div class="brix-m-otp">
            <div class="brix-m-otp__phone">
              <div class="brix-m-otp__notch"></div>
              <div class="brix-m-otp__sms" data-sms hidden><small>SMS · now</small><span>Your BRIX COD code is <b data-code></b>. Do not share it.</span></div>
              <p class="brix-m-otp__idle" data-idle><?= icon('message') ?> No messages yet</p>
            </div>
            <div class="brix-m-otp__form">
              <button type="button" class="brix-btn brix-btn--dark" data-send><span>Send OTP</span></button>
              <div class="brix-m-otp__boxes" role="group" aria-label="Enter the 6-digit code">
                <?php for ($i = 0; $i < 6; $i++): ?><input class="brix-m-otp__box" inputmode="numeric" maxlength="1" aria-label="Digit <?= $i + 1 ?>" disabled><?php endfor; ?>
              </div>
              <button type="button" class="brix-btn brix-btn--primary" data-verify disabled><span>Verify &amp; continue</span></button>
            </div>
          </div>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m1">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 2 of 5 · 40 XP per correct flag, −25 per wrong flag</p>
          <h3 class="brix-m__title">Spot the suspicious COD orders</h3>
          <p class="brix-m__text">Five COD orders just came in. Flag the ones BRIX COD's protection would stop. Look at the OTP, phone and IP signals.</p>
          <div class="brix-m-orders" data-orders></div>
          <button type="button" class="brix-btn brix-btn--primary" data-review><span>Review my flags</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m2">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 3 of 5 · up to 100 XP</p>
          <h3 class="brix-m__title">Set a prepaid discount</h3>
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
          <button type="button" class="brix-btn brix-btn--primary" data-save-btn><span>Save setting</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m3">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 4 of 5 · 30 XP per correct rule</p>
          <h3 class="brix-m__title">Match the shipping rules</h3>
          <p class="brix-m__text">Dynamic shipping sets rates by zone, PIN code, weight or order value. Pick the right rule type for each request.</p>
          <div class="brix-m-rules" data-rules></div>
          <button type="button" class="brix-btn brix-btn--primary" data-check disabled><span>Check my rules</span></button>
          <p class="brix-m__feedback" data-feedback></p>
        </div>
      </template>

      <template data-tpl="m4">
        <div class="brix-m">
          <p class="brix-m__kicker">Mission 5 of 5 · 150 XP (+25 bonus for a prepaid order)</p>
          <h3 class="brix-m__title">Complete a COD checkout</h3>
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
