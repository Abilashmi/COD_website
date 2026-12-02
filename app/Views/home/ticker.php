<?php $items = content('ticker'); ?>
<div class="brix-ticker" role="region" aria-label="BRIX COD capabilities">
  <div class="brix-ticker__track">
    <?php for ($copy = 0; $copy < 2; $copy++): ?>
    <ul class="brix-ticker__list"<?= $copy ? ' aria-hidden="true"' : '' ?>>
      <?php foreach ($items as $item): ?>
      <li><span class="brix-ticker__dot" aria-hidden="true"></span><?= e($item) ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endfor; ?>
  </div>
</div>
