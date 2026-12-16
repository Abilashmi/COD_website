<section class="brix-error brix-on-black">
  <div class="brix-container brix-error__inner">
    <div class="brix-error__copy">
    <h1 class="brix-h1">This page is not here.</h1>
    <p class="brix-lead">The link may be old, or the page may have moved. Try one of these instead.</p>
    <div class="brix-error__links">
      <a class="brix-btn" href="/"><span>Go to the homepage</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
      <a class="brix-btn brix-btn--ghost" href="/features"><span>Features</span></a>
      <a class="brix-btn brix-btn--ghost" href="/blog"><span>Blog</span></a>
      <a class="brix-btn brix-btn--ghost" href="/contact"><span>Contact</span></a>
    </div>
    </div>
    <?= partial('lost-parcel', ['code' => '404', 'reason' => 'Page not found']) ?>
  </div>
</section>
