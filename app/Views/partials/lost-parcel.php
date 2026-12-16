<?php
/** The parcel on the error pages: a COD label with the error on it. @var string $code  @var string $reason */
?>
<div class="brix-lost" aria-hidden="true">
  <div class="brix-parcel">
    <?= art('parcel') ?>
    <div class="brix-label">
      <p class="brix-label__top"><b>RTO</b><span>Return to sender</span></p>
      <p class="brix-label__amt"><small><?= e($reason) ?></small><?= e($code) ?></p>
      <?= barcode('error ' . $code, '', 30) ?>
      <p class="brix-label__id">Could not be delivered</p>
    </div>
  </div>
</div>
