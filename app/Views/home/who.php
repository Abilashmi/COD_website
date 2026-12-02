<?php $who = content('who'); ?>
<section class="brix-section brix-section--tight brix-who" aria-labelledby="brix-who-title">
  <div class="brix-container brix-who__inner">
    <div class="brix-who__head" data-reveal>
      <p class="brix-eyebrow">Who it's for</p>
      <h2 class="brix-h2" id="brix-who-title">Who Is BRIX COD For?</h2>
      <p class="brix-lead">Built for Shopify stores where Cash on Delivery matters, in India and beyond.</p>
    </div>
    <div class="brix-who__grid">
      <?php foreach ($who as $i => $w): ?>
      <article class="brix-who__card brix-who__card--<?= $i ?>" data-reveal>
        <div class="brix-who__top"><span class="brix-who__icon"><?= icon($w['icon']) ?></span><span class="brix-chip brix-chip--soft"><?= e($w['tag']) ?></span></div>
        <h3 class="brix-h3"><?= e($w['title']) ?></h3>
        <p><?= e($w['body']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
