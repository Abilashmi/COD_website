<div class="brix-stories-empty" data-reveal>
  <div class="brix-stories-empty__copy">
    <h3>The first BRIX COD stories are on their way.</h3>
    <p>We publish a customer story only when the store has confirmed every result in it. No made-up numbers, no anonymous claims.</p>
    <a class="brix-btn brix-btn--ghost" href="/contact?topic=story"><span>Share your BRIX COD story</span><?= icon('arrow-right', 'brix-btn__arrow') ?></a>
  </div>
  <div>
    <p class="brix-stories-empty__caption">What every story includes</p>
    <ol class="brix-slots">
      <?php foreach (['Customer introduction', 'Business challenge', 'Problems with the old COD process', 'BRIX COD implementation', 'Verified results', 'Customer testimonial'] as $i => $part): ?>
      <li><b><?= $i + 1 ?></b><?= e($part) ?></li>
      <?php endforeach; ?>
    </ol>
  </div>
</div>
