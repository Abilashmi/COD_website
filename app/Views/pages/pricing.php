<?php
use App\Models\Plan;

/** @var array $plans */
$trial = (int) setting('trial_days', '0');
$free = array_values(array_filter($plans, static fn ($p) => $p['is_free']))[0] ?? null;
$hasAnnual = Plan::hasAnnual($plans);
$faqs = [];
foreach (content('pricing_faqs') as $f) {
    if (($f['needs'] ?? '') === 'free' && !$free) continue;
    if (($f['needs'] ?? '') === 'annual' && !$hasAnnual) continue;
    if ($free) $f['a'] = str_replace('{free_limit}', number_format((int) $free['order_limit']), $f['a']);
    $faqs[] = $f;
}
?>
<section class="brix-page-hero brix-page-hero--pricing">
  <div class="brix-page-hero__bg" aria-hidden="true"></div>
  <div class="brix-container">
    <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Pricing</span></nav>
    <p class="brix-eyebrow">Pricing</p>
    <h1 class="brix-h1">Plans for every <span class="brix-grad">COD order volume.</span></h1>
    <p class="brix-lead">Every plan has every COD feature. Pick the plan that covers how many COD orders you get a month<?= $free ? ', or start on the Free plan' : '' ?>.<?= $trial > 0 ? ' Paid plans come with a ' . $trial . '-day free trial.' : '' ?></p>
  </div>
</section>

<section class="brix-section brix-section--tight brix-pricing-page">
  <div class="brix-container">
    <?= partial('pricing', ['plans' => $plans, 'uid' => 'page-pricing']) ?>
  </div>
</section>

<section class="brix-section brix-section--wash brix-section--tight" aria-labelledby="brix-compare-title">
  <div class="brix-container">
    <div class="brix-section-head" data-reveal>
      <p class="brix-eyebrow">Compare</p>
      <h2 class="brix-h2" id="brix-compare-title">Compare plans</h2>
    </div>
    <div class="brix-table-wrap" data-reveal tabindex="0" role="region" aria-label="Plan comparison table">
      <table class="brix-table">
        <thead>
          <tr><th scope="col">Plan</th><?php foreach ($plans as $p): ?><th scope="col"><?= e($p['name']) ?></th><?php endforeach; ?></tr>
        </thead>
        <tbody>
          <tr><th scope="row">Monthly price</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? 'Free' : e(money($p['monthly_price'])) ?></td><?php endforeach; ?></tr>
          <?php if ($hasAnnual): ?>
          <tr><th scope="row">Yearly price</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? 'Free' : ($p['annual_price'] !== null ? e(money($p['annual_price'])) : '—') ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <tr><th scope="row">COD orders a month</th><?php foreach ($plans as $p): ?><td><?= $p['order_limit'] === null ? 'No limit' : 'Up to ' . number_format($p['order_limit']) ?></td><?php endforeach; ?></tr>
          <?php if ($trial > 0): ?>
          <tr><th scope="row">Free trial</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? '—' : $trial . ' days' ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <?php foreach (content('features') as $f): ?>
          <tr><th scope="row"><?= e($f['name']) ?></th><?php foreach ($plans as $p): ?><td><span class="brix-yes" aria-label="Included"><?= icon('check') ?></span></td><?php endforeach; ?></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php if ($faqs): ?>
<section class="brix-section brix-section--tight" aria-labelledby="brix-pfaq-title">
  <div class="brix-container brix-narrow">
    <div class="brix-section-head brix-section-head--center" data-reveal>
      <p class="brix-eyebrow">Questions</p>
      <h2 class="brix-h2" id="brix-pfaq-title">Pricing questions</h2>
    </div>
    <?= partial('faq', ['faqs' => $faqs, 'id' => 'pricing-faq']) ?>
  </div>
</section>
<?php endif; ?>

<?= partial('cta') ?>
