<?php
$socials = array_filter([
    'x-social'  => ['X', setting('social_x')],
    'linkedin'  => ['LinkedIn', setting('social_linkedin')],
    'instagram' => ['Instagram', setting('social_instagram')],
    'youtube'   => ['YouTube', setting('social_youtube')],
    'facebook'  => ['Facebook', setting('social_facebook')],
], static fn ($s) => $s[1] !== '');
$email = setting('contact_email');
?>
<footer class="brix-footer">
  <div class="brix-container">
    <div class="brix-footer__top">
      <div class="brix-footer__brand">
        <a class="brix-logo brix-logo--light" href="/" aria-label="BRIX COD home">
          <?= brand_mark('brix-logo__mark') ?>
          <span class="brix-logo__word">BRIX <b>COD</b></span>
        </a>
        <p><?= e(setting('footer_note')) ?></p>
        <?php if ($socials): ?>
        <ul class="brix-footer__social">
          <?php foreach ($socials as $iconName => [$label, $href]): ?>
          <li><a href="<?= e($href) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>"><?= icon($iconName) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
      <nav class="brix-footer__cols" aria-label="Footer">
        <div>
          <h2>Product</h2>
          <a href="/features">Features</a>
          <a href="/#how">How It Works</a>
          <a href="/pricing">Pricing</a>
          <a href="/#challenge">COD Growth Challenge</a>
          <a href="/#calculator">COD Calculator</a>
        </div>
        <div>
          <h2>Resources</h2>
          <a href="/blog">Blog</a>
          <a href="/case-studies">Case Studies</a>
          <a href="/#faq">FAQ</a>
          <a href="/contact">Contact</a>
        </div>
        <div>
          <h2>Get started</h2>
          <a href="<?= e(install_url()) ?>"<?= install_is_external() ? ' target="_blank" rel="noopener"' : '' ?>>Install Free</a>
          <a href="/contact?topic=setup">Setup help</a>
          <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><?php endif; ?>
        </div>
      </nav>
    </div>
    <div class="brix-footer__bottom">
      <p>© <?= date('Y') ?> <?= e(setting('site_name', 'BRIX COD')) ?>. All rights reserved.</p>
      <p>OTP phone verification works for Indian phone numbers only.</p>
    </div>
  </div>
  <div class="brix-footer__wall" aria-hidden="true"><canvas data-brick-wall width="1230" height="330"></canvas></div>
</footer>
