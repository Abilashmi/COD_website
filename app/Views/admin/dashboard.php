<?php
/**
 * @var array $blogs Blog::counts()
 * @var array $stories CaseStudy::counts()
 * @var int $newCount
 * @var int $mediaCount
 * @var array $recent
 * @var array $activity
 * @var array $perDay
 * @var array $enquiries
 * @var array|null $admin
 */
use App\Controllers\Admin\Ui;
use App\Models\Enquiry;

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$firstName = explode(' ', trim((string) ($admin['name'] ?? '')))[0] ?? '';

$stats = [
    ['Total blogs', $blogs['total'], 'file', '/admin/blogs', 'violet', ''],
    ['Published', $blogs['live'], 'zap', '/admin/blogs?status=live', 'green', 'Live on the site'],
    ['Drafts', $blogs['drafts'], 'edit', '/admin/blogs?status=draft', 'amber', 'Not published yet'],
    ['Scheduled', $blogs['scheduled'], 'calendar', '/admin/blogs?status=scheduled', 'blue', 'Go live on their date'],
    ['Case studies', $stories['total'], 'trophy', '/admin/case-studies', 'violet', $stories['live'] . ' live'],
    ['New enquiries', $newCount, 'inbox', '/admin/enquiries?status=new', $newCount ? 'pink' : 'violet', $newCount ? 'Waiting for a reply' : 'All caught up'],
    ['Media files', $mediaCount, 'image', '/admin/media', 'violet', 'Images in the library'],
];

/* 14-day sparkline, drawn server-side. */
$counts = array_column($perDay, 'count');
$max = max(1, ...($counts ?: [0]));
$total14 = array_sum($counts);
$w = 320;
$h = 72;
$pad = 6;
$n = max(1, count($counts) - 1);
$points = [];
foreach ($counts as $i => $c) {
    $x = $pad + ($w - 2 * $pad) * $i / $n;
    $y = $h - $pad - ($h - 2 * $pad) * $c / $max;
    $points[] = [round($x, 1), round($y, 1)];
}
$line = implode(' ', array_map(static fn ($p) => $p[0] . ',' . $p[1], $points));
$area = $points ? 'M' . $points[0][0] . ',' . ($h - $pad) . ' L' . str_replace(' ', ' L', $line) . ' L' . end($points)[0] . ',' . ($h - $pad) . ' Z' : '';
$last = $points ? end($points) : [0, 0];

$entityLabel = [
    'blog' => 'blog post', 'case_study' => 'case study', 'media' => 'image', 'category' => 'category',
    'tag' => 'tag', 'enquiry' => 'enquiry', 'settings' => 'settings', 'pricing' => 'pricing', 'admin' => 'admin account',
];
$entityIcon = [
    'blog' => 'file', 'case_study' => 'trophy', 'media' => 'image', 'category' => 'layers', 'tag' => 'hash',
    'enquiry' => 'inbox', 'settings' => 'settings', 'pricing' => 'card', 'admin' => 'users',
];
$entityLink = static function (array $a): ?string {
    if ($a['action'] === 'deleted' || empty($a['entity_id'])) {
        return match ($a['entity_type']) {
            'settings' => '/admin/settings', 'pricing' => '/admin/pricing', default => null,
        };
    }
    return match ($a['entity_type']) {
        'blog'       => '/admin/blogs/' . (int) $a['entity_id'] . '/edit',
        'case_study' => '/admin/case-studies/' . (int) $a['entity_id'] . '/edit',
        'media'      => '/admin/media?id=' . (int) $a['entity_id'],
        'enquiry'    => '/admin/enquiries/' . (int) $a['entity_id'],
        'category'   => '/admin/categories',
        'tag'        => '/admin/tags',
        'settings'   => '/admin/settings',
        'pricing'    => '/admin/pricing',
        default      => null,
    };
};
?>
<div class="brix-a-hero">
    <div>
        <p class="brix-a-eyebrow"><?= e(date('l, j F')) ?></p>
        <h2 class="brix-a-hero__title"><?= e($greeting) ?><?= $firstName !== '' ? ', ' . e($firstName) : '' ?>.</h2>
        <p class="brix-a-muted">Here is what is happening with the BRIX COD site.</p>
    </div>
    <div class="brix-a-hero__actions">
        <a class="brix-a-btn brix-a-btn--primary" href="/admin/blogs/create"><?= icon('plus') ?> New blog</a>
        <a class="brix-a-btn brix-a-btn--ghost" href="/admin/case-studies/create"><?= icon('trophy') ?> New case study</a>
        <a class="brix-a-btn brix-a-btn--ghost" href="/admin/media"><?= icon('image') ?> Upload media</a>
    </div>
