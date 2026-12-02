<?php
/**
 * @var array $result paginate() result: page, pages, total
 * @var string $base path, e.g. /admin/blogs
 * @var array $query current filters (empty values are dropped)
 */
$page = (int) ($result['page'] ?? 1);
$pages = (int) ($result['pages'] ?? 1);
if ($pages <= 1) {
    return;
}
$link = static fn (int $p): string => url($base, $query + ['page' => $p > 1 ? $p : null]);
$window = array_unique(array_filter([1, $page - 1, $page, $page + 1, $pages], static fn ($p) => $p >= 1 && $p <= $pages));
sort($window);
?>
<nav class="brix-a-pagination" aria-label="Pagination">
    <?php if ($page > 1): ?>
        <a class="brix-a-pagination__step" href="<?= e($link($page - 1)) ?>" rel="prev"><?= icon('chevron-left') ?><span>Previous</span></a>
    <?php else: ?>
        <span class="brix-a-pagination__step is-disabled" aria-hidden="true"><?= icon('chevron-left') ?><span>Previous</span></span>
    <?php endif; ?>
    <ul>
        <?php $prev = 0; foreach ($window as $p): ?>
            <?php if ($p - $prev > 1): ?><li class="brix-a-pagination__gap" aria-hidden="true">…</li><?php endif; ?>
            <li>
                <?php if ($p === $page): ?>
                    <span class="brix-a-pagination__num is-current" aria-current="page"><?= $p ?></span>
                <?php else: ?>
                    <a class="brix-a-pagination__num" href="<?= e($link($p)) ?>" aria-label="Page <?= $p ?>"><?= $p ?></a>
                <?php endif; ?>
            </li>
        <?php $prev = $p; endforeach; ?>
    </ul>
    <?php if ($page < $pages): ?>
        <a class="brix-a-pagination__step" href="<?= e($link($page + 1)) ?>" rel="next"><span>Next</span><?= icon('chevron-right') ?></a>
    <?php else: ?>
        <span class="brix-a-pagination__step is-disabled" aria-hidden="true"><span>Next</span><?= icon('chevron-right') ?></span>
    <?php endif; ?>
</nav>
