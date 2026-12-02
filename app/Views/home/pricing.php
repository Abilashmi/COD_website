<?php /** @var array $plans */ ?>
<section class="brix-section brix-section--wash brix-pricing-sec" id="pricing" aria-labelledby="brix-pricing-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>07</b> Pricing</p>
        <h2 class="brix-h2" id="brix-pricing-title">Pay for your COD volume. <span class="brix-grad">Get every feature.</span></h2>
      </div>
      <div data-reveal>
        <p class="brix-lead">Slide to your monthly COD orders and we will point to the plan that covers you.</p>
        <a class="brix-link" href="/pricing">Compare plans in detail <?= icon('arrow-right') ?></a>
      </div>
    </div>
    <?= partial('pricing', ['plans' => $plans, 'uid' => 'home-pricing']) ?>
  </div>
</section>
