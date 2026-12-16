<?php
use App\Models\Plan;

/** @var array $plans */
$trial = (int) setting('trial_days', '0');
$hasAnnual = Plan::hasAnnual($plans);
$faqs = [];
foreach (content('pricing_faqs') as $f) {
    if (($f['needs'] ?? '') === 'annual' && !$hasAnnual) continue;
    $faqs[] = $f;
}
?>
<section class="brix-stage brix-on-black">
  <div class="brix-container brix-stage__in">
    <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Pricing</span></nav>
    <h1 class="brix-h1">Simple plans for every COD order.</h1>
    <p class="brix-lead">Every plan includes all features and unlimited COD orders. Choose a monthly price and transaction fee that works for your store.<?= $trial > 0 ? ' Paid plans come with a ' . $trial . '-day free trial.' : '' ?></p>
  </div>
  <?= partial('scene', ['scene' => 'pricing']) ?>
</section>

<section class="brix-section brix-section--tight brix-pricing-page">
  <div class="brix-container">
    <?= partial('pricing', ['plans' => $plans]) ?>
  </div>
</section>

<section class="brix-section brix-section--tight brix-compare" aria-labelledby="brix-compare-title">
  <div class="brix-container">
    <h2 class="brix-h2 brix-compare__title" id="brix-compare-title" data-reveal>Compare plans</h2>
    <div class="brix-brick" data-reveal>
    <div class="brix-table-wrap" tabindex="0" role="region" aria-label="Plan comparison table">
      <table class="brix-table">
        <thead>
          <tr><th scope="col">Plan</th><?php foreach ($plans as $p): ?><th scope="col"><?= e($p['name']) ?></th><?php endforeach; ?></tr>
        </thead>
        <tbody>
          <tr><th scope="row">Monthly price</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? 'Free' : e(money($p['monthly_price'])) ?></td><?php endforeach; ?></tr>
          <?php if ($hasAnnual): ?>
          <tr><th scope="row">Yearly price</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? 'Free' : ($p['annual_price'] !== null ? e(money($p['annual_price'])) : '—') ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <tr><th scope="row">COD order limit</th><?php foreach ($plans as $p): ?><td>Unlimited</td><?php endforeach; ?></tr>
          <?php if ($plans && $plans[0]['transaction_fee_percent'] !== null): ?>
          <tr><th scope="row">COD transaction fee</th><?php foreach ($plans as $p): ?><td><?= e(rtrim(rtrim(number_format($p['transaction_fee_percent'], 2, '.', ''), '0'), '.')) ?>%</td><?php endforeach; ?></tr>
          <?php endif; ?>
          <?php if ($trial > 0): ?>
          <tr><th scope="row">Free trial</th><?php foreach ($plans as $p): ?><td><?= $p['is_free'] ? '—' : $trial . ' days' ?></td><?php endforeach; ?></tr>
          <?php endif; ?>
          <?php foreach (content('features') as $f): ?>
          <tr><th scope="row"><?= e($f['name']) ?></th><?php foreach ($plans as $p): ?><td><span class="brix-yes" role="img" aria-label="Included"><?= sprite('tick') ?></span></td><?php endforeach; ?></tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    </div>
  </div>
</section>

<?php if ($faqs): ?>
<section class="brix-section brix-section--tight brix-pfaq" aria-labelledby="brix-pfaq-title">
  <div class="brix-container brix-narrow">
    <div class="brix-section-head brix-section-head--center" data-reveal>
      <h2 class="brix-h2" id="brix-pfaq-title">Pricing questions</h2>
    </div>
    <?= partial('faq', ['faqs' => $faqs, 'id' => 'pricing-faq']) ?>
  </div>
</section>
<?php endif; ?>

<?= partial('cta') ?>
