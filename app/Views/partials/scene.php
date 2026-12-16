<?php
/**
 * The little game scene on the ground of a page stage. Decorative, all motion is in pages.css.
 * @var string $scene  features | pricing | contact | blog | stories | chase
 */
?>
<div class="brix-scene brix-scene--<?= e($scene) ?>" aria-hidden="true">
  <div class="<?= $scene === 'chase' ? 'brix-scene__run' : 'brix-container brix-scene__cast' ?>">
    <?php if ($scene === 'features'): ?>
    <div class="brix-hitbox">
      <?php foreach (['popup', 'otp', 'courier', 'coin'] as $i => $loot): ?><span class="brix-hitbox__loot" style="--i:<?= $i ?>"><?= sprite($loot) ?></span><?php endforeach; ?>
      <span class="brix-hitbox__block">?</span>
      <span class="brix-hitbox__hero"><?= sprite('brick') ?></span>
    </div>
    <?php elseif ($scene === 'pricing'): ?>
    <div class="brix-stairs">
      <?php for ($i = 0; $i < 4; $i++): ?><span class="brix-stairs__step" style="--i:<?= $i ?>"><?php if ($i): ?><b class="brix-stairs__coin brix-stairs__coin--<?= $i ?>"><?= sprite('coin') ?></b><?php endif; ?></span><?php endfor; ?>
      <span class="brix-stairs__hero"><?= sprite('brick') ?></span>
    </div>
    <?php elseif ($scene === 'contact'): ?>
    <div class="brix-throw">
      <span class="brix-throw__hero"><?= sprite('brick') ?></span>
      <span class="brix-throw__x"><span class="brix-throw__y"><?= sprite('letter') ?></span></span>
      <span class="brix-throw__van"><?= sprite('courier') ?></span>
    </div>
    <?php elseif ($scene === 'blog'): ?>
    <div class="brix-read">
      <span class="brix-read__hero"><?= sprite('brick') ?></span>
      <span class="brix-read__book"><?= sprite('book') ?></span>
    </div>
    <?php elseif ($scene === 'stories'): ?>
    <div class="brix-podium">
      <span class="brix-podium__hero"><?= sprite('brick') ?></span>
      <span class="brix-podium__shop"><b><?= sprite('trophy') ?></b><?= sprite('shop') ?></span>
    </div>
    <?php else: ?>
    <span class="brix-chase"><?= sprite('ghost') ?><?= sprite('brick') ?></span>
    <?php endif; ?>
  </div>
</div>
