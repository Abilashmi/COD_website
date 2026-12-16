<?php
$features = content('features');
$open = 'popup';
?>
<section class="brix-section brix-feat brix-on-black" id="product" aria-labelledby="brix-feat-title">
  <span id="features"></span>
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-feat-title" data-reveal>Everything a COD order needs, in one app.</h2>
      <div data-reveal>
        <p class="brix-lead">Twelve features, and every plan includes all of them. Pick one and try it: each is a small working demo with sample data.</p>
      </div>
    </div>

    <div class="brix-explore" data-explore>
      <?php foreach (content('feature_groups') as $group => $keys): ?>
      <p class="brix-explore__group"><?= e($group) ?></p>
      <?php foreach ($keys as $key): $f = $features[$key]; ?>
      <h3 class="brix-explore__q"><button type="button" id="fx-<?= e($key) ?>" aria-expanded="<?= $key === $open ? 'true' : 'false' ?>" aria-controls="fp-<?= e($key) ?>" data-explore-btn="<?= e($key) ?>"><?= icon($f['icon']) ?><span><?= e($f['name']) ?></span><?= icon('arrow-right', 'brix-explore__go') ?></button></h3>
      <div class="brix-explore__panel brix-on-white" id="fp-<?= e($key) ?>" role="region" aria-labelledby="fx-<?= e($key) ?>" data-explore-panel="<?= e($key) ?>"<?= $key === $open ? '' : ' hidden' ?>>
        <div class="brix-explore__copy">
          <p class="brix-h3 brix-explore__name"><?= e($f['name']) ?></p>
          <p><?= e($f['desc']) ?></p>
          <?php if (!empty($f['chip'])): ?><span class="brix-chip"><?= e($f['chip']) ?></span><?php endif; ?>
        </div>
        <div class="brix-explore__demo"><?= partial('mini', ['key' => $key]) ?></div>
        <a class="brix-link" href="/features#feature-<?= e($key) ?>">More about this feature <?= icon('arrow-right') ?></a>
      </div>
      <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
