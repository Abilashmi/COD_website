<?php
/** @var array $result  @var string $base  @var array $query */
if (($result['pages'] ?? 1) <= 1) {
    return;
}
$query = $query ?? [];
$link = static fn (int $p) => url($base, $query + ['page' => $p > 1 ? $p : null]);
$cur = (int) $result['page'];
$pages = (int) $result['pages'];
$window = array_unique(array_filter([1, $cur - 1, $cur, $cur + 1, $pages], static fn ($p) => $p >= 1 && $p <= $pages));
sort($window);
?>
<nav class="brix-pagination" aria-label="Pagination">
  <?php if ($cur > 1): ?><a class="brix-pagination__step" href="<?= e($link($cur - 1)) ?>" rel="prev"><?= icon('arrow-left') ?> Newer</a><?php else: ?><span class="brix-pagination__step is-off"><?= icon('arrow-left') ?> Newer</span><?php endif; ?>
  <ol>
    <?php $prev = 0; foreach ($window as $p): ?>
      <?php if ($p - $prev > 1): ?><li class="brix-pagination__gap">…</li><?php endif; ?>
      <li><?php if ($p === $cur): ?><span aria-current="page"><?= $p ?></span><?php else: ?><a href="<?= e($link($p)) ?>"><?= $p ?></a><?php endif; ?></li>
    <?php $prev = $p; endforeach; ?>
  </ol>
  <?php if ($cur < $pages): ?><a class="brix-pagination__step" href="<?= e($link($cur + 1)) ?>" rel="next">Older <?= icon('arrow-right') ?></a><?php else: ?><span class="brix-pagination__step is-off">Older <?= icon('arrow-right') ?></span><?php endif; ?>
</nav>
