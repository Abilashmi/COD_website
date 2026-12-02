<?php /** @var array $stories  @var array $posts */ ?>
<section class="brix-section brix-stories-sec" id="stories" aria-labelledby="brix-stories-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <div data-reveal>
        <p class="brix-eyebrow"><b>08</b> Customer stories</p>
        <h2 class="brix-h2" id="brix-stories-title">Real stores. <span class="brix-grad">Verified results.</span></h2>
      </div>
      <div data-reveal>
        <p class="brix-lead">How Shopify stores set up Cash on Delivery with BRIX COD, in their own words and with numbers they have confirmed.</p>
        <?php if ($stories): ?><a class="brix-link" href="/case-studies">All customer stories <?= icon('arrow-right') ?></a><?php endif; ?>
      </div>
    </div>

    <?php if ($stories): ?>
    <div class="brix-stories-grid">
      <?php foreach ($stories as $i => $s): ?>
        <?= partial('story-card', ['story' => $s, 'lead' => $i === 0]) ?>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <?= partial('stories-empty') ?>
    <?php endif; ?>

    <?php if ($posts): ?>
    <div class="brix-latest">
      <div class="brix-latest__head" data-reveal>
        <h3 class="brix-h3">From the blog</h3>
        <a class="brix-link" href="/blog">All articles <?= icon('arrow-right') ?></a>
      </div>
      <div class="brix-latest__grid">
        <?php foreach ($posts as $p): ?><?= partial('post-card', ['post' => $p]) ?><?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
