<?php
/**
 * Admin layout. $bare = true renders the minimal sign-in shell (login, setup).
 *
 * @var string $content rendered page
 * @var string $title
 */
use App\Core\Session;
use App\Models\Media;

$bare = !empty($bare);
$title = (string) ($title ?? 'Admin');
$nav = (string) ($nav ?? '');
$adminName = (string) ($admin['name'] ?? '');
$flashSuccess = Session::flash('success');
$flashError = Session::flash('error');
$items = [
    'dashboard'    => ['Dashboard', '/admin', 'grid'],
    'blogs'        => ['Blogs', '/admin/blogs', 'file'],
    'categories'   => ['Categories', '/admin/categories', 'layers'],
    'tags'         => ['Tags', '/admin/tags', 'hash'],
    'case-studies' => ['Case Studies', '/admin/case-studies', 'trophy'],
    'media'        => ['Media', '/admin/media', 'image'],
    'enquiries'    => ['Enquiries', '/admin/enquiries', 'inbox'],
    'settings'     => ['Settings', '/admin/settings', 'settings'],
];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="referrer" content="same-origin">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<title><?= e($title) ?> · BRIX COD Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
<script src="<?= asset('js/admin.js') ?>" defer nonce="<?= e(csp_nonce()) ?>"></script>
</head>
<?php if ($bare): ?>
<body class="brix-a-body brix-a-body--bare">
<?= $content ?>
</body>
</html>
<?php return; endif; ?>
<body class="brix-a-body">
<a class="brix-a-skip" href="#brix-a-main">Skip to content</a>

<aside class="brix-a-sidebar" id="brix-a-sidebar" aria-label="Admin navigation">
    <div class="brix-a-sidebar__brand">
        <a href="/admin" class="brix-a-brand">
            <?= brand_mark('brix-a-brand__mark') ?>
            <span class="brix-a-brand__text"><strong>BRIX COD</strong><span>Admin</span></span>
        </a>
        <button type="button" class="brix-a-iconbtn brix-a-sidebar__close" data-nav-close aria-label="Close menu"><?= icon('x') ?></button>
    </div>
    <nav class="brix-a-nav">
        <ul>
        <?php foreach ($items as $key => [$label, $href, $ico]): ?>
            <?php if ($key === 'blogs'): ?></ul><p class="brix-a-nav__label">Content</p><ul><?php endif; ?>
            <?php if ($key === 'enquiries'): ?></ul><p class="brix-a-nav__label">Leads</p><ul><?php endif; ?>
            <?php if ($key === 'settings'): ?></ul><p class="brix-a-nav__label">Site</p><ul><?php endif; ?>
            <li>
                <a href="<?= e($href) ?>" class="brix-a-nav__link<?= $nav === $key ? ' is-active' : '' ?>"<?= $nav === $key ? ' aria-current="page"' : '' ?>>
                    <?= icon($ico) ?>
                    <span><?= e($label) ?></span>
                    <?php if ($key === 'enquiries' && !empty($newEnquiries)): ?>
                        <span class="brix-a-badge" title="<?= (int) $newEnquiries ?> new"><?= (int) $newEnquiries ?><span class="brix-a-sr"> new</span></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
        </ul>
    </nav>
    <div class="brix-a-sidebar__foot">
        <a href="/" target="_blank" rel="noopener" class="brix-a-nav__link brix-a-nav__link--muted"><?= icon('external') ?><span>View site</span></a>
    </div>
</aside>
<div class="brix-a-scrim" data-nav-close hidden></div>

