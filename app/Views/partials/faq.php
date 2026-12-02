<?php
/** @var array $faqs  @var string $id */
$id = $id ?? 'faq';
?>
<div class="brix-faq" data-brix-faq id="<?= e($id) ?>-list">
  <?php foreach ($faqs as $i => $f): ?>
  <div class="brix-faq__item<?= $i === 0 ? ' is-open' : '' ?>" data-faq-item>
    <h3 class="brix-faq__q">
      <button type="button" id="<?= e($id) ?>-q<?= $i ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="<?= e($id) ?>-a<?= $i ?>">
        <span class="brix-faq__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="brix-faq__text"><?= e($f['q']) ?></span>
        <span class="brix-faq__icon" aria-hidden="true"></span>
      </button>
    </h3>
    <div class="brix-faq__a" id="<?= e($id) ?>-a<?= $i ?>" role="region" aria-labelledby="<?= e($id) ?>-q<?= $i ?>">
      <div><p><?= e($f['a']) ?></p></div>
    </div>
  </div>
  <?php endforeach; ?>
  <p class="brix-faq__empty" hidden>No questions match that search. <a href="/contact">Ask us directly</a>.</p>
</div>
