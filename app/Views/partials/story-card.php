<?php
/** @var array $story  metrics are verified-only here */
$initials = strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N} ]/u', '', $story['brand_name']) ?: 'B', 0, 2));
$lead = !empty($lead);
?>
<article class="brix-story-card<?= $lead ? ' brix-story-card--lead' : '' ?>" data-reveal>
  <div class="brix-story-card__media">
    <?= $story['image'] ? picture($story['image'], 'brix-story-card__img', false, '(max-width: 900px) 100vw, 640px') : partial('cover', ['seed' => $story['slug'], 'label' => $story['industry'], 'icon' => 'store']) ?>
  </div>
  <div class="brix-story-card__body">
    <div class="brix-story-card__brand">
      <span class="brix-story-card__logo">
        <?= $story['logo'] ? picture($story['logo'], '', false, '56px') : '<span>' . e($initials) . '</span>' ?>
      </span>
      <span>
        <b><?= e($story['brand_name']) ?></b>
        <?php if ($story['industry'] !== ''): ?><small><?= e($story['industry']) ?><?= $story['location'] !== '' ? ' · ' . e($story['location']) : '' ?></small><?php endif; ?>
      </span>
    </div>
    <h3 class="brix-story-card__title"><a href="<?= e($story['url']) ?>"><?= e($story['title']) ?></a></h3>
    <?php if ($story['summary'] !== ''): ?><p class="brix-story-card__summary"><?= e($story['summary']) ?></p><?php endif; ?>
    <?php if (!empty($story['metrics'])): ?>
    <dl class="brix-story-card__metrics">
      <?php foreach (array_slice($story['metrics'], 0, 3) as $m): ?>
      <div>
        <dt><?= e($m['label']) ?></dt>
        <dd data-count="<?= e((string) (float) $m['value']) ?>" data-decimals="<?= (int) $m['decimals'] ?>" data-prefix="<?= e($m['prefix']) ?>" data-suffix="<?= e($m['suffix']) ?>"><?= e($m['prefix'] . number_format((float) $m['value'], (int) $m['decimals']) . $m['suffix']) ?></dd>
      </div>
      <?php endforeach; ?>
    </dl>
    <p class="brix-verified"><?= icon('shield') ?> Results confirmed by <?= e($story['brand_name']) ?></p>
    <?php endif; ?>
    <span class="brix-story-card__go" aria-hidden="true">Read full story <?= icon('arrow-right') ?></span>
  </div>
</article>
