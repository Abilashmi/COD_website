<?php
/**
 * @var array $values
 * @var array $errors
 */
use App\Controllers\Admin\Ui;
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
                <p class="brix-a-auth__eyebrow">First-time setup</p>
                <p class="brix-a-auth__line">Manage blogs, customer stories and media for brixcod.</p>
            </div>
            <ul class="brix-a-auth__points">
                <li><?= icon('shield') ?> This page works only until the first account exists</li>
                <li><?= icon('lock') ?> Use a long, unique password</li>
            </ul>
        </div>
    </section>

    <section class="brix-a-auth__form-wrap">
        <form class="brix-a-auth__form" method="post" action="/admin/setup" novalidate>
            <div class="brix-a-auth__mobile-logo"><?= brand_mark('brix-a-auth__mark') ?><span>BRIX COD Admin</span></div>
            <h1 class="brix-a-auth__title">Create the owner account</h1>
            <p class="brix-a-muted">This is the first admin account for the site.</p>

            <?php if ($errors): ?>
                <div class="brix-a-alert brix-a-alert--error" role="alert"><?= icon('shield-alert') ?><p>Please fix the highlighted fields.</p></div>
            <?php endif; ?>

            <?= csrf_field() ?>
            <div class="<?= Ui::fieldClass($errors, 'name') ?>">
                <label class="brix-a-label" for="name">Your name</label>
                <input class="brix-a-input brix-a-input--lg" id="name" name="name" value="<?= e($values['name'] ?? '') ?>" autocomplete="name" required maxlength="120"<?= Ui::invalid($errors, 'name') ?>>
                <?= Ui::error($errors, 'name') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'email') ?>">
                <label class="brix-a-label" for="email">Email</label>
                <input class="brix-a-input brix-a-input--lg" type="email" id="email" name="email" value="<?= e($values['email'] ?? '') ?>" autocomplete="username" required maxlength="190"<?= Ui::invalid($errors, 'email') ?>>
                <?= Ui::error($errors, 'email') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'password') ?>">
                <label class="brix-a-label" for="password">Password</label>
                <input class="brix-a-input brix-a-input--lg" type="password" id="password" name="password" autocomplete="new-password" required minlength="10"<?= Ui::invalid($errors, 'password') ?>>
                <p class="brix-a-help">At least 10 characters.</p>
                <?= Ui::error($errors, 'password') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'password_confirm') ?>">
                <label class="brix-a-label" for="password_confirm">Confirm password</label>
                <input class="brix-a-input brix-a-input--lg" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required<?= Ui::invalid($errors, 'password_confirm') ?>>
                <?= Ui::error($errors, 'password_confirm') ?>
            </div>
            <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--lg brix-a-btn--block">Create account <?= icon('arrow-right') ?></button>
        </form>
    </section>
</div>
