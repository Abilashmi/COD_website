<?php $what = content('what'); ?>
<section class="brix-section brix-what" aria-labelledby="brix-what-title">
  <div class="brix-container brix-what__inner">
    <div class="brix-what__copy">
      <h2 class="brix-h3" id="brix-what-title" data-reveal><?= e($what['title']) ?></h2>
      <p class="brix-what__body" data-reveal><?= e($what['body']) ?></p>
      <p class="brix-what__with" data-reveal><b>Works with</b> <?= e(implode(', ', content('works_with'))) ?>.</p>
    </div>
    <div class="brix-what__use" data-reveal>
      <p class="brix-what__cap">You can use it to:</p>
      <ul>
        <?php foreach ($what['list'] as $li): ?><li><?= icon('check') ?><span><?= e($li) ?></span></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
