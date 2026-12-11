<?php
/**
 * @var array $values
 * @var array $errors
 * @var array $account name, email
 * @var array $accountErrors
 * @var array|null $ogImage
 * @var array $social key => label
 */
use App\Controllers\Admin\Ui;

$text = static function (string $key, string $label, array $values, array $errors, array $opts = []): void {
    $type = $opts['type'] ?? 'text';
    $max = $opts['max'] ?? 255;
    ?>
    <div class="<?= Ui::fieldClass($errors, $key) ?>">
        <label class="brix-a-label" for="<?= e(Ui::id($key)) ?>"><?= e($label) ?><?php if (!empty($opts['optional'])): ?> <span class="brix-a-optional">optional</span><?php endif; ?></label>
        <input class="brix-a-input" type="<?= e($type) ?>" id="<?= e(Ui::id($key)) ?>" name="<?= e($key) ?>" value="<?= e($values[$key] ?? '') ?>" maxlength="<?= (int) $max ?>"<?= isset($opts['placeholder']) ? ' placeholder="' . e($opts['placeholder']) . '"' : '' ?><?= Ui::invalid($errors, $key) ?>>
        <?php if (!empty($opts['help'])): ?><p class="brix-a-help"><?= e($opts['help']) ?></p><?php endif; ?>
        <?= Ui::error($errors, $key) ?>
    </div>
    <?php
};
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Site-wide details. Empty optional fields are simply hidden on the site.</p>
</div>

<?php if ($errors): ?>
    <div class="brix-a-alert brix-a-alert--error" role="alert" tabindex="-1" data-error-summary>
        <?= icon('shield-alert') ?><p><strong>Settings were not saved.</strong> Please fix the highlighted fields.</p>
    </div>
<?php endif; ?>

