<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Something went wrong | BRIX COD</title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..110,400..800&display=swap">
<link rel="stylesheet" href="<?= asset('css/brix.css') ?>">
<link rel="stylesheet" href="<?= asset('css/pages.css') ?>">
</head>
<body class="brix-body">
<section class="brix-error brix-on-black">
  <div class="brix-container brix-error__inner">
    <div class="brix-error__copy">
    <h1 class="brix-h1">Something went wrong on our side.</h1>
    <p class="brix-lead">Please try again in a moment. If it keeps happening, let us know.</p>
    <div class="brix-error__links">
      <a class="brix-btn" href="/"><span>Go to the homepage</span></a>
      <a class="brix-btn brix-btn--ghost" href="/contact"><span>Contact</span></a>
    </div>
    </div>
    <?= partial('lost-parcel', ['code' => '500', 'reason' => 'Problem at our end']) ?>
  </div>
</section>
</body>
</html>
