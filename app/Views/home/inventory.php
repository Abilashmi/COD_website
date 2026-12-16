<?php
$features = content('features');
$first = array_key_first($features);
?>
<section class="brix-section brix-inv-sec brix-on-black" id="product" aria-labelledby="brix-inv-title">
  <span id="features"></span>
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-inv-title" data-reveal>Twelve features. All in your bag from day one.</h2>
      <div data-reveal>
        <p class="brix-lead">Open a slot to try the feature. Every item is a small working demo with sample data, and every plan includes all twelve.</p>
      </div>
    </div>

    <div class="brix-inv" data-inv data-reveal>
      <div class="brix-inv__bag">
        <p class="brix-inv__count" role="status"><b data-inv-count>0</b> of <?= count($features) ?> collected</p>
        <div class="brix-inv__slots" role="tablist" aria-label="BRIX COD features">
          <?php $n = 0; foreach ($features as $key => $f): ?>
          <button type="button" class="brix-slot" role="tab" id="slot-<?= e($key) ?>" aria-controls="item-<?= e($key) ?>" aria-selected="<?= $key === $first ? 'true' : 'false' ?>" tabindex="<?= $key === $first ? '0' : '-1' ?>" data-slot="<?= e($key) ?>">
            <?= sprite($f['sprite']) ?><span><?= e($f['name']) ?></span>
          </button>
          <?php $n++; endforeach; ?>
        </div>
      </div>

      <div class="brix-inv__panel brix-on-white">
        <?php foreach ($features as $key => $f): ?>
        <div class="brix-item" role="tabpanel" id="item-<?= e($key) ?>" aria-labelledby="slot-<?= e($key) ?>" data-item="<?= e($key) ?>"<?= $key === $first ? '' : ' hidden' ?>>
          <div class="brix-item__top">
            <span class="brix-item__art brix-on-black"><?= sprite($f['sprite']) ?></span>
            <div>
              <h3 class="brix-item__name"><?= e($f['name']) ?></h3>
              <?php if (!empty($f['chip'])): ?><span class="brix-chip"><?= e($f['chip']) ?></span><?php endif; ?>
            </div>
          </div>
          <p class="brix-item__desc"><?= e($f['desc']) ?></p>
          <div class="brix-item__demo"><?= partial('mini', ['key' => $key]) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <p class="brix-inv-sec__more" data-reveal><a class="brix-link" href="/features">See every feature in detail <?= icon('arrow-right') ?></a></p>
  </div>
</section>
