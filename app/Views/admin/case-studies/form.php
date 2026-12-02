<?php
/**
 * Create / edit a case study.
 *
 * @var array $story form values
 * @var array|null $saved stored story (edit only)
 * @var bool $isNew
 * @var array $errors
 * @var array|null $logo
 * @var array|null $image
 * @var array $industries
 * @var array $features content('features')
 */
use App\Controllers\Admin\Ui;
use App\Models\Blog;
use App\Models\CaseStudy;

$id = (int) ($story['id'] ?? 0);
$action = $isNew ? '/admin/case-studies' : '/admin/case-studies/' . $id;
$status = (string) ($story['status'] ?? 'draft');
$savedStatus = $saved ? Blog::displayStatus($saved) : null;
$isLive = $savedStatus === 'Live';
$slugAuto = ((string) $story['slug'] === '') || ($isNew && (string) $story['slug'] === slugify((string) $story['brand_name']));
$siteName = (string) setting('site_name', 'BRIX COD');
$host = preg_replace('#^https?://#', '', (string) config('url'));
$used = array_map('strval', (array) ($story['features'] ?? []));
$metrics = array_values((array) ($story['metrics'] ?? []));
$hasPlaceholder = str_contains((string) $story['brand_name'] . (string) $story['title'], '[');

$fieldLabels = [
    'brand_name' => 'Brand name', 'title' => 'Headline', 'slug' => 'URL slug', 'status' => 'Status',
    'published_at' => 'Publish date', 'website_url' => 'Website', 'summary' => 'Summary', 'industry' => 'Industry',
    'location' => 'Location', 'testimonial_quote' => 'Quote', 'testimonial_author' => 'Quote author',
    'testimonial_role' => 'Quote role', 'seo_title' => 'SEO title', 'meta_description' => 'Meta description',
];
$fieldTargets = ['status' => 'status-draft', 'published_at' => 'published_at'];

