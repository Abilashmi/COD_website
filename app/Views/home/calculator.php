<?php
/** @var array $plans */
$planData = array_map(static fn ($p) => ['name' => $p['name'], 'limit' => $p['order_limit']], $plans);
$fields = [
    ['orders', 'Monthly COD orders', 50, 20000, 50, 1000, ''],
    ['aov', 'Average order value', 100, 10000, 50, 1200, 'money'],
    ['fake', 'Estimated fake orders', 0, 40, 0.5, 8, '%'],
    ['rto', 'Estimated RTO (returned parcels)', 0, 60, 0.5, 20, '%'],
];
?>
<section class="brix-section brix-calc-sec" id="calculator" aria-labelledby="brix-calc-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>06</b> COD calculator</p>
        <h2 class="brix-h2" id="brix-calc-title">What could fake orders and RTO be <span class="brix-grad">costing you?</span></h2>
      </div>
      <p class="brix-lead" data-reveal>Enter your own numbers. Results update as you type. They are illustrative estimates from your inputs, not a promise of savings and not BRIX COD performance data.</p>
    </div>

    <div class="brix-calc" data-calc data-plans="<?= e(json_encode($planData)) ?>" data-reveal>
      <form class="brix-calc__inputs" novalidate data-calc-form>
        <div class="brix-calc__top">
          <p class="brix-calc__h">Your store</p>
          <div class="brix-seg" role="radiogroup" aria-label="Currency">
            <button type="button" role="radio" aria-checked="true" data-currency="INR">₹ INR</button>
            <button type="button" role="radio" aria-checked="false" data-currency="USD">$ USD</button>
          </div>
        </div>
        <?php foreach ($fields as [$key, $label, $min, $max, $step, $val, $unit]): ?>
        <div class="brix-calc__field">
          <div class="brix-calc__row">
            <label for="calc-<?= $key ?>"><?= e($label) ?></label>
            <span class="brix-calc__num">
              <?php if ($unit === 'money'): ?><span class="brix-calc__unit" data-cur-sym>₹</span><?php endif; ?>
              <input type="number" id="calc-<?= $key ?>" inputmode="decimal" min="<?= $min ?>" max="<?= $max ?>" step="<?= $step ?>" value="<?= $val ?>" data-calc-num="<?= $key ?>">
              <?php if ($unit === '%'): ?><span class="brix-calc__unit">%</span><?php endif; ?>
            </span>
          </div>
          <input type="range" class="brix-range" min="<?= $min ?>" max="<?= $max ?>" step="<?= $step ?>" value="<?= $val ?>" data-calc-range="<?= $key ?>" aria-label="<?= e($label) ?>">
        </div>
        <?php endforeach; ?>
      </form>

      <div class="brix-calc__results">
        <p class="brix-calc__badge"><?= icon('sparkles') ?> Illustrative estimate · per month</p>
        <div class="brix-calc__outs" aria-live="polite">
          <div class="brix-calc__out"><small>Estimated fake orders</small><b data-out="fake">80</b></div>
          <div class="brix-calc__out"><small>Potentially affected orders</small><b data-out="affected">280</b></div>
          <div class="brix-calc__out brix-calc__out--big"><small>Estimated revenue at risk</small><b data-out="risk">₹3,36,000</b><span data-out="year">≈ ₹40,32,000 a year at these numbers</span></div>
        </div>
        <div class="brix-calc__bar" aria-hidden="true">
          <i class="brix-calc__seg brix-calc__seg--ok" data-seg="ok"></i><i class="brix-calc__seg brix-calc__seg--rto" data-seg="rto"></i><i class="brix-calc__seg brix-calc__seg--fake" data-seg="fake"></i>
        </div>
        <ul class="brix-calc__legend">
          <li><i class="brix-calc__dot brix-calc__dot--ok"></i>Other orders <b data-out="okpct">72%</b></li>
          <li><i class="brix-calc__dot brix-calc__dot--rto"></i>RTO <b data-out="rtopct">20%</b></li>
          <li><i class="brix-calc__dot brix-calc__dot--fake"></i>Fake <b data-out="fakepct">8%</b></li>
        </ul>
        <p class="brix-calc__plan" data-out="plan"></p>
        <details class="brix-calc__how">
          <summary>How these numbers are calculated</summary>
          <ul>
            <li><b>Estimated fake orders</b> = monthly COD orders × fake order %</li>
            <li><b>Potentially affected orders</b> = fake orders + (monthly COD orders × RTO %). An upper estimate: the two groups can overlap.</li>
            <li><b>Estimated revenue at risk</b> = potentially affected orders × average order value</li>
          </ul>
        </details>
        <p class="brix-calc__disclaimer">These figures only restate the numbers you entered. They are not guaranteed savings, and they are not measured BRIX COD results. OTP and prepaid discounts can help; results depend on your products, prices and shoppers.</p>
      </div>
    </div>
  </div>
</section>
