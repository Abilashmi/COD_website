<?php
$features = content('features');
$faqs = content('faqs');
$why = content('why');
$what = content('what');
// Original FAQ answers that belong to each feature (by index in content('faqs')).
$related = ['otp' => [1, 2], 'fees' => [3], 'prepaid' => [4], 'products' => [5], 'buttons' => [6], 'shipping' => [7], 'analytics' => [8], 'protection' => [9, 10], 'popup' => [0]];
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
$total = count($features);
// Empty pixel rows under a sprite, so it can stand on the platform instead of floating.
$foot = static fn (string $s) => count($rows = sprite_rows($s)) - 1 - max(array_keys(array_filter($rows, static fn ($r) => trim($r, '.') !== '')));
?>
<section class="brix-stage brix-on-black">
  <div class="brix-container brix-stage__in">
    <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Features</span></nav>
    <h1 class="brix-h1">Every COD feature, explained.</h1>
    <p class="brix-lead"><?= e($what['body']) ?></p>
    <div class="brix-stage__actions">
      <a class="brix-btn brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
      <a class="brix-btn brix-btn--ghost brix-btn--lg" href="/pricing"><span>See pricing</span></a>
    </div>
  </div>
  <?= partial('scene', ['scene' => 'features']) ?>
</section>

<section class="brix-section brix-section--tight" aria-labelledby="brix-pick-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split" data-reveal>
      <h2 class="brix-h2" id="brix-pick-title">Pick a feature</h2>
      <p class="brix-lead">Jump to any of the <?= $total ?>. Try its demo and it is added to your collection: <b class="brix-count"><span data-level-count>0</span> of <?= $total ?></b></p>
    </div>
    <ol class="brix-picks">
      <?php $n = 0; foreach ($features as $key => $f): $n++; ?>
      <li data-reveal><a class="brix-pick" href="#feature-<?= e($key) ?>" data-level-pick="<?= e($key) ?>">
        <span class="brix-pick__num"><?= $n ?></span><?= sprite($f['sprite']) ?><span class="brix-pick__name"><?= e($f['name']) ?></span>
      </a></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="brix-section brix-section--tight brix-why" aria-labelledby="brix-why-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-why-title" data-reveal>Why Do You Need a COD App?</h2>
      <div class="brix-why__paras" data-reveal><?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div>
    </div>
    <ol class="brix-strip" data-reveal>
      <?php foreach ($why['cards'] as $i => $c): ?>
      <li class="brix-strip__panel<?= $i === 1 ? ' brix-on-black' : '' ?>">
        <div class="brix-strip__art"><?= sprite($c['sprite']) ?></div>
        <h3 class="brix-h3"><?= e($c['title']) ?></h3>
        <p><?= e($c['body']) ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="brix-section brix-levels" aria-label="All features">
  <div class="brix-container">
    <?php $n = 0; foreach ($features as $key => $f): $n++; ?>
    <article class="brix-level brix-brick<?= $n % 2 === 0 ? ' brix-level--flip brix-on-black' : '' ?>" id="feature-<?= e($key) ?>" data-level="<?= e($key) ?>" data-reveal>
      <div class="brix-level__on" style="--f:<?= $foot($f['sprite']) ?>"><?= sprite($f['sprite']) ?></div>
      <div class="brix-level__copy">
        <div class="brix-level__head">
          <span class="brix-level__num" aria-hidden="true"><?= $n ?></span>
          <h2 class="brix-level__name"><?= e($f['name']) ?></h2>
        </div>
        <?php if (!empty($f['alias']) || !empty($f['chip'])): ?>
        <p class="brix-level__tags">
          <?php if (!empty($f['alias'])): ?><span class="brix-chip"><?= e($f['alias']) ?></span><?php endif; ?>
          <?php if (!empty($f['chip'])): ?><span class="brix-chip"><?= e($f['chip']) ?></span><?php endif; ?>
        </p>
        <?php endif; ?>
        <p class="brix-level__desc"><?= e($f['desc']) ?></p>
        <ul class="brix-level__points">
          <?php foreach ($f['points'] as $pt): ?><li><?= sprite('tick') ?><span><?= e($pt) ?></span></li><?php endforeach; ?>
        </ul>
        <?php if (!empty($related[$key])): ?>
        <div class="brix-bubble">
          <?= sprite('brick', 'brix-bubble__who') ?>
          <div class="brix-bubble__text">
            <?php foreach ($related[$key] as $qi): ?><div><h3><?= e($faqs[$qi]['q']) ?></h3><p><?= e($faqs[$qi]['a']) ?></p></div><?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <div class="brix-level__demo" data-level-demo>
        <p class="brix-level__hint"><span>Try it. Sample data.</span><b data-level-state hidden><?= sprite('tick') ?> Collected</b></p>
        <?= partial('mini', ['key' => $key]) ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="brix-section brix-section--tight" aria-labelledby="brix-pwho-title">
  <div class="brix-container">
    <h2 class="brix-h2 brix-menu__title" id="brix-pwho-title" data-reveal>Who Is BRIX COD For?</h2>
    <ul class="brix-menu">
      <?php foreach (content('who') as $w): ?>
      <li data-reveal>
        <?= sprite($w['sprite']) ?>
        <h3 class="brix-menu__name"><?= e($w['title']) ?></h3>
        <p><?= e($w['body']) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= partial('cta') ?>
