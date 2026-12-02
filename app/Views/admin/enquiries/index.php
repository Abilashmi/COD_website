<?php
/**
 * @var array $result
 * @var string $status '' = all except archived
 * @var string $q
 * @var string $back
 * @var int $newEnquiries
 */
use App\Controllers\Admin\Ui;
use App\Models\Enquiry;

$tabs = ['' => 'All', 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'];
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Messages from the contact form and install requests. “All” hides archived messages.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--ghost" href="<?= e(url('/admin/enquiries/export', ['status' => $status, 'q' => $q])) ?>"><?= icon('arrow-up-right') ?> Export CSV</a>
    </div>
</div>

<section class="brix-a-card">
    <div class="brix-a-listbar">
        <nav class="brix-a-tabs" aria-label="Filter by status">
            <?php foreach ($tabs as $key => $label): ?>
                <a class="brix-a-tabs__tab<?= $status === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/enquiries', ['status' => $key, 'q' => $q])) ?>"<?= $status === $key ? ' aria-current="page"' : '' ?>>
                    <?= e($label) ?><?php if ($key === 'new' && $newEnquiries): ?> <span class="brix-a-tabs__count brix-a-tabs__count--hot"><?= (int) $newEnquiries ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <form class="brix-a-filters" method="get" action="/admin/enquiries" role="search">
            <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
            <label class="brix-a-search">
                <span class="brix-a-sr">Search enquiries</span>
                <?= icon('search') ?>
                <input type="search" class="brix-a-input" name="q" value="<?= e($q) ?>" placeholder="Search name, email, store or message" maxlength="80">
            </label>
            <button type="submit" class="brix-a-btn brix-a-btn--ghost">Search</button>
            <?php if ($q !== ''): ?><a class="brix-a-link" href="<?= e(url('/admin/enquiries', ['status' => $status])) ?>">Clear</a><?php endif; ?>
        </form>
    </div>

    <?php if (!$result['items']): ?>
        <div class="brix-a-empty">
            <span class="brix-a-empty__icon"><?= icon('inbox') ?></span>
            <p><?= $q !== '' ? 'No enquiries match your search.' : ($status === '' ? 'No enquiries yet. Messages from the contact form appear here.' : 'Nothing in this tab.') ?></p>
        </div>
    <?php else: ?>
        <div class="brix-a-table-wrap">
            <table class="brix-a-table brix-a-table--rows">
                <thead>
                    <tr><th scope="col">From</th><th scope="col">Topic</th><th scope="col">Plan</th><th scope="col">Received</th><th scope="col">Status</th><th scope="col" class="brix-a-actions"><span class="brix-a-sr">Actions</span></th></tr>
                </thead>
                <tbody>
                <?php foreach ($result['items'] as $q2):
                    $eid = (int) $q2['id'];
                    $isNew = $q2['status'] === 'new';
                ?>
                    <tr class="<?= $isNew ? 'is-unread' : '' ?>">
                        <td>
                            <div class="brix-a-cell-title">
                                <span class="brix-a-user__avatar brix-a-user__avatar--soft" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) $q2['name'], 0, 1))) ?></span>
                                <span>
                                    <a class="brix-a-cell-title__main" href="/admin/enquiries/<?= $eid ?>"><?= e($q2['name']) ?></a>
                                    <span class="brix-a-cell-title__sub"><?= e($q2['email']) ?></span>
                                </span>
                            </div>
                        </td>
                        <td>
                            <span><?= e(Enquiry::TOPICS[$q2['topic']] ?? $q2['topic']) ?></span>
                            <span class="brix-a-cell-title__sub"><?= e(str_excerpt((string) $q2['message'], 60)) ?></span>
                        </td>
                        <td class="brix-a-muted"><?= $q2['plan_key'] !== '' ? e(ucfirst($q2['plan_key'])) : '<span class="brix-a-faint">—</span>' ?></td>
                        <td class="brix-a-nowrap brix-a-muted" title="<?= e(format_date($q2['created_at'], 'j M Y, g:i a')) ?>"><?= e(time_ago($q2['created_at'])) ?></td>
                        <td><?= Ui::pill(Enquiry::STATUSES[$q2['status']] ?? $q2['status']) ?></td>
                        <td class="brix-a-actions">
                            <div class="brix-a-rowactions">
                                <a class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" href="/admin/enquiries/<?= $eid ?>"><?= icon('eye') ?> Open</a>
                                <?php if ($q2['status'] !== 'archived'): ?>
                                    <form method="post" action="/admin/enquiries/<?= $eid ?>/status" class="brix-a-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="status" value="archived">
                                        <input type="hidden" name="back" value="<?= e($back) ?>">
                                        <button type="submit" class="brix-a-iconbtn brix-a-iconbtn--sm" aria-label="Archive the enquiry from <?= e($q2['name']) ?>" title="Archive"><?= icon('package') ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <footer class="brix-a-card__foot">
            <p class="brix-a-muted brix-a-small"><?= number_format($result['total']) ?> enquir<?= $result['total'] === 1 ? 'y' : 'ies' ?></p>
            <?= Ui::pagination($result, '/admin/enquiries', ['status' => $status, 'q' => $q]) ?>
        </footer>
    <?php endif; ?>
</section>
