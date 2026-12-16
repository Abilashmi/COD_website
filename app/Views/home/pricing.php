<?php /** @var array $plans */ ?>
<section class="brix-section brix-pricing-sec" id="pricing" aria-labelledby="brix-pricing-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-pricing-title" data-reveal>Unlimited COD orders. Every feature. Every plan.</h2>
      <div data-reveal>
        <p class="brix-lead">Plans differ by monthly price and transaction fee only. Start free and move up when you need a lower fee.</p>
        <a class="brix-link" href="/pricing">Compare plans in detail <?= icon('arrow-right') ?></a>
      </div>
    </div>
    <?= partial('pricing', ['plans' => $plans, 'uid' => 'home-pricing']) ?>
  </div>
</section>
