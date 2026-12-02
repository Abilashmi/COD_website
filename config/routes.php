<?php

use App\Controllers\Admin;
use App\Controllers\ApiController;
use App\Controllers\BlogController;
use App\Controllers\CaseStudyController;
use App\Controllers\SeoController;
use App\Controllers\SiteController;
use App\Core\Router;

$r = new Router();

/* ---------------------------------------------------------------- site */
$r->get('/', [SiteController::class, 'home']);
$r->get('/features', [SiteController::class, 'features']);
$r->get('/pricing', [SiteController::class, 'pricing']);
$r->get('/contact', [SiteController::class, 'contact']);
$r->post('/contact', [SiteController::class, 'contactSubmit']);   // no-JS fallback

$r->get('/blog', [BlogController::class, 'index']);
$r->get('/blog/category/{slug}', [BlogController::class, 'category']);
$r->get('/blog/tag/{slug}', [BlogController::class, 'tag']);
$r->get('/blog/{slug}', [BlogController::class, 'show']);

$r->get('/case-studies', [CaseStudyController::class, 'index']);
$r->get('/case-studies/{slug}', [CaseStudyController::class, 'show']);

/* ----------------------------------------------------------------- api */
$r->get('/api/blogs', [ApiController::class, 'blogs']);
$r->get('/api/case-studies', [ApiController::class, 'caseStudies']);
$r->post('/api/enquiries', [ApiController::class, 'enquiries']);

/* ----------------------------------------------------------------- seo */
$r->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$r->get('/robots.txt', [SeoController::class, 'robots']);

/* --------------------------------------------------------------- admin */
$r->get('/admin/login', [Admin\AuthController::class, 'loginForm']);
$r->post('/admin/login', [Admin\AuthController::class, 'login']);
$r->post('/admin/logout', [Admin\AuthController::class, 'logout']);
$r->get('/admin/setup', [Admin\AuthController::class, 'setupForm']);
$r->post('/admin/setup', [Admin\AuthController::class, 'setup']);

$r->get('/admin', [Admin\DashboardController::class, 'index']);

$r->get('/admin/blogs', [Admin\BlogController::class, 'index']);
$r->get('/admin/blogs/create', [Admin\BlogController::class, 'create']);
$r->post('/admin/blogs', [Admin\BlogController::class, 'store']);
$r->post('/admin/blogs/preview', [Admin\BlogController::class, 'previewDraft']);
$r->get('/admin/blogs/{id}/edit', [Admin\BlogController::class, 'edit']);
$r->post('/admin/blogs/{id}', [Admin\BlogController::class, 'update']);
$r->get('/admin/blogs/{id}/preview', [Admin\BlogController::class, 'preview']);
$r->post('/admin/blogs/{id}/status', [Admin\BlogController::class, 'status']);
$r->post('/admin/blogs/{id}/delete', [Admin\BlogController::class, 'destroy']);

$r->get('/admin/categories', [Admin\CategoryController::class, 'index']);
$r->post('/admin/categories', [Admin\CategoryController::class, 'store']);
$r->post('/admin/categories/{id}', [Admin\CategoryController::class, 'update']);
$r->post('/admin/categories/{id}/delete', [Admin\CategoryController::class, 'destroy']);

$r->get('/admin/tags', [Admin\TagController::class, 'index']);
$r->post('/admin/tags/{id}', [Admin\TagController::class, 'update']);
$r->post('/admin/tags/{id}/delete', [Admin\TagController::class, 'destroy']);

$r->get('/admin/case-studies', [Admin\CaseStudyController::class, 'index']);
$r->get('/admin/case-studies/create', [Admin\CaseStudyController::class, 'create']);
$r->post('/admin/case-studies', [Admin\CaseStudyController::class, 'store']);
$r->post('/admin/case-studies/preview', [Admin\CaseStudyController::class, 'previewDraft']);
$r->get('/admin/case-studies/{id}/edit', [Admin\CaseStudyController::class, 'edit']);
$r->post('/admin/case-studies/{id}', [Admin\CaseStudyController::class, 'update']);
$r->get('/admin/case-studies/{id}/preview', [Admin\CaseStudyController::class, 'preview']);
$r->post('/admin/case-studies/{id}/status', [Admin\CaseStudyController::class, 'status']);
$r->post('/admin/case-studies/{id}/delete', [Admin\CaseStudyController::class, 'destroy']);

$r->get('/admin/media', [Admin\MediaController::class, 'index']);
$r->post('/admin/media/upload', [Admin\MediaController::class, 'upload']);
$r->post('/admin/media/{id}', [Admin\MediaController::class, 'update']);
$r->post('/admin/media/{id}/delete', [Admin\MediaController::class, 'destroy']);
$r->get('/admin/api/media', [Admin\MediaController::class, 'apiList']);

$r->get('/admin/enquiries', [Admin\EnquiryController::class, 'index']);
$r->get('/admin/enquiries/export', [Admin\EnquiryController::class, 'export']);
$r->get('/admin/enquiries/{id}', [Admin\EnquiryController::class, 'show']);
$r->post('/admin/enquiries/{id}/status', [Admin\EnquiryController::class, 'status']);
$r->post('/admin/enquiries/{id}/delete', [Admin\EnquiryController::class, 'destroy']);

$r->get('/admin/pricing', [Admin\PlanController::class, 'index']);
$r->post('/admin/pricing', [Admin\PlanController::class, 'update']);

$r->get('/admin/settings', [Admin\SettingsController::class, 'index']);
$r->post('/admin/settings', [Admin\SettingsController::class, 'update']);
$r->post('/admin/settings/account', [Admin\SettingsController::class, 'account']);

$r->notFound(static fn () => abort(404));

return $r;
