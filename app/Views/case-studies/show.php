<?php
use App\Models\CaseStudy;

/** @var array $story  @var array $related  @var bool $preview */
$features = content('features');
$initials = strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N} ]/u', '', $story['brand_name']) ?: 'B', 0, 2));
$chapters = [];
foreach (['introduction' => 'Customer introduction', 'challenge' => 'Business challenge', 'existing_problems' => 'Problems with the existing COD process'] as $k => $label) {
    if (trim(strip_tags((string) ($story[$k] ?? ''))) !== '') $chapters[$k] = $label;
}
$impl = trim(strip_tags((string) ($story['solution'] ?? '') . ($story['implementation'] ?? ''))) !== '' || !empty($story['features']);
if ($impl) $chapters['implementation'] = 'BRIX COD implementation';
if (!empty($story['metrics']) || trim(strip_tags((string) ($story['results'] ?? ''))) !== '') $chapters['results'] = 'Results and metrics';
if (trim((string) ($story['testimonial_quote'] ?? '')) !== '') $chapters['testimonial'] = 'Customer testimonial';
$num = 0;
$ext = install_is_external() ? ' target="_blank" rel="noopener"' : '';
?>
<article class="brix-case">
  <header class="brix-case__hero">
    <div class="brix-case__bg" aria-hidden="true"></div>
    <div class="brix-container brix-case__heroin">
      <div class="brix-case__intro">
        <nav class="brix-crumbs brix-crumbs--light" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/case-studies">Case Studies</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($story['brand_name']) ?></span></nav>
        <div class="brix-case__brand">
          <span class="brix-case__logo"><?= $story['logo'] ? picture($story['logo'], '', true, '72px') : '<span>' . e($initials) . '</span>' ?></span>
          <span>
            <b><?= e($story['brand_name']) ?></b>
            <small><?= e(implode(' · ', array_filter([$story['industry'], $story['location']]))) ?></small>
          </span>
        </div>
        <h1 class="brix-case__title"><?= e($story['title']) ?></h1>
        <?php if ($story['summary'] !== ''): ?><p class="brix-case__summary"><?= e($story['summary']) ?></p><?php endif; ?>
        <?php if ($story['website_url'] !== ''): ?><a class="brix-case__site" href="<?= e($story['website_url']) ?>" target="_blank" rel="noopener nofollow"><?= icon('external') ?> Visit <?= e(parse_url($story['website_url'], PHP_URL_HOST) ?: $story['website_url']) ?></a><?php endif; ?>
      </div>
      <?php if ($story['image']): ?><figure class="brix-case__image"><?= picture($story['image'], '', true, '(max-width: 900px) 100vw, 560px') ?></figure><?php endif; ?>
    </div>
  </header>

  <div class="brix-container brix-case__layout">
    <aside class="brix-case__nav" aria-label="Story chapters">
      <p>The story</p>
      <ol>
        <?php $i = 0; foreach ($chapters as $id => $label): $i++; ?><li><a href="#ch-<?= e($id) ?>"><span><?= str_pad((string) $i, 2, '0', STR_PAD_LEFT) ?></span><?= e($label) ?></a></li><?php endforeach; ?>
        <li><a href="#ch-cta"><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>Try BRIX COD</a></li>
      </ol>
    </aside>

    <div class="brix-case__main">
      <?php foreach (['introduction', 'challenge', 'existing_problems'] as $k): if (!isset($chapters[$k])) continue; $num++; ?>
      <section class="brix-chapter" id="ch-<?= $k ?>" data-reveal>
        <p class="brix-chapter__num"><?= str_pad((string) $num, 2, '0', STR_PAD_LEFT) ?></p>
        <h2 class="brix-chapter__title"><?= e($chapters[$k]) ?></h2>
        <div class="brix-prose"><?= $story[$k] /* sanitised on save */ ?></div>
      </section>
      <?php endforeach; ?>

      <?php if (isset($chapters['implementation'])): $num++; ?>
      <section class="brix-chapter" id="ch-implementation" data-reveal>
        <p class="brix-chapter__num"><?= str_pad((string) $num, 2, '0', STR_PAD_LEFT) ?></p>
        <h2 class="brix-chapter__title">BRIX COD implementation</h2>
        <?php if (trim(strip_tags((string) $story['solution'])) !== ''): ?><div class="brix-prose"><?= $story['solution'] ?></div><?php endif; ?>
        <?php if (trim(strip_tags((string) $story['implementation'])) !== ''): ?><div class="brix-prose"><?= $story['implementation'] ?></div><?php endif; ?>
        <?php if (!empty($story['features'])): ?>
        <p class="brix-chapter__sub">Features used</p>
        <ul class="brix-case__features">
          <?php foreach ($story['features'] as $fk): if (!isset($features[$fk])) continue; ?>
          <li><a href="/features#feature-<?= e($fk) ?>"><span><?= icon($features[$fk]['icon']) ?></span><?= e($features[$fk]['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </section>
      <?php endif; ?>

      <?php if (isset($chapters['results'])): $num++; ?>
      <section class="brix-chapter" id="ch-results" data-reveal>
        <p class="brix-chapter__num"><?= str_pad((string) $num, 2, '0', STR_PAD_LEFT) ?></p>
        <h2 class="brix-chapter__title">Results and metrics</h2>
        <?php if (!empty($story['metrics'])): ?>
        <dl class="brix-metrics">
          <?php foreach ($story['metrics'] as $m): $verified = (int) $m['is_verified'] === 1; ?>
          <div class="brix-metric<?= $verified ? '' : ' brix-metric--unverified' ?>">
            <dd<?= $verified ? ' data-count="' . e((string) (float) $m['value']) . '" data-decimals="' . (int) $m['decimals'] . '" data-prefix="' . e($m['prefix']) . '" data-suffix="' . e($m['suffix']) . '"' : '' ?>><?= e($m['prefix'] . number_format((float) $m['value'], (int) $m['decimals']) . $m['suffix']) ?></dd>
            <dt><?= e($m['label']) ?></dt>
            <?php if ($m['description'] !== ''): ?><p><?= e($m['description']) ?></p><?php endif; ?>
            <?php if (!$verified): ?><span class="brix-metric__flag"><?= icon('eye') ?> Not verified. Hidden on the live site.</span><?php endif; ?>
          </div>
          <?php endforeach; ?>
        </dl>
        <?php $anyVerified = (bool) array_filter($story['metrics'], static fn ($m) => (int) $m['is_verified'] === 1); ?>
        <?php if ($anyVerified): ?><p class="brix-verified"><?= icon('shield') ?> Figures confirmed by <?= e($story['brand_name']) ?></p><?php endif; ?>
        <?php endif; ?>
        <?php if (trim(strip_tags((string) $story['results'])) !== ''): ?><div class="brix-prose"><?= $story['results'] ?></div><?php endif; ?>
      </section>
      <?php endif; ?>

      <?php if (isset($chapters['testimonial'])): $num++; ?>
      <section class="brix-chapter brix-chapter--quote" id="ch-testimonial" data-reveal>
        <p class="brix-chapter__num"><?= str_pad((string) $num, 2, '0', STR_PAD_LEFT) ?></p>
        <figure class="brix-quote">
          <?= icon('quote', 'brix-quote__mark') ?>
          <blockquote><p><?= e($story['testimonial_quote']) ?></p></blockquote>
          <?php if ($story['testimonial_author'] !== ''): ?><figcaption><b><?= e($story['testimonial_author']) ?></b><?php if ($story['testimonial_role'] !== ''): ?><span><?= e($story['testimonial_role']) ?></span><?php endif; ?></figcaption><?php endif; ?>
        </figure>
      </section>
      <?php endif; ?>

      <section class="brix-case__cta" id="ch-cta">
        <div>
          <p class="brix-eyebrow brix-eyebrow--light">Your store next</p>
          <h2>Run COD like <?= e($story['brand_name']) ?>.</h2>
          <p>A quick COD form, OTP checks for India, fees, shipping rules and a clear view of every order.</p>
        </div>
        <div class="brix-article__cta-actions">
          <a class="brix-btn brix-btn--light" href="<?= e(install_url()) ?>"<?= $ext ?>><span>Install BRIX COD Free</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
          <a class="brix-btn brix-btn--outline-light" href="/features"><span>See every feature</span></a>
        </div>
      </section>
    </div>
  </div>
</article>

<?php if ($related): ?>
<section class="brix-section brix-section--wash brix-section--tight" aria-labelledby="brix-rel-stories">
  <div class="brix-container">
    <div class="brix-latest__head brix-related-head">
      <h2 class="brix-h2" id="brix-rel-stories">More customer stories</h2>
      <a class="brix-link" href="/case-studies">All stories <?= icon('arrow-right') ?></a>
    </div>
    <div class="brix-stories-grid">
      <?php foreach ($related as $r): ?><?= partial('story-card', ['story' => $r]) ?><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
