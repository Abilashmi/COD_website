<?php /** @var string $what */ ?>
<div class="brix-a-card brix-a-empty brix-a-empty--page">
    <span class="brix-a-empty__icon"><?= icon('search') ?></span>
    <h2 class="brix-a-h2">That <?= e($what ?? 'page') ?> was not found</h2>
    <p class="brix-a-muted">It may have been deleted, or the link is wrong.</p>
    <a class="brix-a-btn brix-a-btn--primary" href="/admin"><?= icon('arrow-left') ?> Back to the dashboard</a>
</div>
