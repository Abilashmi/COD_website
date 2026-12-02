<?php
/**
 * @var array $result
 * @var array $counts
 * @var array $categories
 * @var string $status
 * @var string $q
 * @var int $categoryId
 * @var string $back
 */
use App\Controllers\Admin\Ui;
use App\Models\Blog;

$tabs = ['' => ['All', $counts['total']], 'live' => ['Live', $counts['live']], 'scheduled' => ['Scheduled', $counts['scheduled']], 'draft' => ['Draft', $counts['drafts']]];
$filters = ['status' => $status, 'q' => $q, 'category' => $categoryId ?: null];
$filtered = $q !== '' || $categoryId;
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Articles for the BRIX COD blog. Scheduled posts go live on their date automatically.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--ghost" href="/admin/categories"><?= icon('layers') ?> Categories</a>
        <a class="brix-a-btn brix-a-btn--primary" href="/admin/blogs/create"><?= icon('plus') ?> New blog</a>
    </div>
</div>

<section class="brix-a-card">
    <div class="brix-a-listbar">
        <nav class="brix-a-tabs" aria-label="Filter by status">
            <?php foreach ($tabs as $key => [$label, $count]): ?>
                <a class="brix-a-tabs__tab<?= $status === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/blogs', ['status' => $key, 'q' => $q, 'category' => $categoryId ?: null])) ?>"<?= $status === $key ? ' aria-current="page"' : '' ?>>
                    <?= e($label) ?> <span class="brix-a-tabs__count"><?= (int) $count ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <form class="brix-a-filters" method="get" action="/admin/blogs" role="search">
            <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
            <label class="brix-a-search">
                <span class="brix-a-sr">Search blogs</span>
                <?= icon('search') ?>
                <input type="search" class="brix-a-input" name="q" value="<?= e($q) ?>" placeholder="Search title or slug" maxlength="80">
            </label>
            <label class="brix-a-sr" for="filter-category">Category</label>
            <select class="brix-a-input brix-a-select" id="filter-category" name="category" data-autosubmit>
                <option value="">All categories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= Ui::selected($categoryId === (int) $c['id']) ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="brix-a-btn brix-a-btn--ghost">Filter</button>
            <?php if ($filtered): ?><a class="brix-a-link" href="<?= e(url('/admin/blogs', ['status' => $status])) ?>">Clear</a><?php endif; ?>
        </form>
    </div>

    <?php if (!$result['items']): ?>
        <div class="brix-a-empty">
            <span class="brix-a-empty__icon"><?= icon('file') ?></span>
            <?php if ($filtered || $status !== ''): ?>
                <p>No posts match these filters.</p>
                <a class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" href="/admin/blogs">Show all posts</a>
            <?php else: ?>
                <p>No blog posts yet.</p>
                <a class="brix-a-btn brix-a-btn--primary brix-a-btn--sm" href="/admin/blogs/create"><?= icon('plus') ?> Write the first post</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="brix-a-table-wrap">
            <table class="brix-a-table">
                <thead>
                    <tr>
                        <th scope="col">Post</th>
                        <th scope="col">Category</th>
                        <th scope="col">Status</th>
                        <th scope="col">Published</th>
                        <th scope="col">Updated</th>
                        <th scope="col" class="brix-a-actions"><span class="brix-a-sr">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($result['items'] as $post):
                    $display = Blog::displayStatus($post);
                    $id = (int) $post['id'];
                    $previewUrl = $display === 'Live' ? $post['url'] : '/admin/blogs/' . $id . '/preview';
                ?>
                    <tr>
                        <td>
                            <div class="brix-a-cell-title">
                                <span class="brix-a-thumb"><?php if ($post['image']): ?><img src="<?= e($post['image']['path']) ?>" alt="" loading="lazy"><?php else: ?><?= icon('image') ?><?php endif; ?></span>
                                <span>
                                    <a class="brix-a-cell-title__main" href="/admin/blogs/<?= $id ?>/edit"><?= e($post['title']) ?></a>
                                    <span class="brix-a-cell-title__sub">/blog/<?= e($post['slug']) ?><?= $post['is_featured'] ? ' · <span class="brix-a-star">' . icon('star') . ' Featured</span>' : '' ?></span>
                                </span>
                            </div>
                        </td>
                        <td class="brix-a-muted"><?= $post['category_name'] ? e($post['category_name']) : '<span class="brix-a-faint">None</span>' ?></td>
                        <td><?= Ui::pill($display) ?></td>
                        <td class="brix-a-nowrap brix-a-muted"><?= $post['published_at'] ? e(format_date($post['published_at'], $display === 'Scheduled' ? 'j M Y, g:i a' : 'j M Y')) : '—' ?></td>
                        <td class="brix-a-nowrap brix-a-muted" title="<?= e(format_date($post['updated_at'], 'j M Y, g:i a')) ?>"><?= e(time_ago($post['updated_at'])) ?></td>
                        <td class="brix-a-actions">
                            <div class="brix-a-rowactions">
                                <a class="brix-a-iconbtn brix-a-iconbtn--sm" href="/admin/blogs/<?= $id ?>/edit" aria-label="Edit “<?= e($post['title']) ?>”" title="Edit"><?= icon('edit') ?></a>
                                <a class="brix-a-iconbtn brix-a-iconbtn--sm" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener" aria-label="<?= $display === 'Live' ? 'View' : 'Preview' ?> “<?= e($post['title']) ?>” in a new tab" title="<?= $display === 'Live' ? 'View on site' : 'Preview' ?>"><?= icon('eye') ?></a>
                                <form method="post" action="/admin/blogs/<?= $id ?>/status" class="brix-a-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="back" value="<?= e($back) ?>">
                                    <?php if ($display === 'Draft'): ?>
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Publish “<?= e($post['title']) ?>” now? It will be live on the site.">Publish</button>
                                    <?php elseif ($display === 'Scheduled'): ?>
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Publish “<?= e($post['title']) ?>” now instead of on its scheduled date?">Publish now</button>
                                    <?php else: ?>
                                        <input type="hidden" name="status" value="draft">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Unpublish “<?= e($post['title']) ?>”? It will be removed from the site and kept as a draft.">Unpublish</button>
                                    <?php endif; ?>
                                </form>
                                <form method="post" action="/admin/blogs/<?= $id ?>/delete" class="brix-a-inline" data-confirm="Delete “<?= e($post['title']) ?>” for good? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="back" value="<?= e($back) ?>">
                                    <button type="submit" class="brix-a-iconbtn brix-a-iconbtn--sm brix-a-iconbtn--danger" aria-label="Delete “<?= e($post['title']) ?>”" title="Delete"><?= icon('trash') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer class="brix-a-card__foot">
            <p class="brix-a-muted brix-a-small"><?= number_format($result['total']) ?> post<?= $result['total'] === 1 ? '' : 's' ?></p>
            <?= Ui::pagination($result, '/admin/blogs', $filters) ?>
        </footer>
    <?php endif; ?>
</section>
