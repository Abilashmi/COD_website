<?php
/** @var ?array $featured  @var array $result  @var array $categories  @var ?array $category  @var ?array $tag  @var string $q  @var string $base */
$title = $category ? $category['name'] : ($tag ? 'Tagged “' . $tag['name'] . '”' : ($q !== '' ? 'Results for “' . $q . '”' : 'Latest articles'));
?>
<section class="brix-page-hero brix-page-hero--blog">
  <div class="brix-page-hero__bg" aria-hidden="true"></div>
  <div class="brix-container brix-blog-hero">
    <div>
      <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><?php if ($category || $tag): ?><a href="/blog">Blog</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($category['name'] ?? $tag['name']) ?></span><?php else: ?><span aria-current="page">Blog</span><?php endif; ?></nav>
      <p class="brix-eyebrow">Blog</p>
      <h1 class="brix-h1"><?php if ($category): ?><?= e($category['name']) ?><?php elseif ($tag): ?>#<?= e($tag['name']) ?><?php else: ?>Cash on Delivery, <span class="brix-grad">explained.</span><?php endif; ?></h1>
      <p class="brix-lead"><?= e($category['description'] ?? 'Guides on Cash on Delivery for Shopify: OTP checks, COD fees, prepaid discounts, shipping rules and order tracking.') ?></p>
    </div>
    <form class="brix-search" action="/blog" method="get" role="search">
      <?= icon('search') ?>
      <label class="brix-sr" for="blog-q">Search articles</label>
      <input id="blog-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Search articles…" autocomplete="off" data-blog-search>
      <button type="submit" class="brix-btn brix-btn--dark brix-btn--sm"><span>Search</span></button>
    </form>
  </div>
</section>

<section class="brix-section brix-section--tight brix-blog" data-blog-listing data-base="<?= e($base) ?>">
  <div class="brix-container">
    <?php if ($categories): ?>
    <nav class="brix-filter" aria-label="Categories">
      <a class="brix-filter__chip" href="/blog" data-blog-chip="" data-label="Latest articles"<?= !$category && !$tag && $q === '' ? ' aria-current="true"' : '' ?>>All</a>
      <?php foreach ($categories as $c): if ((int) $c['post_count'] === 0) continue; ?>
      <a class="brix-filter__chip" href="/blog/category/<?= e($c['slug']) ?>" data-blog-chip="<?= e($c['slug']) ?>" data-label="<?= e($c['name']) ?>"<?= ($category['id'] ?? null) == $c['id'] ? ' aria-current="true"' : '' ?>><?= e($c['name']) ?> <span><?= (int) $c['post_count'] ?></span></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if ($featured): ?>
    <article class="brix-feature-post" data-blog-featured data-reveal>
      <a class="brix-feature-post__media" href="<?= e($featured['url']) ?>" tabindex="-1" aria-hidden="true">
        <?= $featured['image'] ? picture($featured['image'], '', true, '(max-width: 900px) 100vw, 700px') : partial('cover', ['seed' => $featured['slug'], 'label' => $featured['category_name'] ?? '', 'slug' => $featured['category_slug'] ?? '']) ?>
      </a>
      <div class="brix-feature-post__body">
        <p class="brix-feature-post__kicker"><span class="brix-chip">Featured</span><?php if (!empty($featured['category_slug'])): ?><a class="brix-chip brix-chip--soft brix-chip--link" href="/blog/category/<?= e($featured['category_slug']) ?>"><?= e($featured['category_name']) ?></a><?php endif; ?></p>
        <h2 class="brix-feature-post__title"><a href="<?= e($featured['url']) ?>"><?= e($featured['title']) ?></a></h2>
        <p class="brix-feature-post__excerpt"><?= e($featured['excerpt']) ?></p>
        <p class="brix-feature-post__meta">
          <?php if ($featured['author_name'] !== ''): ?><span class="brix-avatar" aria-hidden="true"><?= e(mb_substr($featured['author_name'], 0, 1)) ?></span><span><?= e($featured['author_name']) ?></span><span aria-hidden="true">·</span><?php endif; ?>
          <time datetime="<?= e(iso_date($featured['published_at'])) ?>"><?= e(format_date($featured['published_at'])) ?></time><span aria-hidden="true">·</span><span><?= (int) $featured['reading_time'] ?> min read</span>
        </p>
        <a class="brix-link" href="<?= e($featured['url']) ?>">Read the article <?= icon('arrow-right') ?></a>
      </div>
    </article>
    <?php endif; ?>

    <div class="brix-blog__head">
      <h2 class="brix-h3" data-listing-title><?= e($title) ?></h2>
      <p class="brix-meta" data-listing-count><?= (int) $result['total'] ?> <?= (int) $result['total'] === 1 ? 'result' : 'results' ?></p>
    </div>

    <div class="brix-post-grid" data-listing-grid aria-live="polite">
      <?php foreach ($result['items'] as $i => $post): ?><?= partial('post-card', ['post' => $post, 'index' => $i]) ?><?php endforeach; ?>
    </div>
    <div class="brix-empty" data-listing-empty<?= $result['total'] > 0 ? ' hidden' : '' ?>>
      <span class="brix-empty__icon"><?= icon('search') ?></span>
      <h3 class="brix-h3">No articles found</h3>
      <p>Try another word, or browse all articles.</p>
      <a class="brix-btn brix-btn--ghost" href="/blog"><span>All articles</span></a>
    </div>
    <div data-listing-pager><?= partial('pagination', ['result' => $result, 'base' => $base, 'query' => ['q' => $q]]) ?></div>
  </div>
</section>

<?= partial('cta') ?>
