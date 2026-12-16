<section class="brix-section brix-faq-sec" id="faq" aria-labelledby="brix-faq-title">
  <div class="brix-container brix-faq-sec__inner">
    <div class="brix-faq-sec__side" data-reveal>
      <h2 class="brix-h2" id="brix-faq-title">Common Questions</h2>
      <p class="brix-lead">Everything merchants ask before switching on COD with BRIX.</p>
      <label class="brix-faq-search">
        <?= icon('search') ?>
        <span class="brix-sr">Search questions</span>
        <input type="search" placeholder="Search questions…" data-faq-search="home-faq-list" autocomplete="off">
      </label>
      <div class="brix-faq-sec__ask">
        <?= sprite('brick') ?>
        <div class="brix-bubble">
          <b>Still have a question?</b>
          <p>Ask about setup, OTP or plans and we will reply by email.</p>
          <a class="brix-link" href="/contact">Contact us <?= icon('arrow-right') ?></a>
        </div>
      </div>
    </div>
    <div data-reveal>
      <?= partial('faq', ['faqs' => content('faqs'), 'id' => 'home-faq']) ?>
    </div>
  </div>
</section>
