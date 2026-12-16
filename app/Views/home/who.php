<?php $who = content('who'); ?>
<section class="brix-section brix-who" aria-labelledby="brix-who-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-who-title" data-reveal>Who Is BRIX COD For?</h2>
      <p class="brix-lead" data-reveal>Built for Shopify stores where Cash on Delivery matters, in India and beyond. Pick yours to see the kit to start with.</p>
    </div>
    <div class="brix-who__grid" data-who>
      <?php foreach ($who as $i => $w): ?>
      <article class="brix-char<?= $i === 0 ? ' is-picked' : '' ?>" data-char data-reveal>
        <div class="brix-char__art"><?= sprite($w['sprite']) ?></div>
        <h3 class="brix-h3"><?= e($w['title']) ?></h3>
        <p><?= e($w['body']) ?></p>
        <p class="brix-char__label">Start with</p>
        <ul class="brix-char__kit"><?php foreach ($w['kit'] as $j => $k): ?><li style="--i:<?= $j ?>"><?= e($k) ?></li><?php endforeach; ?></ul>
        <button type="button" class="brix-btn brix-btn--ghost brix-btn--sm" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" aria-label="This is my store: <?= e($w['title']) ?>"><span><?= $i === 0 ? 'Your store' : 'Pick this store' ?></span></button>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