</div>

<?php if (setting('install_url') === ''): ?>
    <div class="brix-a-notice">
        <span class="brix-a-notice__icon"><?= icon('link') ?></span>
        <div>
            <p class="brix-a-notice__title">Add your Shopify App Store link</p>
            <p>Install buttons go to /pricing until you add your Shopify App Store link in Settings.</p>
        </div>
        <a class="brix-a-btn brix-a-btn--sm brix-a-btn--ghost" href="/admin/settings#install-url">Open settings <?= icon('arrow-right') ?></a>
    </div>
<?php endif; ?>

<section class="brix-a-stats" aria-label="Overview">
    <?php foreach ($stats as [$label, $value, $ico, $href, $tone, $hint]): ?>
        <a class="brix-a-stat brix-a-stat--<?= e($tone) ?>" href="<?= e($href) ?>">
            <span class="brix-a-stat__icon"><?= icon($ico) ?></span>
            <span class="brix-a-stat__label"><?= e($label) ?></span>
            <span class="brix-a-stat__value"><?= number_format((int) $value) ?></span>
            <?php if ($hint !== ''): ?><span class="brix-a-stat__hint"><?= e($hint) ?></span><?php endif; ?>
        </a>
    <?php endforeach; ?>
</section>

<div class="brix-a-dash">
    <section class="brix-a-card brix-a-dash__recent">
        <header class="brix-a-card__head">
            <div>
                <h2 class="brix-a-h2">Recent content</h2>
                <p class="brix-a-muted brix-a-small">Blogs and case studies you changed most recently.</p>
            </div>
            <a class="brix-a-link" href="/admin/blogs">All blogs <?= icon('arrow-right') ?></a>
        </header>
        <?php if (!$recent): ?>
            <div class="brix-a-empty">
                <span class="brix-a-empty__icon"><?= icon('file') ?></span>
                <p>No content yet. Write your first post.</p>
                <a class="brix-a-btn brix-a-btn--primary brix-a-btn--sm" href="/admin/blogs/create"><?= icon('plus') ?> New blog</a>
            </div>
        <?php else: ?>
            <div class="brix-a-table-wrap">
                <table class="brix-a-table">
                    <thead><tr><th scope="col">Title</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col">Updated</th><th scope="col"><span class="brix-a-sr">Actions</span></th></tr></thead>
                    <tbody>
                    <?php foreach ($recent as $r): ?>
                        <tr>
                            <td>
                                <div class="brix-a-cell-title">
                                    <span class="brix-a-thumb brix-a-thumb--sm"><?php if ($r['thumb']): ?><img src="<?= e($r['thumb']) ?>" alt="" loading="lazy"><?php else: ?><?= icon($r['type'] === 'Blog' ? 'file' : 'trophy') ?><?php endif; ?></span>
                                    <a href="<?= e($r['edit']) ?>" class="brix-a-cell-title__main"><?= e(str_excerpt($r['title'], 70)) ?></a>
                                </div>
                            </td>
                            <td class="brix-a-muted"><?= e($r['type']) ?></td>
                            <td><?= Ui::pill($r['status']) ?></td>
                            <td class="brix-a-muted brix-a-nowrap"><?= e(time_ago($r['updated_at'])) ?></td>
                            <td class="brix-a-actions"><a class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" href="<?= e($r['edit']) ?>"><?= icon('edit') ?> Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="brix-a-card brix-a-dash__activity">
        <header class="brix-a-card__head">
            <div>
                <h2 class="brix-a-h2">Content activity</h2>
                <p class="brix-a-muted brix-a-small"><?= number_format($total14) ?> change<?= $total14 === 1 ? '' : 's' ?> in the last 14 days</p>
            </div>
        </header>
        <div class="brix-a-spark">
            <svg viewBox="0 0 <?= $w ?> <?= $h ?>" preserveAspectRatio="none" role="img" aria-label="Content changes per day over the last 14 days: <?= e(implode(', ', $counts)) ?>">
                <defs>
                    <linearGradient id="brix-a-spark-fill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#8B5CF6" stop-opacity=".28"/>
                        <stop offset="1" stop-color="#8B5CF6" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <line x1="<?= $pad ?>" y1="<?= $h - $pad ?>" x2="<?= $w - $pad ?>" y2="<?= $h - $pad ?>" stroke="#EDE9FE" stroke-width="1"/>
                <?php if ($area !== ''): ?><path d="<?= e($area) ?>" fill="url(#brix-a-spark-fill)"/><?php endif; ?>
                <polyline points="<?= e($line) ?>" fill="none" stroke="#7C3AED" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
            </svg>
            <span class="brix-a-spark__dot" style="left: <?= round($last[0] / $w * 100, 2) ?>%; top: <?= round($last[1] / $h * 100, 2) ?>%"></span>
            <div class="brix-a-spark__axis"><span><?= e(format_date($perDay[0]['date'] ?? null, 'j M')) ?></span><span>Today</span></div>
        </div>

        <?php if (!$activity): ?>
            <p class="brix-a-muted brix-a-small brix-a-pad">No activity yet. Changes you make to content show up here.</p>
        <?php else: ?>
            <ol class="brix-a-timeline">
                <?php foreach ($activity as $a): $href = $entityLink($a); ?>
                    <li class="brix-a-timeline__item brix-a-timeline__item--<?= e(preg_replace('/[^a-z]/', '', (string) $a['action'])) ?>">
                        <span class="brix-a-timeline__icon"><?= icon($entityIcon[$a['entity_type']] ?? 'activity') ?></span>
                        <div class="brix-a-timeline__body">
                            <p>
                                <strong><?= e($a['admin_name'] ?: 'Someone') ?></strong>
                                <?= e($a['action']) ?> <?= e($entityLabel[$a['entity_type']] ?? str_replace('_', ' ', (string) $a['entity_type'])) ?>
                                <?php if ($a['label'] !== ''): ?>
                                    <?php if ($href): ?><a href="<?= e($href) ?>">“<?= e(str_excerpt($a['label'], 60)) ?>”</a><?php else: ?>“<?= e(str_excerpt($a['label'], 60)) ?>”<?php endif; ?>
                                <?php endif; ?>
                            </p>
                            <time datetime="<?= e(iso_date($a['created_at'])) ?>" title="<?= e(format_date($a['created_at'], 'j M Y, g:i a')) ?>"><?= e(time_ago($a['created_at'])) ?></time>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>
