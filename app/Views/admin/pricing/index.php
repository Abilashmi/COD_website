<?php
/**
 * @var array $plans id => form values
 * @var array $settings currency_symbol, trial_days, pricing_note
 * @var array $planErrors id => field => message
 * @var array $settingErrors
 */
use App\Controllers\Admin\Ui;

$symbol = $settings['currency_symbol'] !== '' ? $settings['currency_symbol'] : '$';
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Plans shown on the pricing page and the home page. Every plan has every COD feature.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--ghost" href="/pricing" target="_blank" rel="noopener"><?= icon('external') ?> View pricing page</a>
    </div>
</div>

<div class="brix-a-alert brix-a-alert--warn" role="note">
    <?= icon('shield-alert') ?>
    <p><strong>Check before launch.</strong> These plans were seeded from the BRIX COD app's plan config. Check them against your Shopify App Store listing before launch — the site shows exactly what is saved here.</p>
</div>

<?php if ($planErrors || $settingErrors): ?>
    <div class="brix-a-alert brix-a-alert--error" role="alert" tabindex="-1" data-error-summary>
        <?= icon('shield-alert') ?>
        <p><strong>Pricing was not saved.</strong> Please fix the highlighted fields<?= $planErrors ? ' in: ' . e(implode(', ', array_map(static fn ($id) => $plans[$id]['name'] !== '' ? $plans[$id]['name'] : 'plan ' . $id, array_keys($planErrors)))) : '' ?>.</p>
    </div>
<?php endif; ?>

