<?php
use App\Models\Plan;

/**
 * Prices and transaction fees come from pricing_plans.
 * @var array $plans
 */
if (!$plans) {
    echo '<p class="brix-note">Plans are being updated. <a href="/contact?topic=pricing">Ask us about pricing</a>.</p>';
    return;
}
$hasAnnual = Plan::hasAnnual($plans);
$paid = array_filter($plans, static fn ($p) => !$p['is_free'] && $p['annual_price'] !== null);
$tenX = $paid && count(array_filter($paid, static fn ($p) => abs($p['annual_price'] - $p['monthly_price'] * 10) < 0.01)) === count($paid);
$maxPct = 0;
foreach ($paid as $p) {
    $maxPct = max($maxPct, (int) floor(($p['annual_saving'] / ($p['monthly_price'] * 12)) * 100));
}
$annualLabel = $tenX ? '2 months free' : ($maxPct > 0 ? 'Save up to ' . $maxPct . '%' : '');
$trial = (int) setting('trial_days', '0');
$count = count($plans);
$cols = $count <= 5 ? $count : 4;
$gap = ($cols - $count % $cols) % $cols; // free places after the last plan
?>
<div class="brix-pricing" data-brix-pricing data-billing="monthly">
  <div class="brix-pricing__controls" data-reveal>
    <?php if ($hasAnnual): ?>
    <div class="brix-billing" role="radiogroup" aria-label="Billing period">
      <button type="button" role="radio" aria-checked="true" data-billing-set="monthly">Monthly</button>
      <button type="button" role="radio" aria-checked="false" data-billing-set="annual">Yearly<?php if ($annualLabel): ?> <em><?= e($annualLabel) ?></em><?php endif; ?></button>
      <span class="brix-billing__thumb" aria-hidden="true"></span>
    </div>
    <?php endif; ?>
  </div>

  <div class="brix-plans<?= $count % 2 ? ' is-odd' : '' ?>" style="--cols:<?= $cols ?>">
    <?php foreach ($plans as $i => $p):
        $hasYear = !$p['is_free'] && $p['annual_price'] !== null;
        $fee = $p['transaction_fee_percent'] === null ? null : rtrim(rtrim(number_format($p['transaction_fee_percent'], 2, '.', ''), '0'), '.');
    ?>
    <article class="brix-plan<?= $p['is_free'] ? ' brix-plan--free' : '' ?>" style="--i:<?= $i ?>">
      <header class="brix-plan__head">
        <h3 class="brix-plan__name"><?= e($p['name']) ?></h3>
        <?php if ($p['tagline'] !== ''): ?><p class="brix-plan__tag"><?= e($p['tagline']) ?></p><?php endif; ?>
      </header>
      <div class="brix-plan__price">
        <?php if ($p['is_free']): ?>
          <b><?= e(money(0)) ?></b><span>Free</span>
        <?php else: ?>
          <span class="brix-plan__amount" data-period="monthly"><b><?= e(money($p['monthly_price'])) ?></b><span>/ month</span></span>
          <?php if ($hasYear): ?>
          <span class="brix-plan__amount" data-period="annual"><b><?= e(money($p['annual_price'])) ?></b><span>/ year</span></span>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <p class="brix-plan__sub">
        <?php if ($p['is_free']): ?>Every COD feature
        <?php elseif ($hasYear): ?><span data-period="monthly">or <?= e(money($p['annual_price'])) ?> a year</span><span data-period="annual">Save <?= e(money($p['annual_saving'])) ?> a year</span>
        <?php else: ?>Billed monthly<?php endif; ?>
      </p>
      <?php if ($fee !== null): ?><p class="brix-plan__fee"><span>COD transaction fee</span><strong><?= e($fee) ?>%</strong></p><?php endif; ?>
      <p class="brix-plan__orders"><?= icon('package') ?> Unlimited COD orders</p>
      <ul class="brix-plan__list">
        <li><?= icon('check') ?> Every COD feature</li>
        <li><?= icon('check') ?> OTP for +91 numbers</li>
        <?php if (!$p['is_free'] && $trial > 0): ?><li><?= icon('check') ?> <?= $trial ?>-day free trial</li><?php endif; ?>
      </ul>
      <a class="brix-btn brix-btn--ghost brix-plan__cta" href="<?= e(plan_cta_url($p['plan_key'])) ?>"<?= install_is_external() ? ' target="_blank" rel="noopener"' : '' ?>>
        <span><?= $p['is_free'] ? 'Install Free' : 'Choose ' . e($p['name']) ?></span><?= icon('arrow-right', 'brix-btn__arrow') ?>
      </a>
    </article>
    <?php endforeach; ?>
    <aside class="brix-plans-incl<?= $gap ? ' brix-plans-incl--cell' : '' ?>" aria-label="Included in every plan">
      <h3>Every plan includes</h3>
      <ul>
        <?php foreach (content('features') as $f): ?><li><?= icon('check') ?> <?= e($f['name']) ?></li><?php endforeach; ?>
      </ul>
      <a href="/features">See every feature <?= icon('arrow-right') ?></a>
    </aside>
  </div>
  <p class="brix-pricing__note"><?= icon('tag') ?> <?= e(setting('pricing_note')) ?></p>
</div>
