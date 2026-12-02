<?php
/**
 * @var array $result
 * @var array $counts
 * @var string $status
 * @var string $q
 * @var string $back
 */
use App\Controllers\Admin\Ui;
use App\Models\Blog;

$tabs = ['' => ['All', $counts['total']], 'live' => ['Live', $counts['live']], 'scheduled' => ['Scheduled', $counts['scheduled']], 'draft' => ['Draft', $counts['drafts']]];
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Customer stories. Only metrics you mark as verified are shown on the site.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--primary" href="/admin/case-studies/create"><?= icon('plus') ?> New case study</a>
    </div>
</div>

<section class="brix-a-card">
    <div class="brix-a-listbar">
        <nav class="brix-a-tabs" aria-label="Filter by status">
            <?php foreach ($tabs as $key => [$label, $count]): ?>
                <a class="brix-a-tabs__tab<?= $status === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/case-studies', ['status' => $key, 'q' => $q])) ?>"<?= $status === $key ? ' aria-current="page"' : '' ?>>
                    <?= e($label) ?> <span class="brix-a-tabs__count"><?= (int) $count ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <form class="brix-a-filters" method="get" action="/admin/case-studies" role="search">
            <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
            <label class="brix-a-search">
                <span class="brix-a-sr">Search case studies</span>
                <?= icon('search') ?>
                <input type="search" class="brix-a-input" name="q" value="<?= e($q) ?>" placeholder="Search brand, headline or industry" maxlength="80">
            </label>
            <button type="submit" class="brix-a-btn brix-a-btn--ghost">Search</button>
            <?php if ($q !== ''): ?><a class="brix-a-link" href="<?= e(url('/admin/case-studies', ['status' => $status])) ?>">Clear</a><?php endif; ?>
        </form>
    </div>

    <?php if (!$result['items']): ?>
        <div class="brix-a-empty">
            <span class="brix-a-empty__icon"><?= icon('trophy') ?></span>
            <?php if ($q !== '' || $status !== ''): ?>
                <p>No case studies match these filters.</p>
                <a class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" href="/admin/case-studies">Show all</a>
            <?php else: ?>
                <p>No case studies yet.</p>
                <a class="brix-a-btn brix-a-btn--primary brix-a-btn--sm" href="/admin/case-studies/create"><?= icon('plus') ?> Add the first story</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="brix-a-table-wrap">
            <table class="brix-a-table">
                <thead>
                    <tr>
                        <th scope="col">Brand</th>
                        <th scope="col">Headline</th>
                        <th scope="col">Industry</th>
                        <th scope="col">Status</th>
                        <th scope="col">Updated</th>
                        <th scope="col" class="brix-a-actions"><span class="brix-a-sr">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($result['items'] as $s):
                    $display = Blog::displayStatus($s);
                    $id = (int) $s['id'];
                    $previewUrl = $display === 'Live' ? $s['url'] : '/admin/case-studies/' . $id . '/preview';
                    $isTemplate = str_contains($s['brand_name'] . $s['title'], '[');
                ?>
                    <tr>
                        <td>
                            <div class="brix-a-cell-title">
                                <span class="brix-a-thumb brix-a-thumb--logo"><?php if ($s['logo']): ?><img src="<?= e($s['logo']['path']) ?>" alt="" loading="lazy"><?php else: ?><?= icon('store') ?><?php endif; ?></span>
                                <span>
                                    <a class="brix-a-cell-title__main" href="/admin/case-studies/<?= $id ?>/edit"><?= e($s['brand_name']) ?></a>
                                    <span class="brix-a-cell-title__sub">/case-studies/<?= e($s['slug']) ?><?= $s['is_featured'] ? ' · <span class="brix-a-star">' . icon('star') . ' Featured</span>' : '' ?></span>
                                </span>
                            </div>
                        </td>
                        <td class="brix-a-wrap"><?= e(str_excerpt($s['title'], 90)) ?><?php if ($isTemplate): ?> <span class="brix-a-pill brix-a-pill--draft">Template</span><?php endif; ?></td>
                        <td class="brix-a-muted"><?= $s['industry'] !== '' ? e($s['industry']) : '<span class="brix-a-faint">None</span>' ?></td>
                        <td><?= Ui::pill($display) ?></td>
                        <td class="brix-a-nowrap brix-a-muted" title="<?= e(format_date($s['updated_at'], 'j M Y, g:i a')) ?>"><?= e(time_ago($s['updated_at'])) ?></td>
                        <td class="brix-a-actions">
                            <div class="brix-a-rowactions">
                                <a class="brix-a-iconbtn brix-a-iconbtn--sm" href="/admin/case-studies/<?= $id ?>/edit" aria-label="Edit <?= e($s['brand_name']) ?>" title="Edit"><?= icon('edit') ?></a>
                                <a class="brix-a-iconbtn brix-a-iconbtn--sm" href="<?= e($previewUrl) ?>" target="_blank" rel="noopener" aria-label="<?= $display === 'Live' ? 'View' : 'Preview' ?> <?= e($s['brand_name']) ?> in a new tab" title="<?= $display === 'Live' ? 'View on site' : 'Preview' ?>"><?= icon('eye') ?></a>
                                <form method="post" action="/admin/case-studies/<?= $id ?>/status" class="brix-a-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="back" value="<?= e($back) ?>">
                                    <?php if ($display === 'Draft'): ?>
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Publish the <?= e($s['brand_name']) ?> story now? Only verified metrics will be shown.">Publish</button>
                                    <?php elseif ($display === 'Scheduled'): ?>
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Publish the <?= e($s['brand_name']) ?> story now instead of on its scheduled date?">Publish now</button>
                                    <?php else: ?>
                                        <input type="hidden" name="status" value="draft">
                                        <button type="submit" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-confirm="Unpublish the <?= e($s['brand_name']) ?> story? It will be removed from the site and kept as a draft.">Unpublish</button>
                                    <?php endif; ?>
                                </form>
                                <form method="post" action="/admin/case-studies/<?= $id ?>/delete" class="brix-a-inline" data-confirm="Delete the <?= e($s['brand_name']) ?> story and its metrics for good? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="back" value="<?= e($back) ?>">
                                    <button type="submit" class="brix-a-iconbtn brix-a-iconbtn--sm brix-a-iconbtn--danger" aria-label="Delete <?= e($s['brand_name']) ?>" title="Delete"><?= icon('trash') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer class="brix-a-card__foot">
            <p class="brix-a-muted brix-a-small"><?= number_format($result['total']) ?> stor<?= $result['total'] === 1 ? 'y' : 'ies' ?></p>
            <?= Ui::pagination($result, '/admin/case-studies', ['status' => $status, 'q' => $q]) ?>
        </footer>
    <?php endif; ?>
</section>
