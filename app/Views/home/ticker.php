<?php $items = content('ticker'); ?>
<div class="brix-belt" role="region" aria-label="BRIX COD capabilities">
  <div class="brix-belt__track">
    <?php for ($copy = 0; $copy < 2; $copy++): ?>
    <ul class="brix-belt__list"<?= $copy ? ' aria-hidden="true"' : '' ?>>
      <?php foreach ($items as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
    </ul>
    <?php endfor; ?>
  </div>
  <div class="brix-belt__rollers" aria-hidden="true"></div>
</div>