</div>

<div class="brix-a-dash brix-a-dash--two">
    <section class="brix-a-card">
        <header class="brix-a-card__head">
            <div>
                <h2 class="brix-a-h2">Latest enquiries</h2>
                <p class="brix-a-muted brix-a-small">Messages from the contact form.</p>
            </div>
            <a class="brix-a-link" href="/admin/enquiries">Open inbox <?= icon('arrow-right') ?></a>
        </header>
        <?php if (!$enquiries): ?>
            <p class="brix-a-muted brix-a-small brix-a-pad">No enquiries yet.</p>
        <?php else: ?>
            <ul class="brix-a-list">
                <?php foreach ($enquiries as $q): ?>
                    <li>
                        <a href="/admin/enquiries/<?= (int) $q['id'] ?>" class="brix-a-list__row">
                            <span class="brix-a-user__avatar brix-a-user__avatar--soft" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $q['name'], 0, 1))) ?></span>
                            <span class="brix-a-list__main">
                                <strong><?= e($q['name']) ?></strong>
                                <span class="brix-a-muted"><?= e(Enquiry::TOPICS[$q['topic']] ?? $q['topic']) ?></span>
                            </span>
                            <span class="brix-a-list__meta"><?= Ui::pill(Enquiry::STATUSES[$q['status']] ?? $q['status']) ?><span class="brix-a-muted brix-a-small"><?= e(time_ago($q['created_at'])) ?></span></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="brix-a-card">
        <header class="brix-a-card__head">
            <div>
                <h2 class="brix-a-h2">Quick actions</h2>
                <p class="brix-a-muted brix-a-small">Jump straight into the common jobs.</p>
            </div>
        </header>
        <div class="brix-a-quick">
            <a class="brix-a-quick__item" href="/admin/blogs/create"><span class="brix-a-quick__icon"><?= icon('edit') ?></span><span><strong>Write a blog post</strong><span class="brix-a-muted">Draft, schedule or publish</span></span></a>
            <a class="brix-a-quick__item" href="/admin/case-studies/create"><span class="brix-a-quick__icon"><?= icon('trophy') ?></span><span><strong>Add a case study</strong><span class="brix-a-muted">With verified metrics</span></span></a>
            <a class="brix-a-quick__item" href="/admin/media"><span class="brix-a-quick__icon"><?= icon('image') ?></span><span><strong>Upload media</strong><span class="brix-a-muted">JPG, PNG, WebP or GIF</span></span></a>
            <a class="brix-a-quick__item" href="/admin/pricing"><span class="brix-a-quick__icon"><?= icon('card') ?></span><span><strong>Check pricing</strong><span class="brix-a-muted">Plans shown on the site</span></span></a>
        </div>
    </section>
</div>
