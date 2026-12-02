<?php
/** @var array $post */
$sizes = '(max-width: 720px) 100vw, (max-width: 1100px) 50vw, 400px';
?>
<article class="brix-post-card" data-reveal>
  <div class="brix-post-card__media">
    <?= $post['image'] ? picture($post['image'], 'brix-post-card__img', false, $sizes) : partial('cover', ['seed' => $post['slug'], 'label' => $post['category_name'] ?? '', 'slug' => $post['category_slug'] ?? '']) ?>
  </div>
  <div class="brix-post-card__body">
    <div class="brix-post-card__meta">
      <?php if (!empty($post['category_slug'])): ?>
      <a class="brix-chip brix-chip--link" href="/blog/category/<?= e($post['category_slug']) ?>"><?= e($post['category_name']) ?></a>
      <?php endif; ?>
      <span class="brix-meta"><?= icon('clock') ?> <?= (int) $post['reading_time'] ?> min read</span>
    </div>
    <h3 class="brix-post-card__title"><a href="<?= e($post['url']) ?>"><?= e($post['title']) ?></a></h3>
    <p class="brix-post-card__excerpt"><?= e(str_excerpt((string) $post['excerpt'], 150)) ?></p>
    <div class="brix-post-card__foot">
      <time datetime="<?= e(iso_date($post['published_at'])) ?>"><?= e(format_date($post['published_at'])) ?></time>
      <span class="brix-post-card__go" aria-hidden="true">Read <?= icon('arrow-up-right') ?></span>
    </div>
  </div>
</article>
