<?php
/**
 * Illustrations for the public site: things from a COD order, drawn in two
 * colours. [viewBox, markup]. Use var(--fg) and var(--bg) only, never a grey.
 * Draw one with art('parcel').
 */
$F = 'var(--fg)';
$B = 'var(--bg)';

return [
    'parcel' => ['0 0 320 268', "
        <path d='M4 64 44 18h272l-40 46z' fill='$B' stroke='$F' stroke-width='4'/>
        <path d='m120 64 40-46h40l-40 46z' fill='$F'/>
        <path d='M2 64h274v202H2z' fill='$F'/>
        <path d='m283 62 35-41v194l-35 48z' fill='$F'/>
        <path d='M120 64h40v42l-6.700-6-6.700 6-6.600-6-6.700 6-6.600-6-6.700 6z' fill='$B'/>"],

    'returned' => ['0 0 320 268', "
        <path d='M4 64 44 18h272l-40 46z' fill='$B' stroke='$F' stroke-width='4'/>
        <path d='m120 64 40-46h40l-40 46z' fill='$F'/>
        <path d='M2 64h274v202H2z' fill='$F'/>
        <path d='m283 62 35-41v194l-35 48z' fill='$F'/>
        <path d='M222 176h-92a30 30 0 0 1 0-60h84' stroke='$B' stroke-width='14' transform='translate(-32 22)'/>
        <path d='m196 112 26 26-26 26' stroke='$B' stroke-width='14' transform='matrix(-1 0 0 1 298 60)'/>"],

    'door' => ['0 0 200 340', "
        <path d='M12 336V12h176v324' stroke='$F' stroke-width='5'/>
        <path d='M26 26h148v310H26z' fill='$F'/>
        <g class='brix-art__leaf'>
          <path d='M26 26h148v310H26z' fill='$B' stroke='$F' stroke-width='4'/>
          <path d='M46 110h44v84H46zm64 0h44v84h-44zM46 216h44v92H46zm64 0h44v92h-44z' stroke='$F' stroke-width='3.500'/>
          <text x='100' y='82' fill='$F' font-size='38' font-weight='700' text-anchor='middle'>12</text>
          <circle cx='160' cy='204' r='7' fill='$F'/>
        </g>
        <path d='M2 336h196' stroke='$F' stroke-width='6'/>"],

    'cash' => ['0 0 320 240', "
        <g transform='rotate(-9 160 120)'><rect x='42' y='66' width='236' height='118' rx='8' fill='$B' stroke='$F' stroke-width='5'/></g>
        <g transform='rotate(4 160 120)'>
          <rect x='34' y='62' width='252' height='124' rx='8' fill='$F'/>
          <rect x='46' y='74' width='228' height='100' rx='3' stroke='$B' stroke-width='3'/>
          <circle cx='160' cy='124' r='34' fill='$B'/>
          <path d='M147 108h26M147 119h26M147 108h7c15 0 15 21 0 21h-7l18 17' stroke='$F' stroke-width='5'/>
          <path d='M66 92h24M66 156h24M230 92h24M230 156h24' stroke='$B' stroke-width='7'/>
        </g>"],

    'note' => ['0 0 200 100', "
        <rect x='2' y='2' width='196' height='96' rx='7' fill='$B' stroke='$F' stroke-width='4'/>
        <rect x='12' y='12' width='176' height='76' rx='2' stroke='$F' stroke-width='2.500'/>
        <circle cx='100' cy='50' r='26' fill='$F'/>
        <path d='M90 38h20M90 46.500h20M90 38h5.500c11.500 0 11.500 16 0 16H90l14 13' stroke='$B' stroke-width='4'/>
        <path d='M26 26h18M26 74h18M156 26h18M156 74h18' stroke='$F' stroke-width='5.500'/>"],

    'kurta' => ['0 0 200 230', "
        <path d='M76 20 40 36 10 112l30 13 14-32-6 121h104l-6-121 14 32 30-13-30-76-36-16q-24 18-48 0z' fill='$F'/>
        <path d='M86 27v62h28V27' stroke='$B' stroke-width='3'/>
        <path d='M100 35v52' stroke='$B' stroke-width='3'/>
        <path d='M100 46h.1M100 60h.1M100 74h.1' stroke='$B' stroke-width='7'/>
        <path d='M49 198h102M50 188h100' stroke='$B' stroke-width='3'/>
        <path d='m16 100 29 12M184 100l-29 12' stroke='$B' stroke-width='3'/>
        <path d='M54 93v-26M146 93v-26' stroke='$B' stroke-width='2.500'/>"],

    'otp' => ['0 0 320 240', "
        <rect x='62' y='12' width='112' height='224' rx='18' fill='$F'/>
        <rect x='74' y='34' width='88' height='180' rx='4' fill='$B'/>
        <path d='M104 23h28' stroke='$B' stroke-width='5'/>
        <path d='M86 60h44M86 76h64' stroke='$F' stroke-width='6'/>
        <rect x='86' y='168' width='64' height='26' rx='6' fill='$F'/>
        <path d='M112 96h160a12 12 0 0 1 12 12v40a12 12 0 0 1-12 12H148l-22 20v-20h-14a12 12 0 0 1-12-12v-40a12 12 0 0 1 12-12z' fill='$F' stroke='$B' stroke-width='6'/>
        <text x='192' y='139' fill='$B' font-size='32' font-weight='700' letter-spacing='4' text-anchor='middle'>482 916</text>"],

    'route' => ['0 0 320 240', "
        <path d='M60 196h150a38 38 0 0 0 0-76H112a34 34 0 0 1 0-68h92' stroke='$F' stroke-width='6' stroke-dasharray='2 16'/>
        <circle cx='52' cy='196' r='17' fill='$B' stroke='$F' stroke-width='9'/>
        <path d='M252 12c-24 0-42 18-42 41 0 30 42 65 42 65s42-35 42-65c0-23-18-41-42-41z' fill='$F'/>
        <path d='m235 53 12 12 22-23' stroke='$B' stroke-width='8'/>
        <path d='M126 84h68v62h-68z' fill='$F' stroke='$B' stroke-width='7'/>
        <path d='M152 84h16v20h-16z' fill='$B'/>"],

    'store' => ['0 0 320 240', "
        <path d='M42 96h236v136H42z' fill='$B' stroke='$F' stroke-width='5'/>
        <path d='M42 14h236l24 62H18z' fill='$F'/>
        <path d='M18 76h56.800a28.400 28.400 0 0 1-56.800 0zm113.600 0h56.800a28.400 28.400 0 0 1-56.800 0zm113.600 0H302a28.400 28.400 0 0 1-56.800 0z' fill='$F' stroke='$F' stroke-width='4'/>
        <path d='M74.800 76h56.800a28.400 28.400 0 0 1-56.800 0zm113.600 0h56.800a28.400 28.400 0 0 1-56.800 0z' fill='$B' stroke='$F' stroke-width='4'/>
        <path d='m94 14-19 62M141 14l-9 62M188 14l9 62M226 14l19 62' stroke='$B' stroke-width='4'/>
        <path d='M66 130h104v66H66z' stroke='$F' stroke-width='5'/>
        <path d='M96 160h44v36H96z' fill='$F'/><path d='M112 160h12v13h-12z' fill='$B'/>
        <path d='M196 130h56v102h-56z' fill='$F'/><circle cx='240' cy='182' r='5' fill='$B'/>
        <path d='M6 232h308' stroke='$F' stroke-width='6'/>"],

    'button' => ['0 0 320 240', "
        <rect x='20' y='66' width='280' height='84' rx='16' fill='$F'/>
        <text x='160' y='119' fill='$B' font-size='32' font-weight='700' text-anchor='middle'>Buy with COD</text>
        <path d='m204 122 22 92 20-30 36-5z' fill='$B' stroke='$F' stroke-width='7'/>"],

    'tag' => ['0 0 320 240', "
        <path d='M40 34h106l132 106a12 12 0 0 1 2 17l-54 66a12 12 0 0 1-17 1L40 112z' fill='$F'/>
        <circle cx='76' cy='70' r='13' fill='$B'/>
        <path d='M76 70C60 34 24 40 10 14' stroke='$F' stroke-width='5'/>
        <g transform='rotate(39 178 144)' stroke='$B' stroke-width='9'><path d='m198 116-40 56'/><circle cx='156' cy='126' r='10'/><circle cx='200' cy='162' r='10'/></g>"],

    'papers' => ['0 0 320 240', "
        <g transform='rotate(-8 160 130)'><path d='M84 26h132v206H84z' fill='$B' stroke='$F' stroke-width='5'/></g>
        <g transform='rotate(3 160 130)'>
          <path d='M96 18h104l40 40v178H96z' fill='$F'/><path d='M200 18v40h40z' fill='$B' stroke='$F' stroke-width='5'/>
          <path d='M118 66h58M118 92h98M118 114h98M118 136h74' stroke='$B' stroke-width='7'/>
          <path d='M118 170h6v42h-6zm12 0h12v42h-12zm18 0h4v42h-4zm10 0h8v42h-8zm16 0h4v42h-4zm10 0h12v42h-12zm18 0h6v42h-6z' fill='$B'/>
        </g>"],

    'mail' => ['0 0 320 240', "
        <path d='M30 48h260v164H30z' fill='$F'/>
        <path d='m34 54 126 92L286 54' stroke='$B' stroke-width='7'/>
        <path d='m34 208 88-84M286 208l-88-84' stroke='$B' stroke-width='7'/>
        <circle cx='278' cy='50' r='28' fill='$B' stroke='$F' stroke-width='5'/>
        <path d='m266 50 9 9 16-17' stroke='$F' stroke-width='7'/>"],
];
