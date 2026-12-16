<?php
$h = content('hero');
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
$art = array_map('sprite_rows', array_combine($need = ['ghost', 'parcel', 'shield', 'controls', 'coin'], $need));
?>
<section class="brix-hero brix-on-black" aria-labelledby="brix-hero-title">
  <div class="brix-container brix-hero__inner">
    <div class="brix-hero__copy">
      <h1 class="brix-display brix-hero__title" id="brix-hero-title">
        <span class="brix-w" style="--i:0">Turn</span>
        <span class="brix-w brix-w--brick" style="--i:1">Cash on Delivery</span>
        <span class="brix-w" style="--i:2">Into</span> <span class="brix-w" style="--i:3">a</span>
        <span class="brix-w" style="--i:4">Growth</span> <span class="brix-w" style="--i:5">Channel.</span>
      </h1>
      <p class="brix-lead brix-hero__lead"><?= e($h['lead']) ?></p>
      <div class="brix-hero__actions">
        <a class="brix-btn brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--ghost brix-btn--lg" href="#product"><span>Explore Features</span></a>
      </div>
      <p class="brix-hero__fine"><?= e($h['fine']) ?></p>
    </div>

    <div class="brix-cab" id="play" data-breaker data-sprites="<?= e(json_encode($art)) ?>">
      <div class="brix-cab__top">
        <h2 class="brix-cab__name">Fake Order Breaker</h2>
        <button type="button" class="brix-cab__key" data-sound-btn aria-pressed="false">Sound off</button>
        <button type="button" class="brix-cab__key" data-g-pause hidden>Pause</button>
      </div>
      <dl class="brix-cab__hud">
        <div><dt>Score</dt><dd data-g-score>0</dd></div>
        <div><dt>Wave</dt><dd data-g-wave>1</dd></div>
        <div><dt>Lives</dt><dd data-g-lives aria-label="3 lives"><?= str_repeat(sprite('heart'), 3) ?></dd></div>
      </dl>
      <div class="brix-cab__screen" data-g-screen tabindex="-1" role="group" aria-label="Fake Order Breaker. Move with the mouse, your finger, or the left and right arrow keys. Press Space to pause.">
        <canvas data-g-canvas width="480" height="400" aria-hidden="true"></canvas>
        <div class="brix-cab__card" data-g-card>
          <p class="brix-cab__big" data-g-title>Break the fake orders</p>
          <p data-g-text>Knock out every brick. Catch the parcels that fall: those are real orders.</p>
          <div class="brix-cab__cta">
            <button type="button" class="brix-btn" data-g-play><span>Play</span></button>
            <a class="brix-btn brix-btn--ghost" href="<?= e(install_url()) ?>"<?= $ext ?> data-g-install hidden><span>Install Free</span></a>
          </div>
        </div>
      </div>
      <p class="brix-cab__msg" data-g-msg role="status">Move with your mouse, finger or arrow keys.</p>
    </div>
  </div>
</section>