<form method="post" action="/admin/pricing" data-dirty-check novalidate>
    <?= csrf_field() ?>
    <section class="brix-a-card">
        <header class="brix-a-card__head">
            <div>
                <h2 class="brix-a-h2">Plans</h2>
                <p class="brix-a-muted brix-a-small">Prices in <?= e($symbol) ?>. Leave “Yearly” empty for no yearly price, and “COD orders” empty for no limit.</p>
            </div>
        </header>
        <div class="brix-a-table-wrap">
            <table class="brix-a-table brix-a-table--form">
                <thead>
                    <tr>
                        <th scope="col">Plan</th>
                        <th scope="col">Tagline</th>
                        <th scope="col">Monthly</th>
                        <th scope="col">Yearly</th>
                        <th scope="col">COD orders / month</th>
                        <th scope="col">Order</th>
                        <th scope="col">Active</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($plans as $pid => $p):
                    $pe = $planErrors[$pid] ?? [];
                    $n = 'plans[' . (int) $pid . ']';
                    $fid = 'plan-' . (int) $pid;
                    $err = static fn (string $k) => empty($pe[$k]) ? '' : '<p class="brix-a-error" id="' . $fid . '-' . $k . '-err">' . e($pe[$k]) . '</p>';
                    $inv = static fn (string $k) => empty($pe[$k]) ? '' : ' aria-invalid="true" aria-describedby="' . $fid . '-' . $k . '-err"';
                ?>
                    <tr class="<?= $pe ? 'has-error' : '' ?><?= $p['is_active'] ? '' : ' is-muted' ?>">
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-name">Name of the <?= e($p['plan_key']) ?> plan</label>
                            <input class="brix-a-input brix-a-input--sm" id="<?= $fid ?>-name" name="<?= $n ?>[name]" value="<?= e($p['name']) ?>" maxlength="60" required<?= $inv('name') ?>>
                            <span class="brix-a-cell-title__sub">Key: <?= e($p['plan_key']) ?></span>
                            <?= $err('name') ?>
                        </td>
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-tagline">Tagline</label>
                            <input class="brix-a-input brix-a-input--sm" id="<?= $fid ?>-tagline" name="<?= $n ?>[tagline]" value="<?= e($p['tagline']) ?>" maxlength="120"<?= $inv('tagline') ?>>
                            <?= $err('tagline') ?>
                        </td>
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-monthly">Monthly price</label>
                            <div class="brix-a-affix brix-a-affix--sm"><span class="brix-a-affix__text"><?= e($symbol) ?></span><input class="brix-a-input brix-a-input--sm brix-a-input--num" id="<?= $fid ?>-monthly" name="<?= $n ?>[monthly_price]" value="<?= e($p['monthly_price']) ?>" inputmode="decimal" required<?= $inv('monthly_price') ?>></div>
                            <?= $err('monthly_price') ?>
                        </td>
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-annual">Yearly price</label>
                            <div class="brix-a-affix brix-a-affix--sm"><span class="brix-a-affix__text"><?= e($symbol) ?></span><input class="brix-a-input brix-a-input--sm brix-a-input--num" id="<?= $fid ?>-annual" name="<?= $n ?>[annual_price]" value="<?= e($p['annual_price']) ?>" inputmode="decimal" placeholder="None"<?= $inv('annual_price') ?>></div>
                            <?= $err('annual_price') ?>
                        </td>
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-limit">COD orders a month</label>
                            <input class="brix-a-input brix-a-input--sm brix-a-input--num" id="<?= $fid ?>-limit" name="<?= $n ?>[order_limit]" value="<?= e($p['order_limit']) ?>" inputmode="numeric" placeholder="No limit"<?= $inv('order_limit') ?>>
                            <?= $err('order_limit') ?>
                        </td>
                        <td>
                            <label class="brix-a-sr" for="<?= $fid ?>-sort">Sort order</label>
                            <input class="brix-a-input brix-a-input--sm brix-a-input--tiny" type="number" step="1" id="<?= $fid ?>-sort" name="<?= $n ?>[sort_order]" value="<?= e($p['sort_order']) ?>"<?= $inv('sort_order') ?>>
                            <?= $err('sort_order') ?>
                        </td>
                        <td>
                            <label class="brix-a-switch">
                                <input type="checkbox" name="<?= $n ?>[is_active]" value="1"<?= Ui::checked((bool) $p['is_active']) ?>>
                                <span class="brix-a-switch__track" aria-hidden="true"></span>
                                <span class="brix-a-sr">Show the <?= e($p['name']) ?> plan on the site</span>
                            </label>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="brix-a-card brix-a-card--pad">
        <h2 class="brix-a-h2 brix-a-section-title">Pricing page text</h2>
        <div class="brix-a-grid3">
            <div class="<?= Ui::fieldClass($settingErrors, 'currency_symbol') ?>">
                <label class="brix-a-label" for="currency_symbol">Currency symbol</label>
                <input class="brix-a-input brix-a-input--short" id="currency_symbol" name="currency_symbol" value="<?= e($settings['currency_symbol']) ?>" maxlength="8" required<?= Ui::invalid($settingErrors, 'currency_symbol') ?>>
                <?= Ui::error($settingErrors, 'currency_symbol') ?>
            </div>
            <div class="<?= Ui::fieldClass($settingErrors, 'trial_days') ?>">
                <label class="brix-a-label" for="trial_days">Free trial (days)</label>
                <input class="brix-a-input brix-a-input--short" type="number" min="0" max="365" step="1" id="trial_days" name="trial_days" value="<?= e($settings['trial_days']) ?>"<?= Ui::invalid($settingErrors, 'trial_days') ?>>
                <p class="brix-a-help">0 hides the trial line.</p>
                <?= Ui::error($settingErrors, 'trial_days') ?>
            </div>
        </div>
        <div class="<?= Ui::fieldClass($settingErrors, 'pricing_note') ?>">
            <div class="brix-a-label-row">
                <label class="brix-a-label" for="pricing_note">Note under the plans</label>
                <span class="brix-a-counter" data-counter-for="pricing_note"></span>
            </div>
            <textarea class="brix-a-input" id="pricing_note" name="pricing_note" rows="3" maxlength="600"<?= Ui::counter(600) ?><?= Ui::invalid($settingErrors, 'pricing_note') ?>><?= e($settings['pricing_note']) ?></textarea>
            <?= Ui::error($settingErrors, 'pricing_note') ?>
        </div>
    </section>

    <div class="brix-a-savebar">
        <p class="brix-a-muted brix-a-small">Changes show on the site as soon as you save.</p>
        <button type="submit" class="brix-a-btn brix-a-btn--primary"><?= icon('check') ?> Save pricing</button>
    </div>
</form>
