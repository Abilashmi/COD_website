<?php
/** @var array $plans  @var array $topics  @var array $errors  @var array $values  @var bool $sent */
$v = static fn (string $k) => e((string) ($values[$k] ?? ''));
$err = static function (string $k) use ($errors): string {
    return '<p class="brix-field__error" data-error-for="' . e($k) . '"' . (isset($errors[$k]) ? '' : ' hidden') . '>' . e($errors[$k] ?? '') . '</p>';
};
$inv = static fn (string $k) => isset($errors[$k]) ? ' aria-invalid="true"' : '';
$email = setting('contact_email');
?>
<section class="brix-page-hero brix-page-hero--contact">
  <div class="brix-page-hero__bg" aria-hidden="true"></div>
  <div class="brix-container brix-contact">
    <div class="brix-contact__intro">
      <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contact</span></nav>
      <p class="brix-eyebrow">Contact</p>
      <h1 class="brix-h1">Talk to the <span class="brix-grad">BRIX COD</span> team.</h1>
      <p class="brix-lead">Questions about installing BRIX COD, choosing a plan or setting up OTP, fees and shipping? Send a message and we will reply by email.</p>
      <ul class="brix-contact__cards">
        <li><span><?= icon('store') ?></span><b>Installing</b><small>Get BRIX COD on your Shopify store.</small></li>
        <li><span><?= icon('sliders') ?></span><b>Setup help</b><small>COD form, OTP, fees and shipping rules.</small></li>
        <li><span><?= icon('star') ?></span><b>Customer stories</b><small>Share how your store uses BRIX COD.</small></li>
      </ul>
      <?php if ($email !== ''): ?><p class="brix-contact__mail"><?= icon('mail') ?> Or email <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
    </div>

    <div class="brix-contact__panel">
      <?php if ($sent): ?>
        <div class="brix-alert brix-alert--ok" role="status" tabindex="-1"><?= icon('check') ?> Thanks! Your message is with the BRIX COD team. We will reply by email.</div>
      <?php endif; ?>
      <form class="brix-form" method="post" action="/contact" data-brix-contact novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="_ts" value="<?= time() ?>">
        <input type="hidden" name="source_page" value="<?= e(substr((string) ($_SERVER['HTTP_REFERER'] ?? '/contact'), 0, 190)) ?>">
        <div class="brix-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

        <div class="brix-alert <?= isset($errors['form']) ? 'brix-alert--err' : '' ?>" data-form-status tabindex="-1" role="status"<?= isset($errors['form']) || ($errors && !isset($errors['form'])) ? '' : ' hidden' ?>><?= e($errors['form'] ?? ($errors ? 'Please check the highlighted fields.' : '')) ?></div>

        <div class="brix-form__row">
          <div class="brix-field">
            <label for="c-name">Your name</label>
            <input class="brix-input" id="c-name" name="name" autocomplete="name" required maxlength="120" value="<?= $v('name') ?>"<?= $inv('name') ?>>
            <?= $err('name') ?>
          </div>
          <div class="brix-field">
            <label for="c-email">Email</label>
            <input class="brix-input" id="c-email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?= $v('email') ?>"<?= $inv('email') ?>>
            <?= $err('email') ?>
          </div>
        </div>
        <div class="brix-field">
          <label for="c-store">Store address <small>(optional)</small></label>
          <input class="brix-input" id="c-store" name="store_url" placeholder="yourstore.myshopify.com" maxlength="255" value="<?= $v('store_url') ?>"<?= $inv('store_url') ?>>
          <?= $err('store_url') ?>
        </div>
        <div class="brix-form__row">
          <div class="brix-field">
            <label for="c-topic">What do you need?</label>
            <select class="brix-select" id="c-topic" name="topic"<?= $inv('topic') ?>>
              <?php foreach ($topics as $k => $label): ?><option value="<?= e($k) ?>"<?= ($values['topic'] ?? '') === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select>
            <?= $err('topic') ?>
          </div>
          <div class="brix-field">
            <label for="c-plan">Plan <small>(optional)</small></label>
            <select class="brix-select" id="c-plan" name="plan_key">
              <option value="">Not sure yet</option>
              <?php foreach ($plans as $p):
                  $fee = rtrim(rtrim(number_format($p['transaction_fee_percent'], 2, '.', ''), '0'), '.');
                  $price = $p['is_free'] ? 'Free' : money($p['monthly_price']) . '/mo';
              ?><option value="<?= e($p['plan_key']) ?>"<?= ($values['plan_key'] ?? '') === $p['plan_key'] ? ' selected' : '' ?>><?= e($p['name']) ?> · <?= e($price) ?> · <?= e($fee) ?>% transaction fee</option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="brix-field">
          <label for="c-msg">Message</label>
          <textarea class="brix-textarea" id="c-msg" name="message" required minlength="10" maxlength="5000"<?= $inv('message') ?>><?= $v('message') ?></textarea>
          <?= $err('message') ?>
        </div>
        <button type="submit" class="brix-btn brix-btn--primary brix-btn--lg brix-form__submit"><span>Send message</span><?= icon('arrow-right', 'brix-btn__arrow') ?></button>
        <p class="brix-form__fine"><?= icon('lock') ?> We only use these details to reply to you.</p>
      </form>
    </div>
  </div>
</section>
