<?php
/**
 * Create / edit a blog post.
 *
 * @var array $post form values
 * @var array|null $saved the stored post (edit only)
 * @var bool $isNew
 * @var array $errors
 * @var array|null $image media row for the featured image
 * @var array $categories
 * @var array $tagNames
 */
use App\Controllers\Admin\Ui;
use App\Models\Blog;

$id = (int) ($post['id'] ?? 0);
$action = $isNew ? '/admin/blogs' : '/admin/blogs/' . $id;
$status = (string) ($post['status'] ?? 'draft');
$savedStatus = $saved ? Blog::displayStatus($saved) : null;
$isLive = $savedStatus === 'Live';
$slugAuto = ((string) $post['slug'] === '') || ($isNew && (string) $post['slug'] === slugify((string) $post['title']));
$siteName = (string) setting('site_name', 'BRIX COD');
$host = preg_replace('#^https?://#', '', (string) config('url'));
$fieldLabels = [
    'title' => 'Title', 'slug' => 'URL slug', 'excerpt' => 'Excerpt', 'content' => 'Article', 'status' => 'Status',
    'published_at' => 'Publish date', 'author_name' => 'Author name', 'author_role' => 'Author role',
    'reading_time' => 'Reading time', 'tags' => 'Tags', 'seo_title' => 'SEO title', 'meta_description' => 'Meta description',
];
$fieldTargets = ['content' => 'rte-content', 'status' => 'status-draft'];
?>
<form id="brix-a-post-form" class="brix-a-compose" method="post" action="<?= e($action) ?>" data-dirty-check data-media-folder="blogs" novalidate>
    <?= csrf_field() ?>

    <div class="brix-a-compose__main">
        <div class="brix-a-compose__top">
            <a class="brix-a-link" href="/admin/blogs"><?= icon('arrow-left') ?> All blogs</a>
            <?php if ($saved): ?>
                <span class="brix-a-muted brix-a-small"><?= Ui::pill($savedStatus) ?> Last saved <?= e(time_ago($saved['updated_at'])) ?></span>
            <?php endif; ?>
        </div>

        <?php if ($errors): ?>
            <div class="brix-a-alert brix-a-alert--error" role="alert" tabindex="-1" data-error-summary>
                <?= icon('shield-alert') ?>
                <div>
                    <p><strong>The post was not saved.</strong> Please fix <?= count($errors) === 1 ? 'this' : 'these' ?>:</p>
                    <ul>
                        <?php foreach ($errors as $key => $message): ?>
                            <li><a href="#<?= e($fieldTargets[$key] ?? $key) ?>"><?= e(($fieldLabels[$key] ?? ucfirst(str_replace('_', ' ', $key))) . ': ' . $message) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="brix-a-card brix-a-card--pad">
            <div class="<?= Ui::fieldClass($errors, 'title') ?>">
                <label class="brix-a-label" for="title">Title</label>
                <input class="brix-a-input brix-a-input--title" id="title" name="title" value="<?= e($post['title']) ?>" maxlength="200" placeholder="Write a clear, specific headline" required<?= Ui::invalid($errors, 'title') ?>>
                <?= Ui::error($errors, 'title') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'slug') ?>">
                <label class="brix-a-label" for="slug">URL slug</label>
                <div class="brix-a-affix">
                    <span class="brix-a-affix__text">/blog/</span>
                    <input class="brix-a-input" id="slug" name="slug" value="<?= e($post['slug']) ?>" maxlength="170" data-slug-from="title" data-slug-auto="<?= $slugAuto ? '1' : '0' ?>" autocomplete="off" spellcheck="false"<?= Ui::invalid($errors, 'slug') ?>>
                </div>
                <p class="brix-a-help"><?= $isNew ? 'Made from the title until you edit it.' : 'Changing the slug of a live post breaks existing links to it.' ?></p>
                <?= Ui::error($errors, 'slug') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'excerpt') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="excerpt">Excerpt</label>
                    <span class="brix-a-counter" data-counter-for="excerpt"></span>
                </div>
                <textarea class="brix-a-input" id="excerpt" name="excerpt" rows="3" maxlength="400" placeholder="One or two sentences for blog cards and search results"<?= Ui::counter(220) ?><?= Ui::invalid($errors, 'excerpt') ?>><?= e($post['excerpt']) ?></textarea>
                <p class="brix-a-help">Leave empty to use the start of the article.</p>
                <?= Ui::error($errors, 'excerpt') ?>
            </div>
        </div>

        <div class="brix-a-card brix-a-card--pad">
            <?= Ui::editor('content', 'Article', (string) $post['content'], $errors, '', 22) ?>
        </div>
    </div>

    <aside class="brix-a-compose__side" aria-label="Post settings">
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
                <input class="brix-a-input" type="datetime-local" id="published_at" name="published_at" value="<?= e($post['published_at']) ?>"<?= Ui::invalid($errors, 'published_at') ?>>
                <p class="brix-a-help" data-publish-hint><?= $status === 'scheduled' ? 'The post goes live at this time (site time zone).' : 'Leave empty to publish now.' ?></p>
                <?= Ui::error($errors, 'published_at') ?>
            </div>
            <div class="brix-a-panel__buttons">
                <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--block" data-publish-submit
                        data-label-draft="Save draft" data-label-published="<?= $isLive ? 'Update' : 'Publish' ?>" data-label-scheduled="Schedule">
                    <?= $status === 'draft' ? 'Save draft' : ($status === 'scheduled' ? 'Schedule' : ($isLive ? 'Update' : 'Publish')) ?>
                </button>
                <button type="submit" class="brix-a-btn brix-a-btn--ghost brix-a-btn--block" formaction="/admin/blogs/preview" formtarget="_blank" formnovalidate data-preview>
                    <?= icon('eye') ?> Preview
                </button>
            </div>
            <?php if ($isLive && $saved): ?>
                <a class="brix-a-link brix-a-small" href="<?= e($saved['url']) ?>" target="_blank" rel="noopener"><?= icon('external') ?> View live post</a>
            <?php endif; ?>
            <p class="brix-a-help">Preview opens in a new tab and does not save.</p>
        </section>

        <section class="brix-a-panel">
            <?= Ui::mediaField('featured_image_id', 'Featured image', $image, 'blogs', 'Shown at the top of the post and on blog cards. 1600×900 works well.') ?>
        </section>

        <section class="brix-a-panel">
            <div class="brix-a-label-row">
                <label class="brix-a-panel__title" for="category_id">Category</label>
                <a class="brix-a-link brix-a-small" href="/admin/categories">Manage</a>
            </div>
            <select class="brix-a-input brix-a-select" id="category_id" name="category_id">
                <option value="">No category</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= Ui::selected((int) $post['category_id'] === (int) $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </section>

        <section class="brix-a-panel">
            <div class="<?= Ui::fieldClass($errors, 'tags') ?>">
                <label class="brix-a-panel__title" for="tags">Tags</label>
                <input class="brix-a-input" id="tags" name="tags" value="<?= e($post['tags_text']) ?>" list="brix-a-tag-list" placeholder="COD, OTP, Shopify" data-tags autocomplete="off"<?= Ui::invalid($errors, 'tags') ?>>
                <datalist id="brix-a-tag-list">
                    <?php foreach ($tagNames as $t): ?><option value="<?= e($t) ?>"><?php endforeach; ?>
                </datalist>
                <p class="brix-a-help">Separate tags with commas. New tags are created when you save.</p>
                <?= Ui::error($errors, 'tags') ?>
            </div>
        </section>

        <section class="brix-a-panel">
            <h2 class="brix-a-panel__title">Author</h2>
            <div class="<?= Ui::fieldClass($errors, 'author_name') ?>">
                <label class="brix-a-label" for="author_name">Name</label>
                <input class="brix-a-input" id="author_name" name="author_name" value="<?= e($post['author_name']) ?>" maxlength="120" autocomplete="off"<?= Ui::invalid($errors, 'author_name') ?>>
                <?= Ui::error($errors, 'author_name') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'author_role') ?>">
                <label class="brix-a-label" for="author_role">Role</label>
                <input class="brix-a-input" id="author_role" name="author_role" value="<?= e($post['author_role']) ?>" maxlength="120" placeholder="Product team" autocomplete="off"<?= Ui::invalid($errors, 'author_role') ?>>
                <?= Ui::error($errors, 'author_role') ?>
            </div>
        </section>

        <section class="brix-a-panel">
            <h2 class="brix-a-panel__title">Details</h2>
            <div class="<?= Ui::fieldClass($errors, 'reading_time') ?>">
                <label class="brix-a-label" for="reading_time">Reading time (minutes)</label>
                <input class="brix-a-input brix-a-input--short" type="number" min="1" max="120" step="1" id="reading_time" name="reading_time" value="<?= e((string) $post['reading_time']) ?>" placeholder="Auto"<?= Ui::invalid($errors, 'reading_time') ?>>
                <p class="brix-a-help" data-reading-estimate data-source="rte-content">Leave blank to work it out from the article.</p>
                <?= Ui::error($errors, 'reading_time') ?>
            </div>
            <label class="brix-a-check">
                <input type="checkbox" name="is_featured" value="1"<?= Ui::checked(!empty($post['is_featured'])) ?>>
                <span><strong>Feature this post</strong><span class="brix-a-help">The newest featured post leads the blog page.</span></span>
            </label>
        </section>

        <section class="brix-a-panel">
            <h2 class="brix-a-panel__title">Search engine listing</h2>
            <div class="<?= Ui::fieldClass($errors, 'seo_title') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="seo_title">SEO title</label>
                    <span class="brix-a-counter" data-counter-for="seo_title"></span>
                </div>
                <input class="brix-a-input" id="seo_title" name="seo_title" value="<?= e($post['seo_title']) ?>" maxlength="120" placeholder="Uses the title when empty"<?= Ui::counter(60) ?><?= Ui::invalid($errors, 'seo_title') ?>>
                <?= Ui::error($errors, 'seo_title') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'meta_description') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="meta_description">Meta description</label>
                    <span class="brix-a-counter" data-counter-for="meta_description"></span>
                </div>
                <textarea class="brix-a-input" id="meta_description" name="meta_description" rows="3" maxlength="320" placeholder="Uses the excerpt when empty"<?= Ui::counter(160) ?><?= Ui::invalid($errors, 'meta_description') ?>><?= e($post['meta_description']) ?></textarea>
                <?= Ui::error($errors, 'meta_description') ?>
            </div>
            <div class="brix-a-snippet" data-snippet data-host="<?= e($host) ?>" data-path="blog" data-suffix=" | <?= e($siteName) ?>"
                 data-title="seo_title" data-title-fallback="title" data-desc="meta_description" data-desc-fallback="excerpt" data-slug="slug">
                <p class="brix-a-snippet__label">Google preview</p>
                <span class="brix-a-snippet__site"><span class="brix-a-snippet__fav"><?= brand_mark() ?></span><span><span class="brix-a-snippet__name"><?= e($siteName) ?></span><span class="brix-a-snippet__url" data-snippet-url><?= e($host) ?> › blog › <?= e($post['slug']) ?></span></span></span>
                <span class="brix-a-snippet__title" data-snippet-title><?= e(($post['seo_title'] ?: $post['title']) ?: 'Post title') ?> | <?= e($siteName) ?></span>
                <span class="brix-a-snippet__desc" data-snippet-desc><?= e(($post['meta_description'] ?: $post['excerpt']) ?: 'The meta description appears here.') ?></span>
            </div>
        </section>

        <?php if (!$isNew): ?>
            <section class="brix-a-panel brix-a-panel--danger">
                <h2 class="brix-a-panel__title">Delete post</h2>
                <p class="brix-a-help">Removes the post and its tag links. This cannot be undone.</p>
                <button type="submit" form="brix-a-delete-form" class="brix-a-btn brix-a-btn--danger-ghost brix-a-btn--sm"><?= icon('trash') ?> Delete this post</button>
            </section>
        <?php endif; ?>
    </aside>
</form>

<?php if (!$isNew): ?>
    <form id="brix-a-delete-form" method="post" action="/admin/blogs/<?= $id ?>/delete" data-confirm="Delete “<?= e($saved['title'] ?? $post['title']) ?>” for good? This cannot be undone." hidden>
        <?= csrf_field() ?>
    </form>
<?php endif; ?>