$metricRow = static function (string $i, array $m, string $error): void { ?>
    <li class="brix-a-metric<?= $error !== '' ? ' has-error' : '' ?>" data-repeater-row>
        <div class="brix-a-metric__head">
            <span class="brix-a-metric__handle" aria-hidden="true"><?= icon('sliders') ?></span>
            <strong class="brix-a-metric__title" data-repeater-title>Metric</strong>
            <label class="brix-a-verify">
                <input type="checkbox" name="metrics[<?= e($i) ?>][is_verified]" value="1"<?= Ui::checked(!empty($m['is_verified'])) ?>>
                <span><?= icon('shield') ?> Verified</span>
            </label>
            <div class="brix-a-metric__tools">
                <button type="button" class="brix-a-iconbtn brix-a-iconbtn--sm" data-repeater-up aria-label="Move metric up" title="Move up"><?= icon('chevron-down', 'brix-a-flip') ?></button>
                <button type="button" class="brix-a-iconbtn brix-a-iconbtn--sm" data-repeater-down aria-label="Move metric down" title="Move down"><?= icon('chevron-down') ?></button>
                <button type="button" class="brix-a-iconbtn brix-a-iconbtn--sm brix-a-iconbtn--danger" data-repeater-remove aria-label="Remove metric" title="Remove"><?= icon('trash') ?></button>
            </div>
        </div>
        <div class="brix-a-metric__grid">
            <div class="brix-a-field brix-a-metric__label">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-label">Label</label>
                <input class="brix-a-input" id="metric-<?= e($i) ?>-label" name="metrics[<?= e($i) ?>][label]" value="<?= e($m['label'] ?? '') ?>" maxlength="120" placeholder="Fewer fake COD orders">
            </div>
            <div class="brix-a-field">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-prefix">Prefix</label>
                <input class="brix-a-input" id="metric-<?= e($i) ?>-prefix" name="metrics[<?= e($i) ?>][prefix]" value="<?= e($m['prefix'] ?? '') ?>" maxlength="8" placeholder="₹">
            </div>
            <div class="brix-a-field">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-value">Value</label>
                <input class="brix-a-input" id="metric-<?= e($i) ?>-value" name="metrics[<?= e($i) ?>][value]" value="<?= e(Ui::number($m['value'] ?? '')) ?>" inputmode="decimal" placeholder="38">
            </div>
            <div class="brix-a-field">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-suffix">Suffix</label>
                <input class="brix-a-input" id="metric-<?= e($i) ?>-suffix" name="metrics[<?= e($i) ?>][suffix]" value="<?= e($m['suffix'] ?? '') ?>" maxlength="16" placeholder="%">
            </div>
            <div class="brix-a-field">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-decimals">Decimals</label>
                <select class="brix-a-input brix-a-select" id="metric-<?= e($i) ?>-decimals" name="metrics[<?= e($i) ?>][decimals]">
                    <?php foreach (['0', '1', '2'] as $d): ?>
                        <option value="<?= $d ?>"<?= Ui::selected((string) ($m['decimals'] ?? '0') === $d) ?>><?= $d ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="brix-a-field brix-a-metric__desc">
                <label class="brix-a-label" for="metric-<?= e($i) ?>-description">Description</label>
                <input class="brix-a-input" id="metric-<?= e($i) ?>-description" name="metrics[<?= e($i) ?>][description]" value="<?= e($m['description'] ?? '') ?>" maxlength="200" placeholder="In the first 60 days after turning on OTP">
            </div>
        </div>
        <?php if ($error !== ''): ?><p class="brix-a-error"><?= e($error) ?></p><?php endif; ?>
    </li>
<?php };
?>
<form id="brix-a-story-form" class="brix-a-compose" method="post" action="<?= e($action) ?>" data-dirty-check data-media-folder="case-studies" novalidate>
    <?= csrf_field() ?>

    <div class="brix-a-compose__main">
        <div class="brix-a-compose__top">
            <a class="brix-a-link" href="/admin/case-studies"><?= icon('arrow-left') ?> All case studies</a>
            <?php if ($saved): ?>
                <span class="brix-a-muted brix-a-small"><?= Ui::pill($savedStatus) ?> Last saved <?= e(time_ago($saved['updated_at'])) ?></span>
            <?php endif; ?>
        </div>

        <?php if ($errors): ?>
            <div class="brix-a-alert brix-a-alert--error" role="alert" tabindex="-1" data-error-summary>
                <?= icon('shield-alert') ?>
                <div>
                    <p><strong>The case study was not saved.</strong> Please fix <?= count($errors) === 1 ? 'this' : 'these' ?>:</p>
                    <ul>
                        <?php foreach ($errors as $key => $message):
                            $target = str_starts_with($key, 'metrics.') ? 'metrics' : ($fieldTargets[$key] ?? Ui::id($key));
                            $label = str_starts_with($key, 'metrics.') ? 'Metric ' . ((int) substr($key, 8) + 1) : ($fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)));
                        ?>
                            <li><a href="#<?= e($target) ?>"><?= e($label . ': ' . $message) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php elseif ($hasPlaceholder): ?>
            <div class="brix-a-alert brix-a-alert--warn" role="note">
                <?= icon('flag') ?>
                <p><strong>This story still has [placeholder] text.</strong> You can save it as a draft, but it cannot be published until the brand name and headline are real.</p>
            </div>
        <?php endif; ?>

        <div class="brix-a-card brix-a-card--pad">
            <h2 class="brix-a-h2 brix-a-section-title">Customer</h2>
            <div class="brix-a-grid2">
                <div class="<?= Ui::fieldClass($errors, 'brand_name') ?>">
                    <label class="brix-a-label" for="brand-name">Brand name</label>
                    <input class="brix-a-input brix-a-input--lg" id="brand-name" name="brand_name" value="<?= e($story['brand_name']) ?>" maxlength="150" required<?= Ui::invalid($errors, 'brand_name') ?>>
                    <?= Ui::error($errors, 'brand_name') ?>
                </div>
                <div class="<?= Ui::fieldClass($errors, 'slug') ?>">
                    <label class="brix-a-label" for="slug">URL slug</label>
                    <div class="brix-a-affix">
                        <span class="brix-a-affix__text">/case-studies/</span>
                        <input class="brix-a-input" id="slug" name="slug" value="<?= e($story['slug']) ?>" maxlength="170" data-slug-from="brand-name" data-slug-auto="<?= $slugAuto ? '1' : '0' ?>" autocomplete="off" spellcheck="false"<?= Ui::invalid($errors, 'slug') ?>>
                    </div>
                    <?= Ui::error($errors, 'slug') ?>
                </div>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'title') ?>">
                <label class="brix-a-label" for="title">Headline</label>
                <input class="brix-a-input brix-a-input--title brix-a-input--title-sm" id="title" name="title" value="<?= e($story['title']) ?>" maxlength="200" placeholder="What changed for this brand with BRIX COD" required<?= Ui::invalid($errors, 'title') ?>>
                <?= Ui::error($errors, 'title') ?>
            </div>
            <div class="brix-a-grid3">
                <div class="<?= Ui::fieldClass($errors, 'industry') ?>">
                    <label class="brix-a-label" for="industry">Industry</label>
                    <input class="brix-a-input" id="industry" name="industry" value="<?= e($story['industry']) ?>" maxlength="80" list="brix-a-industries" placeholder="Fashion" autocomplete="off"<?= Ui::invalid($errors, 'industry') ?>>
                    <datalist id="brix-a-industries"><?php foreach ($industries as $ind): ?><option value="<?= e($ind) ?>"><?php endforeach; ?></datalist>
                    <?= Ui::error($errors, 'industry') ?>
                </div>
                <div class="<?= Ui::fieldClass($errors, 'location') ?>">
                    <label class="brix-a-label" for="location">Location</label>
                    <input class="brix-a-input" id="location" name="location" value="<?= e($story['location']) ?>" maxlength="120" placeholder="Jaipur, India"<?= Ui::invalid($errors, 'location') ?>>
                    <?= Ui::error($errors, 'location') ?>
                </div>
                <div class="<?= Ui::fieldClass($errors, 'website_url') ?>">
                    <label class="brix-a-label" for="website-url">Website</label>
                    <input class="brix-a-input" type="url" id="website-url" name="website_url" value="<?= e($story['website_url']) ?>" maxlength="255" placeholder="https://"<?= Ui::invalid($errors, 'website_url') ?>>
                    <?= Ui::error($errors, 'website_url') ?>
                </div>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'summary') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="summary">Summary</label>
                    <span class="brix-a-counter" data-counter-for="summary"></span>
                </div>
                <textarea class="brix-a-input" id="summary" name="summary" rows="3" maxlength="400" placeholder="One or two sentences on the story, for cards and search results"<?= Ui::counter(400) ?><?= Ui::invalid($errors, 'summary') ?>><?= e($story['summary']) ?></textarea>
                <?= Ui::error($errors, 'summary') ?>
            </div>
        </div>

        <div class="brix-a-card brix-a-card--pad">
            <h2 class="brix-a-h2 brix-a-section-title">The story</h2>
            <p class="brix-a-help brix-a-section-help">Write each part in plain language. Sections left empty are hidden on the site.</p>
            <?php foreach (CaseStudy::SECTIONS as $field => $label): ?>
                <?= Ui::editor($field, $label, (string) ($story[$field] ?? ''), $errors, '', 8) ?>
            <?php endforeach; ?>
        </div>

        <div class="brix-a-card brix-a-card--pad" id="metrics" tabindex="-1">
            <div class="brix-a-label-row">
                <h2 class="brix-a-h2 brix-a-section-title">Results metrics</h2>
                <span class="brix-a-muted brix-a-small" data-verified-count></span>
            </div>
            <div class="brix-a-alert brix-a-alert--warn brix-a-alert--compact" role="note">
                <?= icon('shield-alert') ?>
                <p><strong>Only metrics marked Verified are published.</strong> Never publish figures the customer has not confirmed.</p>
            </div>
            <div class="brix-a-repeater" data-repeater="metrics">
                <ol class="brix-a-metrics" data-repeater-list>
                    <?php foreach ($metrics as $i => $m): ?>
                        <?php $metricRow((string) $i, $m, (string) ($errors["metrics.$i"] ?? '')); ?>
                    <?php endforeach; ?>
                    <?php if (!$metrics): ?>
                        <?php $metricRow('0', [], ''); ?>
                    <?php endif; ?>
                </ol>
                <template data-repeater-template><?php $metricRow('__i__', [], ''); ?></template>
                <button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-repeater-add><?= icon('plus') ?> Add metric</button>
                <p class="brix-a-help">Example: prefix “₹”, value 1.5, suffix “L”, 1 decimal shows ₹1.5L. Empty rows are ignored.</p>
            </div>
        </div>

        <div class="brix-a-card brix-a-card--pad">
            <h2 class="brix-a-h2 brix-a-section-title">Testimonial</h2>
            <div class="<?= Ui::fieldClass($errors, 'testimonial_quote') ?>">
                <label class="brix-a-label" for="testimonial-quote">Quote</label>
                <textarea class="brix-a-input" id="testimonial-quote" name="testimonial_quote" rows="3" maxlength="2000" placeholder="A quote the customer has approved for publication"<?= Ui::invalid($errors, 'testimonial_quote') ?>><?= e($story['testimonial_quote']) ?></textarea>
                <?= Ui::error($errors, 'testimonial_quote') ?>
            </div>
            <div class="brix-a-grid2">
                <div class="<?= Ui::fieldClass($errors, 'testimonial_author') ?>">
                    <label class="brix-a-label" for="testimonial-author">Name</label>
                    <input class="brix-a-input" id="testimonial-author" name="testimonial_author" value="<?= e($story['testimonial_author']) ?>" maxlength="120"<?= Ui::invalid($errors, 'testimonial_author') ?>>
                    <?= Ui::error($errors, 'testimonial_author') ?>
                </div>
                <div class="<?= Ui::fieldClass($errors, 'testimonial_role') ?>">
                    <label class="brix-a-label" for="testimonial-role">Role</label>
                    <input class="brix-a-input" id="testimonial-role" name="testimonial_role" value="<?= e($story['testimonial_role']) ?>" maxlength="150" placeholder="Founder, Brand"<?= Ui::invalid($errors, 'testimonial_role') ?>>
                    <?= Ui::error($errors, 'testimonial_role') ?>
                </div>
            </div>
        </div>
    </div>

    <aside class="brix-a-compose__side" aria-label="Case study settings">
        <section class="brix-a-panel brix-a-panel--publish" data-publish>
            <h2 class="brix-a-panel__title">Publish</h2>
            <fieldset class="brix-a-segment">
                <legend class="brix-a-sr">Status</legend>
                <?php foreach (['draft' => 'Draft', 'published' => 'Publish', 'scheduled' => 'Schedule'] as $value => $label): ?>
                    <label class="brix-a-segment__opt">
                        <input type="radio" name="status" id="status-<?= e($value) ?>" value="<?= e($value) ?>"<?= Ui::checked($status === $value) ?> data-publish-status>
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>
            <?= Ui::error($errors, 'status') ?>
            <div class="<?= Ui::fieldClass($errors, 'published_at') ?> brix-a-publish-date" data-publish-date<?= $status === 'draft' ? ' hidden' : '' ?>>
                <label class="brix-a-label" for="published_at" data-publish-date-label><?= $status === 'scheduled' ? 'Go live on' : 'Publish date' ?></label>
                <input class="brix-a-input" type="datetime-local" id="published_at" name="published_at" value="<?= e($story['published_at']) ?>"<?= Ui::invalid($errors, 'published_at') ?>>
                <p class="brix-a-help" data-publish-hint><?= $status === 'scheduled' ? 'The story goes live at this time (site time zone).' : 'Leave empty to publish now.' ?></p>
                <?= Ui::error($errors, 'published_at') ?>
            </div>
            <div class="brix-a-panel__buttons">
                <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--block" data-publish-submit
                        data-label-draft="Save draft" data-label-published="<?= $isLive ? 'Update' : 'Publish' ?>" data-label-scheduled="Schedule">
                    <?= $status === 'draft' ? 'Save draft' : ($status === 'scheduled' ? 'Schedule' : ($isLive ? 'Update' : 'Publish')) ?>
                </button>
                <button type="submit" class="brix-a-btn brix-a-btn--ghost brix-a-btn--block" formaction="/admin/case-studies/preview" formtarget="_blank" formnovalidate data-preview>
                    <?= icon('eye') ?> Preview
                </button>
            </div>
            <?php if ($isLive && $saved): ?>
                <a class="brix-a-link brix-a-small" href="<?= e($saved['url']) ?>" target="_blank" rel="noopener"><?= icon('external') ?> View live story</a>
            <?php endif; ?>
            <p class="brix-a-help">Preview opens in a new tab, shows unverified metrics with a label, and does not save.</p>
        </section>

        <section class="brix-a-panel">
            <?= Ui::mediaField('logo_id', 'Brand logo', $logo, 'case-studies', 'Square or wide logo on a plain background.') ?>
        </section>

        <section class="brix-a-panel">
            <?= Ui::mediaField('featured_image_id', 'Featured image', $image, 'case-studies', 'Shown at the top of the story and on cards.') ?>
        </section>

        <section class="brix-a-panel">
            <fieldset class="brix-a-fieldset">
                <legend class="brix-a-panel__title">BRIX COD features used</legend>
                <div class="brix-a-checklist">
                    <?php foreach ($features as $key => $f): ?>
                        <label class="brix-a-check brix-a-check--compact">
                            <input type="checkbox" name="features_used[]" value="<?= e($key) ?>"<?= Ui::checked(in_array((string) $key, $used, true)) ?>>
                            <span><?= e($f['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        </section>

        <section class="brix-a-panel">
            <label class="brix-a-check">
                <input type="checkbox" name="is_featured" value="1"<?= Ui::checked(!empty($story['is_featured'])) ?>>
                <span><strong>Feature this story</strong><span class="brix-a-help">Featured stories show first and on the home page.</span></span>
            </label>
        </section>

        <section class="brix-a-panel">
            <h2 class="brix-a-panel__title">Search engine listing</h2>
            <div class="<?= Ui::fieldClass($errors, 'seo_title') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="seo-title">SEO title</label>
                    <span class="brix-a-counter" data-counter-for="seo-title"></span>
                </div>
                <input class="brix-a-input" id="seo-title" name="seo_title" value="<?= e($story['seo_title']) ?>" maxlength="120" placeholder="Uses “Brand: Headline” when empty"<?= Ui::counter(60) ?><?= Ui::invalid($errors, 'seo_title') ?>>
                <?= Ui::error($errors, 'seo_title') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'meta_description') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="meta-description">Meta description</label>
                    <span class="brix-a-counter" data-counter-for="meta-description"></span>
                </div>
                <textarea class="brix-a-input" id="meta-description" name="meta_description" rows="3" maxlength="320" placeholder="Uses the summary when empty"<?= Ui::counter(160) ?><?= Ui::invalid($errors, 'meta_description') ?>><?= e($story['meta_description']) ?></textarea>
                <?= Ui::error($errors, 'meta_description') ?>
            </div>
            <div class="brix-a-snippet" data-snippet data-host="<?= e($host) ?>" data-path="case-studies" data-suffix=" | <?= e($siteName) ?>"
                 data-title="seo-title" data-title-fallback="brand-name,title" data-desc="meta-description" data-desc-fallback="summary" data-slug="slug">
                <p class="brix-a-snippet__label">Google preview</p>
                <span class="brix-a-snippet__site"><span class="brix-a-snippet__fav"><?= brand_mark() ?></span><span><span class="brix-a-snippet__name"><?= e($siteName) ?></span><span class="brix-a-snippet__url" data-snippet-url><?= e($host) ?> › case-studies › <?= e($story['slug']) ?></span></span></span>
                <span class="brix-a-snippet__title" data-snippet-title><?= e($story['seo_title'] ?: trim($story['brand_name'] . ': ' . $story['title'], ': ')) ?> | <?= e($siteName) ?></span>
                <span class="brix-a-snippet__desc" data-snippet-desc><?= e(($story['meta_description'] ?: $story['summary']) ?: 'The meta description appears here.') ?></span>
            </div>
        </section>

        <?php if (!$isNew): ?>
            <section class="brix-a-panel brix-a-panel--danger">
                <h2 class="brix-a-panel__title">Delete case study</h2>
                <p class="brix-a-help">Removes the story and its metrics. This cannot be undone.</p>
                <button type="submit" form="brix-a-delete-form" class="brix-a-btn brix-a-btn--danger-ghost brix-a-btn--sm"><?= icon('trash') ?> Delete this story</button>
            </section>
        <?php endif; ?>
    </aside>
</form>

<?php if (!$isNew): ?>
    <form id="brix-a-delete-form" method="post" action="/admin/case-studies/<?= $id ?>/delete" data-confirm="Delete the <?= e($saved['brand_name'] ?? $story['brand_name']) ?> story and its metrics for good? This cannot be undone." hidden>
        <?= csrf_field() ?>
    </form>
<?php endif; ?>
