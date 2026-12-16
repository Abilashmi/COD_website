<?php
use App\Models\Media;
use App\Support\Schema;

/** @var string $content */
$seo = $seo ?? [];
$page = $page ?? '';
$siteName = setting('site_name', 'BRIX COD');
$title = !empty($seo['raw_title']) ? $seo['title'] : (($seo['title'] ?? $siteName) . ' | ' . $siteName);
$desc = $seo['description'] ?? setting('default_meta_description');
$path = $seo['canonical'] ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$canonical = abs_url($path);
$ogImage = $seo['image'] ?? null;
if (!$ogImage && ($ogId = (int) setting('og_image_id', '0'))) {
    try { $ogImage = Media::find($ogId)['path'] ?? null; } catch (Throwable) { $ogImage = null; }
}
$ogImage = abs_url($ogImage ?: '/assets/img/og-default.png');
$noindex = !empty($seo['noindex']) || config('env') !== 'production';

$styles = ['css/brix.css'];
$scripts = ['js/brix.js'];
if ($page === 'home') {
    array_push($styles, 'css/home.css', 'css/minis.css');
    array_push($scripts, 'vendor/gsap/gsap.min.js', 'js/stage.js', 'js/minis.js', 'js/home.js', 'js/demo.js');
} else {
    $styles[] = 'css/pages.css';
    if ($page === 'features') {
        $styles[] = 'css/minis.css';
        $scripts[] = 'js/minis.js';
    } elseif ($page === 'contact') {
        $scripts[] = 'js/contact.js';
    }
}
$nonce = e(csp_nonce());
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<script nonce="<?= $nonce ?>">document.documentElement.classList.add('brix-js');</script>
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if ($noindex): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta name="theme-color" content="#000000">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:type" content="<?= e($seo['type'] ?? 'website') ?>">
<meta property="og:title" content="<?= e($seo['title'] ?? $siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($seo['title'] ?? $siteName) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<?php if (!empty($seo['published'])): ?><meta property="article:published_time" content="<?= e(iso_date($seo['published'])) ?>">
<?php endif; ?>
<?php if (!empty($seo['modified'])): ?><meta property="article:modified_time" content="<?= e(iso_date($seo['modified'])) ?>">
<?php endif; ?>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@75..110,400..800&family=Sora:wght@800&display=swap">
<?php foreach ($styles as $s): ?><link rel="stylesheet" href="<?= asset($s) ?>">
<?php endforeach; ?>
<?= Schema::tag(Schema::organization()) ?>
<?php if ($page === 'home'): ?><?= Schema::tag(Schema::website()) ?><?php endif; ?>
<?php if (!empty($seo['schema']['software'])): ?><?= Schema::tag(Schema::software($seo['schema']['software'])) ?><?php endif; ?>
<?php if (!empty($seo['schema']['faq'])): ?><?= Schema::tag(Schema::faq($seo['schema']['faq'])) ?><?php endif; ?>
<?php if (!empty($seo['schema']['post']) && empty($preview)): ?><?= Schema::tag(Schema::blogPosting($seo['schema']['post'])) ?><?php endif; ?>
<?php if (!empty($seo['schema']['story']) && empty($preview)): ?><?= Schema::tag(Schema::caseStudy($seo['schema']['story'])) ?><?php endif; ?>
<?php if (!empty($seo['crumbs']) && empty($preview)): ?><?= Schema::tag(Schema::breadcrumbs($seo['crumbs'])) ?><?php endif; ?>
</head>
<body class="brix-body brix-page-<?= e($page ?: 'default') ?>">
<a class="brix-skip" href="#main">Skip to content</a>
<?php if (!empty($preview)): ?>
<div class="brix-preview-bar" role="status"><?= icon('eye') ?> Preview. This page is not published and is hidden from search engines.</div>
<?php endif; ?>
<?= partial('header', ['page' => $page]) ?>
<main id="main" class="brix-main">
<?= $content ?>
</main>
<?= partial('footer') ?>
<?php foreach ($scripts as $s): ?><script src="<?= asset($s) ?>" defer nonce="<?= $nonce ?>"></script>
<?php endforeach; ?>
</body>
</html>
