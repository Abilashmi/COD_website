<?php
/**
 * A big number built from bricks. Decorative: say the same thing in text next to it.
 * @var string $number
 */
$glyphs = [
    '0' => ['.###.', '#...#', '#...#', '#...#', '#...#', '#...#', '.###.'],
    '1' => ['..#..', '.##..', '..#..', '..#..', '..#..', '..#..', '.###.'],
    '4' => ['#...#', '#...#', '#...#', '#####', '....#', '....#', '....#'],
    '5' => ['#####', '#....', '####.', '....#', '....#', '#...#', '.###.'],
    '9' => ['.###.', '#...#', '#...#', '.####', '....#', '#...#', '.###.'],
];
?>
<div class="brix-num" aria-hidden="true">
  <?php foreach (str_split($number) as $d => $digit): foreach ($glyphs[$digit] ?? [] as $y => $row): for ($x = 0; $x < 5; $x++): if ($row[$x] !== '#') continue;
      $col = $d * 6 + $x; ?><i style="grid-area:<?= $y + 1 ?>/<?= $col + 1 ?>;--t:<?= (6 - $y) * 3 + $col ?>"></i><?php endfor; endforeach; endforeach; ?>
</div>
