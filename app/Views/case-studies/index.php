<?php
/** @var array $result  @var array $industries  @var string $industry */
$items = $result['items'];
?>
<section class="brix-page-hero brix-page-hero--stories">
  <div class="brix-page-hero__bg" aria-hidden="true"></div>
  <div class="brix-container">
    <nav class="brix-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Case Studies</span></nav>
    <p class="brix-eyebrow">Case studies</p>
    <h1 class="brix-h1">Customer stories, <span class="brix-grad">verified.</span></h1>
    <p class="brix-lead">How Shopify stores run Cash on Delivery with BRIX COD: the challenge, the setup, and only the results each customer has confirmed.</p>
  </div>
</section>

<section class="brix-section brix-section--tight" data-story-listing data-base="/case-studies">
  <div class="brix-container">
    <?php if ($industries): ?>
    <nav class="brix-filter" aria-label="Industries">
      <a class="brix-filter__chip" href="/case-studies" data-story-chip=""<?= $industry === '' ? ' aria-current="true"' : '' ?>>All industries</a>
      <?php foreach ($industries as $ind): ?>
      <a class="brix-filter__chip" href="/case-studies?industry=<?= e($ind['industry_slug']) ?>" data-story-chip="<?= e($ind['industry_slug']) ?>"<?= $industry === $ind['industry_slug'] ? ' aria-current="true"' : '' ?>><?= e($ind['industry']) ?> <span><?= (int) $ind['story_count'] ?></span></a>
      <?php endforeach; ?>
    </nav>
    <p class="brix-meta brix-stories-count" data-listing-count><?= (int) $result['total'] ?> <?= (int) $result['total'] === 1 ? 'result' : 'results' ?></p>
    <?php endif; ?>

    <?php if ($items): ?>
    <div class="brix-stories-grid brix-stories-grid--page" data-listing-grid aria-live="polite">
      <?php foreach ($items as $i => $s): ?><?= partial('story-card', ['story' => $s, 'lead' => $i === 0 && $result['page'] === 1 && $industry === '']) ?><?php endforeach; ?>
    </div>
    <div data-listing-empty hidden></div>
    <div data-listing-pager><?= partial('pagination', ['result' => $result, 'base' => '/case-studies', 'query' => ['industry' => $industry]]) ?></div>
    <?php else: ?>
      <?= partial('stories-empty') ?>
    <?php endif; ?>
  </div>
</section>

<?= partial('cta') ?>
