<?php
/**
 * @var string $email
 * @var string $error
 * @var string $notice
 * @var string $next
 */
?>
<div class="brix-a-auth">
    <section class="brix-a-auth__brand" aria-hidden="true">
        <div class="brix-a-auth__glow"></div>
        <div class="brix-a-auth__brand-inner">
            <div class="brix-a-auth__logo">
                <?= brand_mark('brix-a-auth__mark') ?>
                <span>BRIX COD</span>
            </div>
            <div>
                <p class="brix-a-auth__eyebrow">Admin</p>
                <p class="brix-a-auth__line">Manage blogs, customer stories and media for brixcod.</p>
            </div>
            <ul class="brix-a-auth__points">
                <li><?= icon('file') ?> Write, schedule and publish articles</li>
                <li><?= icon('trophy') ?> Publish verified customer stories</li>
                <li><?= icon('inbox') ?> Answer enquiries from the site</li>
            </ul>
        </div>
    </section>

    <section class="brix-a-auth__form-wrap">
        <form class="brix-a-auth__form" method="post" action="/admin/login" novalidate>
            <div class="brix-a-auth__mobile-logo"><?= brand_mark('brix-a-auth__mark') ?><span>BRIX COD Admin</span></div>
            <h1 class="brix-a-auth__title">Sign in</h1>
            <p class="brix-a-muted">Use your admin email and password.</p>

            <?php if ($notice !== ''): ?>
                <div class="brix-a-alert brix-a-alert--success" role="status"><?= icon('check') ?><p><?= e($notice) ?></p></div>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <div class="brix-a-alert brix-a-alert--error" role="alert" id="login-error"><?= icon('shield-alert') ?><p><?= e($error) ?></p></div>
            <?php endif; ?>

            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="brix-a-field">
                <label class="brix-a-label" for="email">Email</label>
                <input class="brix-a-input brix-a-input--lg" type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus maxlength="190"<?= $error !== '' ? ' aria-describedby="login-error"' : '' ?>>
            </div>
            <div class="brix-a-field">
                <label class="brix-a-label" for="password">Password</label>
                <div class="brix-a-password">
                    <input class="brix-a-input brix-a-input--lg" type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="brix-a-password__toggle" data-password-toggle aria-controls="password" aria-label="Show password"><?= icon('eye') ?></button>
                </div>
            </div>
            <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--lg brix-a-btn--block">Sign in <?= icon('arrow-right') ?></button>
            <p class="brix-a-auth__fine"><?= icon('lock') ?> Sessions end after 2 hours without activity.</p>
        </form>
    </section>
</div>
