<?php
/** @var array $post  @var array $toc  @var array $related  @var array $latest  @var bool $preview */
$shareUrl = abs_url($post['url']);
$shareText = $post['title'];
$enc = static fn ($s) => rawurlencode((string) $s);
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<div class="brix-read-progress" data-read-progress aria-hidden="true"></div>
<article class="brix-article" data-article>
  <header class="brix-article__head">
    <div class="brix-article__bg" aria-hidden="true"></div>
    <div class="brix-container brix-article__headin">
      <nav class="brix-crumbs" aria-label="Breadcrumb">
        <a href="/">Home</a><span aria-hidden="true">/</span><a href="/blog">Blog</a>
        <?php if (!empty($post['category_slug'])): ?><span aria-hidden="true">/</span><a href="/blog/category/<?= e($post['category_slug']) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
      </nav>
      <?php if (!empty($post['category_slug'])): ?><a class="brix-chip brix-chip--link" href="/blog/category/<?= e($post['category_slug']) ?>"><?= e($post['category_name']) ?></a><?php endif; ?>
      <h1 class="brix-article__title"><?= e($post['title']) ?></h1>
      <?php if ($post['excerpt'] !== ''): ?><p class="brix-lead brix-article__excerpt"><?= e($post['excerpt']) ?></p><?php endif; ?>
      <div class="brix-article__meta">
        <?php if ($post['author_name'] !== ''): ?>
        <span class="brix-article__author"><span class="brix-avatar" aria-hidden="true"><?= e(mb_substr($post['author_name'], 0, 1)) ?></span><span><b><?= e($post['author_name']) ?></b><?php if (($post['author_role'] ?? '') !== ''): ?><small><?= e($post['author_role']) ?></small><?php endif; ?></span></span>
        <?php endif; ?>
        <span class="brix-meta"><?= icon('calendar') ?> <time datetime="<?= e(iso_date($post['published_at'])) ?>"><?= e(format_date($post['published_at'] ?: date('Y-m-d'))) ?></time></span>
        <span class="brix-meta"><?= icon('clock') ?> <?= (int) $post['reading_time'] ?> min read</span>
      </div>
    </div>
  </header>

  <div class="brix-container">
    <figure class="brix-article__cover">
      <?= $post['image'] ? picture($post['image'], '', true, '(max-width: 1240px) 100vw, 1240px') : partial('cover', ['seed' => $post['slug'], 'label' => $post['category_name'] ?? '', 'slug' => $post['category_slug'] ?? '']) ?>
    </figure>

    <div class="brix-article__layout<?= $toc ? '' : ' brix-article__layout--notoc' ?>">
      <?php if ($toc): ?>
      <aside class="brix-toc" aria-label="Table of contents">
        <details class="brix-toc__box" open>
          <summary>On this page</summary>
          <ol data-toc>
            <?php foreach ($toc as $item): ?><li class="brix-toc__l<?= (int) $item['level'] ?>"><a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a></li><?php endforeach; ?>
          </ol>
        </details>
      </aside>
      <?php endif; ?>

      <div class="brix-article__main">
        <div class="brix-prose"><?= $post['content_html'] /* sanitised on save by HtmlSanitizer */ ?></div>

        <?php if (!empty($post['tags'])): ?>
        <ul class="brix-article__tags" aria-label="Tags">
          <?php foreach ($post['tags'] as $t): ?><li><a class="brix-chip brix-chip--soft brix-chip--link" href="/blog/tag/<?= e($t['slug']) ?>">#<?= e($t['name']) ?></a></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <div class="brix-share" aria-label="Share this article">
          <span class="brix-share__label">Share</span>
          <a href="https://twitter.com/intent/tweet?url=<?= $enc($shareUrl) ?>&amp;text=<?= $enc($shareText) ?>" target="_blank" rel="noopener" aria-label="Share on X"><?= icon('x-social') ?></a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $enc($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><?= icon('linkedin') ?></a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $enc($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><?= icon('facebook') ?></a>
          <a href="https://wa.me/?text=<?= $enc($shareText . ' ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><?= icon('whatsapp') ?></a>
          <button type="button" data-copy-link="<?= e($shareUrl) ?>"><?= icon('link') ?> <span data-copy-label>Copy link</span></button>
        </div>

        <aside class="brix-article__cta">
          <div>
            <p class="brix-eyebrow brix-eyebrow--light">BRIX COD</p>
            <h2>Make Cash on Delivery easy for your shoppers.</h2>
            <p>A quick COD form, OTP checks for India, and a clear view of every order.</p>
          </div>
          <div class="brix-article__cta-actions">
            <a class="brix-btn brix-btn--light" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
            <a class="brix-btn brix-btn--outline-light" href="/features"><span>Explore BRIX COD</span></a>
          </div>
        </aside>
      </div>

      <aside class="brix-article__side" aria-label="Latest articles">
        <?php if ($latest): ?>
        <p class="brix-article__side-title">Latest articles</p>
        <ol class="brix-mini-list">
          <?php foreach ($latest as $l): ?>
          <li><a href="<?= e($l['url']) ?>"><b><?= e($l['title']) ?></b><small><?= e(format_date($l['published_at'])) ?> · <?= (int) $l['reading_time'] ?> min</small></a></li>
          <?php endforeach; ?>
        </ol>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="brix-section brix-section--wash brix-section--tight" aria-labelledby="brix-related-title">
  <div class="brix-container">
    <div class="brix-latest__head brix-related-head">
      <h2 class="brix-h2" id="brix-related-title">Related articles</h2>
      <a class="brix-link" href="/blog">All articles <?= icon('arrow-right') ?></a>
    </div>
    <div class="brix-post-grid brix-post-grid--3">
      <?php foreach ($related as $r): ?><?= partial('post-card', ['post' => $r]) ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
