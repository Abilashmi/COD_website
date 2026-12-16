<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Something went wrong | BRIX COD</title>
<link rel="stylesheet" href="<?= asset('css/brix.css') ?>">
<link rel="stylesheet" href="<?= asset('css/pages.css') ?>">
</head>
<body class="brix-body">
<section class="brix-error brix-on-black">
  <div class="brix-container brix-error__inner">
    <?= partial('brick-number', ['number' => '500']) ?>
    <h1 class="brix-h1">Something went wrong on our side.</h1>
    <p class="brix-lead">Please try again in a moment. If it keeps happening, let us know.</p>
    <div class="brix-error__links">
      <a class="brix-btn" href="/"><span>Go to the homepage</span></a>
      <a class="brix-btn brix-btn--ghost" href="/contact"><span>Contact</span></a>
    </div>
  </div>
  <?= partial('scene', ['scene' => 'chase']) ?>
</section>
</body>
</html>
