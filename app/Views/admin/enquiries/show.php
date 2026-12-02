<?php
/** @var array $enquiry */
use App\Controllers\Admin\Ui;
use App\Models\Enquiry;

$eid = (int) $enquiry['id'];
$email = (string) $enquiry['email'];
$validEmail = (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
$topic = Enquiry::TOPICS[$enquiry['topic']] ?? $enquiry['topic'];
// Encode the local part so characters like ? or & in an address cannot add mailto parameters.
$at = strrpos($email, '@');
$mailto = $validEmail && $at !== false
    ? 'mailto:' . rawurlencode(substr($email, 0, $at)) . '@' . substr($email, $at + 1) . '?subject=' . rawurlencode('Re: ' . $topic . ' (BRIX COD)')
    : '';
$store = trim((string) $enquiry['store_url']);
$storeHref = '';
if ($store !== '' && preg_match('#^(https?://)?[a-z0-9.-]+\.[a-z]{2,}(/.*)?$#i', $store)) {
    $storeHref = preg_match('#^https?://#i', $store) ? $store : 'https://' . $store;
}
$actions = ['read' => ['Mark as read', 'eye'], 'replied' => ['Mark as replied', 'check'], 'archived' => ['Archive', 'package'], 'new' => ['Mark as new', 'inbox']];
?>
<div class="brix-a-compose__top">
    <a class="brix-a-link" href="/admin/enquiries"><?= icon('arrow-left') ?> All enquiries</a>
</div>

<div class="brix-a-split brix-a-split--wide">
    <article class="brix-a-card brix-a-card--pad brix-a-message">
        <header class="brix-a-message__head">
            <span class="brix-a-user__avatar brix-a-user__avatar--lg" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $enquiry['name'], 0, 1))) ?></span>
            <div>
                <h2 class="brix-a-h2"><?= e($enquiry['name']) ?></h2>
                <p class="brix-a-muted"><?= e($email) ?> · <?= e(format_date($enquiry['created_at'], 'j M Y, g:i a')) ?> (<?= e(time_ago($enquiry['created_at'])) ?>)</p>
            </div>
            <?= Ui::pill(Enquiry::STATUSES[$enquiry['status']] ?? $enquiry['status']) ?>
        </header>
        <p class="brix-a-message__topic"><?= icon('message') ?> <?= e($topic) ?><?= $enquiry['plan_key'] !== '' ? ' · Plan: ' . e(ucfirst($enquiry['plan_key'])) : '' ?></p>
        <div class="brix-a-message__body"><?= nl2br(e($enquiry['message'])) ?></div>
        <?php if ($mailto !== ''): ?>
            <div class="brix-a-message__reply">
                <a class="brix-a-btn brix-a-btn--primary" href="<?= e($mailto) ?>"><?= icon('mail') ?> Reply by email</a>
                <span class="brix-a-help">Opens your email app. Mark it as replied when you have answered.</span>
            </div>
        <?php endif; ?>
    </article>

    <aside class="brix-a-split__side">
        <section class="brix-a-card brix-a-card--pad">
            <h2 class="brix-a-panel__title">Details</h2>
            <dl class="brix-a-dl">
                <div><dt>Name</dt><dd><?= e($enquiry['name']) ?></dd></div>
                <div><dt>Email</dt><dd class="brix-a-break"><?php if ($mailto !== ''): ?><a href="<?= e($mailto) ?>"><?= e($email) ?></a><?php else: ?><?= e($email) ?><?php endif; ?></dd></div>
                <div><dt>Store</dt><dd class="brix-a-break"><?php if ($storeHref !== ''): ?><a href="<?= e($storeHref) ?>" target="_blank" rel="noopener noreferrer nofollow"><?= e($store) ?> <?= icon('external') ?></a><?php elseif ($store !== ''): ?><?= e($store) ?><?php else: ?><span class="brix-a-faint">Not given</span><?php endif; ?></dd></div>
                <div><dt>Topic</dt><dd><?= e($topic) ?></dd></div>
                <div><dt>Plan</dt><dd><?= $enquiry['plan_key'] !== '' ? e(ucfirst($enquiry['plan_key'])) : '<span class="brix-a-faint">None</span>' ?></dd></div>
                <div><dt>Sent from</dt><dd class="brix-a-break"><?= $enquiry['source_page'] !== '' ? e($enquiry['source_page']) : '<span class="brix-a-faint">Unknown</span>' ?></dd></div>
                <div><dt>Received</dt><dd><?= e(format_date($enquiry['created_at'], 'j M Y, g:i a')) ?></dd></div>
                <?php if ($enquiry['user_agent'] !== ''): ?><div><dt>Browser</dt><dd class="brix-a-break brix-a-small brix-a-muted"><?= e($enquiry['user_agent']) ?></dd></div><?php endif; ?>
            </dl>
        </section>

        <section class="brix-a-card brix-a-card--pad">
            <h2 class="brix-a-panel__title">Status</h2>
            <div class="brix-a-stack">
                <?php foreach ($actions as $st => [$label, $ico]): if ($st === $enquiry['status']) { continue; } ?>
                    <form method="post" action="/admin/enquiries/<?= $eid ?>/status">
                        <?= csrf_field() ?>
                        <input type="hidden" name="status" value="<?= e($st) ?>">
                        <button type="submit" class="brix-a-btn brix-a-btn--ghost brix-a-btn--block brix-a-btn--left"><?= icon($ico) ?> <?= e($label) ?></button>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="brix-a-card brix-a-card--pad brix-a-panel--danger">
            <h2 class="brix-a-panel__title">Delete</h2>
            <p class="brix-a-help">Deletes the message for good. Archive it instead to keep a record.</p>
            <form method="post" action="/admin/enquiries/<?= $eid ?>/delete" data-confirm="Delete the enquiry from <?= e($enquiry['name']) ?> for good? This cannot be undone.">
                <?= csrf_field() ?>
                <button type="submit" class="brix-a-btn brix-a-btn--danger-ghost brix-a-btn--sm"><?= icon('trash') ?> Delete enquiry</button>
            </form>
        </section>
    </aside>
</div>
