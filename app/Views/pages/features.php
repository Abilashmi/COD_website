<?php
$features = content('features');
$groups = content('feature_groups');
$faqs = content('faqs');
$why = content('why');
$what = content('what');
// Original FAQ answers that belong to each feature (by index in content('faqs')).
$related = ['otp' => [1, 2], 'fees' => [3], 'prepaid' => [4], 'products' => [5], 'buttons' => [6], 'shipping' => [7], 'analytics' => [8], 'protection' => [9, 10], 'popup' => [0]];
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-head brix-on-black">
  <div class="brix-container brix-head__in">
    <div class="brix-head__copy">
      <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Features</span></nav>
      <h1 class="brix-h1">Every COD feature, explained.</h1>
      <p class="brix-lead"><?= e($what['body']) ?></p>
      <div class="brix-head__actions">
        <a class="brix-btn brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
        <a class="brix-btn brix-btn--ghost brix-btn--lg" href="/pricing"><span>See pricing</span></a>
      </div>
    </div>
    <div class="brix-head__art brix-head__art--parcel"><?= partial('parcel') ?></div>
  </div>
</section>

<section class="brix-section brix-section--tight" aria-labelledby="brix-why-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-why-title" data-reveal>Why Do You Need a COD App?</h2>
      <div class="brix-why__paras" data-reveal><?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div>
    </div>
    <ul class="brix-why">
      <?php foreach ($why['cards'] as $c): ?>
      <li data-reveal>
        <?= icon($c['icon']) ?>
        <h3 class="brix-h3"><?= e($c['title']) ?></h3>
        <p><?= e($c['body']) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="brix-section brix-section--tight brix-all" aria-label="All features">
  <div class="brix-container brix-all__in">
    <nav class="brix-all__nav" aria-label="Jump to a feature" data-toc>
      <?php foreach ($groups as $group => $keys): ?>
      <p><?= e($group) ?></p>
      <ul><?php foreach ($keys as $key): ?><li><a href="#feature-<?= e($key) ?>"><?= e($features[$key]['name']) ?></a></li><?php endforeach; ?></ul>
      <?php endforeach; ?>
    </nav>
    <div class="brix-all__list">
      <?php foreach ($groups as $keys): foreach ($keys as $key): $f = $features[$key]; ?>
      <article class="brix-fx" id="feature-<?= e($key) ?>">
        <div class="brix-fx__copy">
          <h2 class="brix-fx__name"><?= icon($f['icon']) ?><span><?= e($f['name']) ?></span></h2>
          <p class="brix-fx__desc"><?= e($f['desc']) ?></p>
          <?php if (!empty($f['alias']) || !empty($f['chip'])): ?>
          <p class="brix-fx__tags"><?php foreach (array_filter([$f['alias'] ?? '', $f['chip'] ?? '']) as $tag): ?><span class="brix-chip"><?= e($tag) ?></span><?php endforeach; ?></p>
          <?php endif; ?>
          <ul class="brix-fx__points">
            <?php foreach ($f['points'] as $pt): ?><li><?= icon('check') ?><span><?= e($pt) ?></span></li><?php endforeach; ?>
          </ul>
        </div>
        <div class="brix-fx__demo brix-on-black">
          <p class="brix-fx__hint">Try it. Sample data.</p>
          <?= partial('mini', ['key' => $key]) ?>
        </div>
        <?php if (!empty($related[$key])): ?>
        <div class="brix-fx__qa">
          <?php foreach ($related[$key] as $qi): ?><div><h3><?= e($faqs[$qi]['q']) ?></h3><p><?= e($faqs[$qi]['a']) ?></p></div><?php endforeach; ?>
        </div>
        <?php endif; ?>
      </article>
      <?php endforeach; endforeach; ?>
    </div>
  </div>
</section>

<section class="brix-section brix-section--tight brix-for" aria-labelledby="brix-pwho-title">
  <div class="brix-container">
    <h2 class="brix-h2" id="brix-pwho-title" data-reveal>Who Is BRIX COD For?</h2>
    <ul class="brix-why">
      <?php foreach (content('who') as $w): ?>
      <li data-reveal>
        <?= icon($w['icon']) ?>
        <h3 class="brix-h3"><?= e($w['title']) ?></h3>
        <p><?= e($w['body']) ?></p>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?= partial('cta') ?>
