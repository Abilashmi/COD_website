<?php
$steps = content('steps');
$art = ['shop', 'controls', 'house'];
?>
<section class="brix-section brix-how" id="how" aria-labelledby="brix-how-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-how-title" data-reveal>How Does BRIX COD Work?</h2>
      <div data-reveal>
        <p class="brix-lead">Three stops from install to your first tracked COD order. Send the courier down the road.</p>
        <button type="button" class="brix-btn brix-how__go" data-map-go><span>Drive to stop 1</span><?= icon('arrow-right', 'brix-btn__arrow') ?></button>
      </div>
    </div>

    <div class="brix-map" data-map data-reveal>
      <div class="brix-map__road" aria-hidden="true"><span class="brix-map__van" data-van><?= sprite('courier') ?></span></div>
      <ol class="brix-map__stops">
        <?php foreach ($steps as $i => $s): ?>
        <li class="brix-map__stop" data-stop="<?= $i ?>" style="--i:<?= $i ?>">
          <button type="button" class="brix-map__place" data-stop-btn="<?= $i ?>" aria-label="Drive to stop <?= $i + 1 ?>"><?= sprite($art[$i]) ?><span class="brix-map__flag" aria-hidden="true"><b><?= $i + 1 ?></b></span></button>
          <div class="brix-brick brix-map__card">
            <h3 class="brix-h3"><?= e($s['title']) ?></h3>
            <p><?= e($s['body']) ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
