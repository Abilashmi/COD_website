<?php
use App\Models\Plan;

/**
 * Plan finder + plan rail. Prices, limits and yearly options come from
 * pricing_plans (Admin > Pricing). No plan is labelled "popular": the source
 * pricing does not mark one. The finder highlights the plan that fits the
 * visitor's own order volume instead.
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
$steps = [10, 25, 50, 100, 250, 400, 500, 750, 1000, 1500, 2000, 3000, 5000, 7500, 10000, 15000, 25000];
$startIdx = array_search(500, $steps, true);
$uid = $uid ?? 'pricing';
?>
<div class="brix-pricing" data-brix-pricing data-billing="monthly">
  <div class="brix-pricing__controls" data-reveal>
    <div class="brix-finder">
      <div class="brix-finder__top">
        <label for="<?= e($uid) ?>-orders">How many COD orders do you get a month?</label>
        <output for="<?= e($uid) ?>-orders" class="brix-finder__value"><b data-finder-out>500</b> <span>COD orders</span></output>
      </div>
      <input id="<?= e($uid) ?>-orders" class="brix-range brix-range--lg" type="range" min="0" max="<?= count($steps) - 1 ?>" step="1" value="<?= (int) $startIdx ?>" data-finder data-steps="<?= e(json_encode($steps)) ?>" aria-describedby="<?= e($uid) ?>-fit">
      <p class="brix-finder__fit" id="<?= e($uid) ?>-fit" aria-live="polite" data-finder-fit>The <b>Starter</b> plan covers you.</p>
    </div>
    <?php if ($hasAnnual): ?>
    <div class="brix-billing" role="radiogroup" aria-label="Billing period">
      <button type="button" role="radio" aria-checked="true" data-billing-set="monthly">Monthly</button>
      <button type="button" role="radio" aria-checked="false" data-billing-set="annual">Yearly<?php if ($annualLabel): ?> <em><?= e($annualLabel) ?></em><?php endif; ?></button>
      <span class="brix-billing__thumb" aria-hidden="true"></span>
    </div>
    <?php endif; ?>
  </div>

  <div class="brix-plans" data-plans>
    <?php foreach ($plans as $i => $p):
        $limit = $p['order_limit'];
        $ordersText = $limit === null ? 'No COD order limit' : 'Up to ' . number_format($limit) . ' COD orders a month';
        $hasYear = !$p['is_free'] && $p['annual_price'] !== null;
    ?>
    <article class="brix-plan<?= $p['is_free'] ? ' brix-plan--free' : '' ?>" data-plan data-key="<?= e($p['plan_key']) ?>" data-name="<?= e($p['name']) ?>" data-limit="<?= $limit === null ? '' : (int) $limit ?>" style="--i:<?= $i ?>">
      <span class="brix-plan__fit" aria-hidden="true"><?= icon('target') ?> Fits your volume</span>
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
      <p class="brix-plan__orders"><?= icon('package') ?> <?= e($ordersText) ?></p>
      <ul class="brix-plan__list">
        <li><?= icon('check') ?> Every COD feature</li>
        <li><?= icon('check') ?> OTP for +91 numbers</li>
        <?php if (!$p['is_free'] && $trial > 0): ?><li><?= icon('check') ?> <?= $trial ?>-day free trial</li><?php endif; ?>
      </ul>
      <a class="brix-btn <?= $p['is_free'] ? 'brix-btn--ghost' : 'brix-btn--primary' ?> brix-plan__cta" href="<?= e(plan_cta_url($p['plan_key'])) ?>"<?= install_is_external() ? ' target="_blank" rel="noopener"' : '' ?>>
        <span><?= $p['is_free'] ? 'Install Free' : 'Choose ' . e($p['name']) ?></span><?= icon('arrow-right', 'brix-btn__arrow') ?>
      </a>
    </article>
    <?php endforeach; ?>
    <aside class="brix-plans-incl" aria-label="Included in every plan">
      <h3>Every plan includes</h3>
      <ul>
        <?php foreach (content('features') as $f): ?><li><?= icon('check') ?> <?= e($f['name']) ?></li><?php endforeach; ?>
      </ul>
      <a href="/features">See every feature <?= icon('arrow-right') ?></a>
    </aside>
  </div>
  <p class="brix-pricing__note"><?= icon('sparkles') ?> <?= e(setting('pricing_note')) ?></p>
</div>