<div class="brix-a-settings">
    <nav class="brix-a-settings__nav" aria-label="Settings sections">
        <a href="#general"><?= icon('globe') ?> General</a>
        <a href="#seo"><?= icon('search') ?> SEO</a>
        <a href="#blog"><?= icon('file') ?> Blog</a>
        <a href="#social"><?= icon('users') ?> Social</a>
        <a href="#account"><?= icon('lock') ?> Your account</a>
    </nav>

    <div class="brix-a-settings__body">
        <form method="post" action="/admin/settings" data-dirty-check novalidate>
            <?= csrf_field() ?>

            <section class="brix-a-card brix-a-card--pad" id="general">
                <h2 class="brix-a-h2 brix-a-section-title">General</h2>
                <?php $text('site_name', 'Site name', $values, $errors, ['max' => 80]); ?>
                <?php $text('install_url', 'Shopify App Store link', $values, $errors, [
                    'type' => 'url', 'max' => 500, 'optional' => true, 'placeholder' => 'https://apps.shopify.com/…',
                    'help' => 'Your Shopify App Store listing URL. Until it is set, Install buttons open /pricing and plan buttons open the contact form as an install request.',
                ]); ?>
                <?php $text('contact_email', 'Contact email', $values, $errors, ['type' => 'email', 'max' => 190, 'optional' => true, 'help' => 'Shown on the contact page.']); ?>
                <div class="<?= Ui::fieldClass($errors, 'footer_note') ?>">
                    <div class="brix-a-label-row">
                        <label class="brix-a-label" for="footer-note">Footer note</label>
                        <span class="brix-a-counter" data-counter-for="footer-note"></span>
                    </div>
                    <textarea class="brix-a-input" id="footer-note" name="footer_note" rows="2" maxlength="300"<?= Ui::counter(300) ?><?= Ui::invalid($errors, 'footer_note') ?>><?= e($values['footer_note']) ?></textarea>
                    <?= Ui::error($errors, 'footer_note') ?>
                </div>
            </section>

            <section class="brix-a-card brix-a-card--pad" id="seo">
                <h2 class="brix-a-h2 brix-a-section-title">SEO</h2>
                <div class="<?= Ui::fieldClass($errors, 'default_meta_description') ?>">
                    <div class="brix-a-label-row">
                        <label class="brix-a-label" for="default-meta-description">Default meta description</label>
                        <span class="brix-a-counter" data-counter-for="default-meta-description"></span>
                    </div>
                    <textarea class="brix-a-input" id="default-meta-description" name="default_meta_description" rows="3" maxlength="320"<?= Ui::counter(160) ?><?= Ui::invalid($errors, 'default_meta_description') ?>><?= e($values['default_meta_description']) ?></textarea>
                    <p class="brix-a-help">Used on the home page and pages without their own description.</p>
                    <?= Ui::error($errors, 'default_meta_description') ?>
                </div>
                <div class="<?= Ui::fieldClass($errors, 'og_image_id') ?>">
                    <?= Ui::mediaField('og_image_id', 'Default social share image', $ogImage, 'media', 'Shown when a page without its own image is shared. 1200×630 works best.', false) ?>
                    <?= Ui::error($errors, 'og_image_id') ?>
                </div>
            </section>

            <section class="brix-a-card brix-a-card--pad" id="blog">
                <h2 class="brix-a-h2 brix-a-section-title">Blog</h2>
                <div class="<?= Ui::fieldClass($errors, 'posts_per_page') ?>">
                    <label class="brix-a-label" for="posts-per-page">Posts per page</label>
                    <input class="brix-a-input brix-a-input--short" type="number" min="3" max="24" step="1" id="posts-per-page" name="posts_per_page" value="<?= e($values['posts_per_page']) ?>"<?= Ui::invalid($errors, 'posts_per_page') ?>>
                    <p class="brix-a-help">From 3 to 24. Multiples of 3 fill the grid evenly.</p>
                    <?= Ui::error($errors, 'posts_per_page') ?>
                </div>
            </section>

            <section class="brix-a-card brix-a-card--pad" id="social">
                <h2 class="brix-a-h2 brix-a-section-title">Social links</h2>
                <p class="brix-a-help brix-a-section-help">Full https:// addresses. Empty links show no icon in the footer.</p>
                <div class="brix-a-grid2">
                    <?php foreach ($social as $key => $label): ?>
                        <?php $text($key, $label, $values, $errors, ['type' => 'url', 'max' => 300, 'placeholder' => 'https://']); ?>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="brix-a-savebar">
                <p class="brix-a-muted brix-a-small">Saved settings apply to the whole site straight away.</p>
                <button type="submit" class="brix-a-btn brix-a-btn--primary"><?= icon('check') ?> Save settings</button>
            </div>
        </form>

        <section class="brix-a-card brix-a-card--pad" id="account">
            <h2 class="brix-a-h2 brix-a-section-title">Your account</h2>
            <?php if ($accountErrors): ?>
                <div class="brix-a-alert brix-a-alert--error" role="alert"><?= icon('shield-alert') ?><p><strong>Your account was not saved.</strong> Please fix the highlighted fields.</p></div>
            <?php endif; ?>
            <form method="post" action="/admin/settings/account" novalidate>
                <?= csrf_field() ?>
                <div class="brix-a-grid2">
                    <div class="<?= Ui::fieldClass($accountErrors, 'name') ?>">
                        <label class="brix-a-label" for="account-name">Name</label>
                        <input class="brix-a-input" id="account-name" name="name" value="<?= e($account['name']) ?>" maxlength="120" autocomplete="name" required<?= Ui::invalid($accountErrors, 'name') ?>>
                        <?= Ui::error($accountErrors, 'name') ?>
                    </div>
                    <div class="<?= Ui::fieldClass($accountErrors, 'email') ?>">
                        <label class="brix-a-label" for="account-email">Email</label>
                        <input class="brix-a-input" type="email" id="account-email" name="email" value="<?= e($account['email']) ?>" maxlength="190" autocomplete="username" required<?= Ui::invalid($accountErrors, 'email') ?>>
                        <?= Ui::error($accountErrors, 'email') ?>
                    </div>
                </div>
                <fieldset class="brix-a-fieldset brix-a-fieldset--boxed">
                    <legend>Change password <span class="brix-a-optional">optional</span></legend>
                    <div class="brix-a-grid2">
                        <div class="<?= Ui::fieldClass($accountErrors, 'password') ?>">
                            <label class="brix-a-label" for="account-password">New password</label>
                            <input class="brix-a-input" type="password" id="account-password" name="password" autocomplete="new-password" minlength="10"<?= Ui::invalid($accountErrors, 'password') ?>>
                            <p class="brix-a-help">At least 10 characters. Leave empty to keep your password.</p>
                            <?= Ui::error($accountErrors, 'password') ?>
                        </div>
                        <div class="<?= Ui::fieldClass($accountErrors, 'password_confirm') ?>">
                            <label class="brix-a-label" for="account-password-confirm">Confirm new password</label>
                            <input class="brix-a-input" type="password" id="account-password-confirm" name="password_confirm" autocomplete="new-password"<?= Ui::invalid($accountErrors, 'password_confirm') ?>>
                            <?= Ui::error($accountErrors, 'password_confirm') ?>
                        </div>
                    </div>
                </fieldset>
                <div class="<?= Ui::fieldClass($accountErrors, 'current_password') ?>">
                    <label class="brix-a-label" for="account-current">Current password</label>
                    <input class="brix-a-input" type="password" id="account-current" name="current_password" autocomplete="current-password" required<?= Ui::invalid($accountErrors, 'current_password') ?>>
                    <p class="brix-a-help">Required to save any change to your account.</p>
                    <?= Ui::error($accountErrors, 'current_password') ?>
                </div>
                <button type="submit" class="brix-a-btn brix-a-btn--primary"><?= icon('lock') ?> Save account</button>
            </form>
        </section>
    </div>
</div>
