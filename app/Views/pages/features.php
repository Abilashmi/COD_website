<?php
$features = content('features');
$faqs = content('faqs');
$why = content('why');
$what = content('what');
// Original FAQ answers that belong to each feature (by index in content('faqs')).
$related = ['otp' => [1, 2], 'fees' => [3], 'prepaid' => [4], 'products' => [5], 'buttons' => [6], 'shipping' => [7], 'analytics' => [8], 'protection' => [9, 10], 'popup' => [0]];
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<section class="brix-page-hero brix-page-hero--features">
  <div class="brix-page-hero__bg" aria-hidden="true"></div>
  <div class="brix-container">
    <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Features</span></nav>
    <p class="brix-eyebrow">Features</p>
    <h1 class="brix-h1">Every COD feature, <span class="brix-grad">explained.</span></h1>
    <p class="brix-lead"><?= e($what['body']) ?></p>
    <div class="brix-page-hero__actions">
      <a class="brix-btn brix-btn--primary brix-btn--lg" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
      <a class="brix-btn brix-btn--ghost brix-btn--lg" href="/pricing"><span>See pricing</span></a>
    </div>
    <ul class="brix-jump" aria-label="Jump to a feature">
      <?php $n = 0; foreach ($features as $key => $f): $n++; ?>
      <li><a href="#feature-<?= e($key) ?>"><span><?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span><?= e($f['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<section class="brix-section brix-section--tight brix-why">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow">Why</p>
        <h2 class="brix-h2">Why Do You Need a COD App?</h2>
      </div>
      <div class="brix-why__paras" data-reveal><?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div>
    </div>
    <div class="brix-why__grid">
      <?php foreach ($why['cards'] as $i => $c): ?>
      <article class="brix-why__card" data-reveal>
        <span class="brix-why__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="brix-why__icon"><?= icon($c['icon']) ?></span>
        <h3 class="brix-h3"><?= e($c['title']) ?></h3>
        <p><?= e($c['body']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="brix-section brix-section--wash brix-flist" aria-label="All features">
  <div class="brix-container">
    <?php $n = 0; foreach ($features as $key => $f): $n++; ?>
    <article class="brix-frow<?= $n % 2 === 0 ? ' brix-frow--flip' : '' ?>" id="feature-<?= e($key) ?>">
      <div class="brix-frow__copy" data-reveal>
        <p class="brix-frow__num"><span><?= str_pad((string) $n, 2, '0', STR_PAD_LEFT) ?></span> / 12</p>
        <div class="brix-frow__title">
          <span class="brix-frow__icon"><?= icon($f['icon']) ?></span>
          <h2 class="brix-h3"><?= e($f['name']) ?></h2>
        </div>
        <?php if (!empty($f['alias']) || !empty($f['chip'])): ?>
        <p class="brix-frow__tags">
          <?php if (!empty($f['alias'])): ?><span class="brix-chip brix-chip--soft"><?= e($f['alias']) ?></span><?php endif; ?>
          <?php if (!empty($f['chip'])): ?><span class="brix-chip"><?= e($f['chip']) ?></span><?php endif; ?>
        </p>
        <?php endif; ?>
        <p class="brix-frow__desc"><?= e($f['desc']) ?></p>
        <ul class="brix-frow__points">
          <?php foreach ($f['points'] as $pt): ?><li><?= icon('check') ?> <?= e($pt) ?></li><?php endforeach; ?>
        </ul>
        <?php foreach ($related[$key] ?? [] as $qi): ?>
        <div class="brix-frow__qa"><b><?= e($faqs[$qi]['q']) ?></b><p><?= e($faqs[$qi]['a']) ?></p></div>
        <?php endforeach; ?>
      </div>
      <div class="brix-frow__demo<?= in_array($key, ['otp', 'protection'], true) ? ' brix-frow__demo--dark' : '' ?>" data-reveal>
        <span class="brix-frow__badge"><?= icon('cursor') ?> Try it · sample data</span>
        <?= partial('mini', ['key' => $key]) ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="brix-section brix-section--tight brix-pwho" aria-labelledby="brix-pwho-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--center" data-reveal>
      <p class="brix-eyebrow">Who</p>
      <h2 class="brix-h2" id="brix-pwho-title">Who Is BRIX COD For?</h2>
    </div>
    <div class="brix-pwho__grid">
      <?php foreach (content('who') as $w): ?>
      <article class="brix-pwho__card" data-reveal>
        <span class="brix-pwho__icon"><?= icon($w['icon']) ?></span>
        <h3 class="brix-h3"><?= e($w['title']) ?></h3>
        <p><?= e($w['body']) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= partial('cta') ?>
