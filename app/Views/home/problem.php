<?php
$why = content('why');
$pr = content('problem');
$what = content('what');
?>
<section class="brix-section brix-problem" id="problem" aria-labelledby="brix-problem-title">
  <div class="brix-container">
    <div class="brix-section-head brix-section-head--split">
      <h2 class="brix-h2" id="brix-problem-title" data-reveal><?= e($why['title']) ?></h2>
      <div class="brix-problem__why" data-reveal>
        <?php foreach ($why['paras'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
      </div>
    </div>

    <div class="brix-battle" data-battle="<?= e(json_encode(array_map(static fn ($f) => ['beats' => $f['beats'], 'hint' => $f['hint']], $pr['foes']))) ?>" data-reveal>
      <div class="brix-battle__arena brix-on-black">
        <div class="brix-battle__foe" data-foe>
          <?php foreach ($pr['foes'] as $i => $foe): ?><span data-foe-art="<?= $i ?>"<?= $i ? ' hidden' : '' ?>><?= sprite($foe['sprite']) ?></span><?php endforeach; ?>
          <p class="brix-battle__tag" data-foe-name><?= e($pr['traditional'][0]['title']) ?></p>
        </div>
        <span class="brix-battle__shot" data-shot aria-hidden="true"></span>
        <div class="brix-battle__hero" data-hero><?= sprite('brick') ?></div>
        <p class="brix-battle__say" data-say role="status"><b data-say-title><?= e($pr['traditional'][0]['title']) ?> block the road.</b> <span data-say-text>Pick the BRIX COD power that stops it.</span></p>
      </div>

      <ol class="brix-battle__foes" aria-label="The five COD problems">
        <?php foreach ($pr['traditional'] as $i => $f): ?>
        <li data-foe-row="<?= $i ?>"<?= $i ? '' : ' class="is-now"' ?>>
          <?= sprite($pr['foes'][$i]['sprite']) ?>
          <span><b><?= e($f['title']) ?></b><small><?= e($f['body']) ?></small><em data-beaten hidden></em></span>
        </li>
        <?php endforeach; ?>
      </ol>

      <div class="brix-battle__powers" role="group" aria-label="BRIX COD powers">
        <?php foreach ([3, 1, 4, 0, 2] as $i): $w = $pr['powers'][$i]; // shuffled on purpose ?>
        <button type="button" class="brix-power" data-power="<?= $i ?>">
          <?= sprite($w['sprite']) ?>
          <span><b><?= e($w['title']) ?></b><small><?= e($w['body']) ?></small></span>
        </button>
        <?php endforeach; ?>
      </div>
      <button type="button" class="brix-battle__again brix-link" data-battle-again hidden>Fight again <?= icon('refresh') ?></button>
    </div>

    <div class="brix-what">
      <div class="brix-what__intro" data-reveal>
        <h3 class="brix-h2"><?= e($what['title']) ?></h3>
        <p class="brix-lead"><?= e($what['body']) ?></p>
        <a class="brix-link" href="/features">See every feature in detail <?= icon('arrow-right') ?></a>
      </div>
      <div>
        <p class="brix-what__caption">You can use it to:</p>
        <ul class="brix-wall" data-wall>
          <?php foreach ($what['list'] as $i => $li): ?>
          <li style="--i:<?= count($what['list']) - 1 - $i ?>"><span><?= e($li) ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
