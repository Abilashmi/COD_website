<?php
$cur = static fn (string $p) => is_current_path($p) ? ' aria-current="page"' : '';
$resActive = is_current_path('/blog') || is_current_path('/case-studies') || is_current_path('/contact');
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<header class="brix-header" data-brix-header>
  <div class="brix-container brix-header__inner">
    <a class="brix-logo" href="/" aria-label="BRIX COD home">
      <?= brand_mark('brix-logo__mark') ?>
      <span class="brix-logo__word">BRIX <b>COD</b></span>
    </a>

    <nav class="brix-nav" aria-label="Main">
      <ul class="brix-nav__list">
        <li><a class="brix-nav__link" href="/features"<?= $cur('/features') ?>>Features</a></li>
        <li><a class="brix-nav__link" href="/#how">How It Works</a></li>
        <li><a class="brix-nav__link" href="/pricing"<?= $cur('/pricing') ?>>Pricing</a></li>
        <li class="brix-nav__dd" data-brix-dd>
          <button type="button" class="brix-nav__link brix-nav__ddbtn<?= $resActive ? ' is-current' : '' ?>" aria-expanded="false" aria-controls="brix-dd-resources">
            Resources <?= icon('chevron-down', 'brix-nav__chev') ?>
          </button>
          <div class="brix-dd" id="brix-dd-resources">
            <a class="brix-dd__item" href="/blog"<?= $cur('/blog') ?>>
              <span class="brix-dd__icon"><?= icon('file') ?></span>
              <span><b>Blog</b><small>Guides on COD, OTP, fees and shipping</small></span>
            </a>
            <a class="brix-dd__item" href="/case-studies"<?= $cur('/case-studies') ?>>
              <span class="brix-dd__icon"><?= icon('star') ?></span>
              <span><b>Case Studies</b><small>Stores running COD with BRIX</small></span>
            </a>
            <a class="brix-dd__item" href="/contact"<?= $cur('/contact') ?>>
              <span class="brix-dd__icon"><?= icon('mail') ?></span>
              <span><b>Contact</b><small>Questions about setup or plans</small></span>
            </a>
          </div>
        </li>
      </ul>
    </nav>

    <div class="brix-header__actions">
      <a class="brix-btn brix-btn--primary brix-btn--sm" href="<?= e(install_url()) ?>"<?= $ext ?>>
        <span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?>
      </a>
      <button type="button" class="brix-burger" aria-expanded="false" aria-controls="brix-mobile-nav" aria-label="Open menu" data-brix-burger>
        <span></span><span></span>
      </button>
    </div>
  </div>
  <div class="brix-progress" data-brix-progress aria-hidden="true"></div>
</header>

<div class="brix-mobile" id="brix-mobile-nav" data-brix-mobile hidden>
  <nav class="brix-mobile__nav" aria-label="Mobile">
    <a href="/features">Features</a>
    <a href="/#how">How It Works</a>
    <a href="/pricing">Pricing</a>
    <a href="/#challenge">COD Growth Challenge</a>
    <a href="/blog">Blog</a>
    <a href="/case-studies">Case Studies</a>
    <a href="/contact">Contact</a>
  </nav>
  <a class="brix-btn brix-btn--primary brix-btn--lg brix-mobile__cta" href="<?= e(install_url()) ?>"<?= $ext ?>>Install BRIX COD Free <?= icon('arrow-right', 'brix-btn__arrow') ?></a>
  <p class="brix-mobile__fine">OTP phone check is available for Indian phone numbers only.</p>
</div>