<div class="brix-a-shell">
    <header class="brix-a-topbar">
        <button type="button" class="brix-a-iconbtn brix-a-topbar__menu" data-nav-toggle aria-controls="brix-a-sidebar" aria-expanded="false" aria-label="Open menu"><?= icon('menu') ?></button>
        <h1 class="brix-a-topbar__title"><?= e($title) ?></h1>
        <div class="brix-a-topbar__actions">
            <a href="/" target="_blank" rel="noopener" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm brix-a-hide-sm"><?= icon('external') ?> View site</a>
            <span class="brix-a-user" title="Signed in as <?= e($adminName) ?>">
                <span class="brix-a-user__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($adminName ?: 'A', 0, 1))) ?></span>
                <span class="brix-a-user__name brix-a-hide-sm"><?= e($adminName) ?></span>
            </span>
            <form method="post" action="/admin/logout" class="brix-a-inline">
                <?= csrf_field() ?>
                <button type="submit" class="brix-a-iconbtn" aria-label="Sign out" title="Sign out"><?= icon('logout') ?></button>
            </form>
        </div>
    </header>

    <main class="brix-a-main" id="brix-a-main" tabindex="-1">
        <?php if ($flashSuccess): ?>
            <div class="brix-a-flash brix-a-flash--success" role="status">
                <?= icon('check') ?><p><?= e($flashSuccess) ?></p>
                <button type="button" class="brix-a-flash__close" data-dismiss aria-label="Dismiss"><?= icon('x') ?></button>
            </div>
        <?php endif; ?>
        <?php if ($flashError): ?>
            <div class="brix-a-flash brix-a-flash--error" role="alert">
                <?= icon('shield-alert') ?><p><?= e($flashError) ?></p>
                <button type="button" class="brix-a-flash__close" data-dismiss aria-label="Dismiss"><?= icon('x') ?></button>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>

<?php /* Shared media picker, opened by [data-media-choose] buttons and the editor's Image button. */ ?>
<div class="brix-a-modal" id="brix-a-media-modal" role="dialog" aria-modal="true" aria-labelledby="brix-a-media-modal-title" hidden>
    <div class="brix-a-modal__scrim" data-modal-close></div>
    <div class="brix-a-modal__panel">
        <header class="brix-a-modal__head">
            <h2 class="brix-a-h2" id="brix-a-media-modal-title">Choose an image</h2>
            <button type="button" class="brix-a-iconbtn" data-modal-close aria-label="Close"><?= icon('x') ?></button>
        </header>
        <div class="brix-a-modal__tools">
            <label class="brix-a-search">
                <span class="brix-a-sr">Search images</span>
                <?= icon('search') ?>
                <input type="search" class="brix-a-input" data-picker-q placeholder="Search by name or alt text">
            </label>
            <label class="brix-a-sr" for="brix-a-picker-folder">Folder</label>
            <select class="brix-a-input brix-a-select" id="brix-a-picker-folder" data-picker-folder>
                <option value="">All folders</option>
                <?php foreach (Media::FOLDERS as $key => $label): ?>
                    <option value="<?= e($key) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <label class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm brix-a-filebtn">
                <?= icon('arrow-up-right') ?> Upload
                <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-picker-file>
            </label>
        </div>
        <div class="brix-a-modal__body" data-picker-drop>
            <p class="brix-a-picker__status" data-picker-status role="status" aria-live="polite"></p>
            <div class="brix-a-picker__grid" data-picker-grid role="listbox" aria-label="Images"></div>
            <div class="brix-a-picker__more"><button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-picker-more hidden>Load more</button></div>
            <div class="brix-a-picker__dropzone" aria-hidden="true"><?= icon('image') ?><span>Drop the image to upload it</span></div>
        </div>
        <footer class="brix-a-modal__foot">
            <div class="brix-a-picker__alt" data-picker-alt-wrap hidden>
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="brix-a-picker-alt">Alt text</label>
                    <span class="brix-a-counter" data-counter-for="brix-a-picker-alt"></span>
                </div>
                <input type="text" class="brix-a-input brix-a-input--sm" id="brix-a-picker-alt" maxlength="255"
                       placeholder="Describe the image for screen readers and search" data-picker-alt data-counter="125">
            </div>
            <p class="brix-a-help" data-picker-selected>Select an image, or drop a file here to upload it. JPG, PNG, WebP or GIF up to <?= (int) config('upload_max_mb', 5) ?> MB.</p>
            <div class="brix-a-modal__actions">
                <button type="button" class="brix-a-btn brix-a-btn--ghost" data-modal-close>Cancel</button>
                <button type="button" class="brix-a-btn brix-a-btn--primary" data-picker-use disabled>Use image</button>
            </div>
        </footer>
    </div>
</div>
</body>
</html>
