<?php
/**
 * @var array $tags
 * @var int $editId
 * @var string $editName
 * @var string $editError
 */
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Tags are created when you add them to a post. Rename or remove them here.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--ghost" href="/admin/blogs"><?= icon('file') ?> Blogs</a>
    </div>
</div>

<section class="brix-a-card">
    <header class="brix-a-card__head">
        <h2 class="brix-a-h2">All tags <span class="brix-a-muted brix-a-small">(<?= count($tags) ?>)</span></h2>
    </header>
    <?php if (!$tags): ?>
        <div class="brix-a-empty"><span class="brix-a-empty__icon"><?= icon('hash') ?></span><p>No tags yet. Add tags to a post and they appear here.</p></div>
    <?php else: ?>
        <div class="brix-a-table-wrap">
            <table class="brix-a-table">
                <thead><tr><th scope="col">Name</th><th scope="col">Slug</th><th scope="col" class="brix-a-num">Posts</th><th scope="col" class="brix-a-actions"><span class="brix-a-sr">Actions</span></th></tr></thead>
                <tbody>
                <?php foreach ($tags as $t):
                    $tid = (int) $t['id'];
                    $isEditing = $editId === $tid;
                    $posts = (int) $t['post_count'];
                ?>
                    <tr data-editable-row<?= $isEditing ? ' class="is-editing"' : '' ?>>
                        <td>
                            <div data-row-view<?= $isEditing ? ' hidden' : '' ?>><span class="brix-a-chip"><?= icon('hash') ?><?= e($t['name']) ?></span></div>
                            <form method="post" action="/admin/tags/<?= $tid ?>" class="brix-a-inline-edit" data-edit-panel<?= $isEditing ? '' : ' hidden' ?> novalidate>
                                <?= csrf_field() ?>
                                <label class="brix-a-sr" for="tag-<?= $tid ?>">New name for “<?= e($t['name']) ?>”</label>
                                <input class="brix-a-input brix-a-input--sm" id="tag-<?= $tid ?>" name="name" value="<?= e($isEditing ? $editName : $t['name']) ?>" maxlength="60" required<?= $isEditing && $editError !== '' ? ' aria-invalid="true" aria-describedby="tag-err-' . $tid . '"' : '' ?>>
                                <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--sm">Save</button>
                                <button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-row-cancel>Cancel</button>
                                <?php if ($isEditing && $editError !== ''): ?><p class="brix-a-error" id="tag-err-<?= $tid ?>"><?= e($editError) ?></p><?php endif; ?>
                            </form>
                        </td>
                        <td class="brix-a-muted">/blog/tag/<?= e($t['slug']) ?></td>
                        <td class="brix-a-num"><?= $posts ?></td>
                        <td class="brix-a-actions">
                            <div class="brix-a-rowactions">
                                <button type="button" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-row-edit aria-expanded="<?= $isEditing ? 'true' : 'false' ?>"><?= icon('edit') ?> Rename</button>
                                <form method="post" action="/admin/tags/<?= $tid ?>/delete" class="brix-a-inline"
                                      data-confirm="Delete the tag “<?= e($t['name']) ?>”?<?= $posts ? ' It will be removed from ' . $posts . ' post' . ($posts === 1 ? '' : 's') . '; the posts themselves are kept.' : '' ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="brix-a-iconbtn brix-a-iconbtn--sm brix-a-iconbtn--danger" aria-label="Delete “<?= e($t['name']) ?>”" title="Delete"><?= icon('trash') ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
