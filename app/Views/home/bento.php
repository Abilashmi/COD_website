<?php
$features = content('features');
$tone = ['otp' => 'dark', 'protection' => 'dark', 'popup' => 'tint', 'dashboard' => 'tint', 'prepaid' => 'violet'];
?>
<section class="brix-section brix-bento-sec" id="features" aria-labelledby="brix-bento-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>04</b> Features</p>
        <h2 class="brix-h2" id="brix-bento-title">Twelve features. <span class="brix-grad">Every plan.</span></h2>
      </div>
      <div data-reveal>
        <p class="brix-lead">Each card below is a small working demo. Tap, type and toggle to see what the feature does.</p>
        <a class="brix-link brix-bento-sec__more" href="/features">See every feature in detail <?= icon('arrow-right') ?></a>
      </div>
    </div>

    <div class="brix-bento">
      <?php foreach ($features as $key => $f): ?>
      <article class="brix-bento__card brix-bento__card--<?= e($key) ?> brix-bento__card--<?= $tone[$key] ?? 'plain' ?>" data-reveal>
        <header class="brix-bento__head">
          <span class="brix-bento__icon"><?= icon($f['icon']) ?></span>
          <h3 class="brix-bento__title"><?= e($f['name']) ?></h3>
          <?php if (!empty($f['chip'])): ?><span class="brix-chip brix-bento__chip"><?= e($f['chip']) ?></span><?php endif; ?>
        </header>
        <p class="brix-bento__desc"><?= e($f['desc']) ?></p>
        <div class="brix-bento__demo"><?= partial('mini', ['key' => $key]) ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
