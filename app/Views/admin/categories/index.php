<?php
/**
 * @var array $categories
 * @var array $values create-form values
 * @var array $errors create-form errors
 * @var int $editId row with a failed save
 * @var array $edit ['values' => ..., 'errors' => ...]
 */
use App\Controllers\Admin\Ui;
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Group blog posts by topic. Categories with live posts appear as filters on the blog.</p>
    <div class="brix-a-pagehead__actions">
        <a class="brix-a-btn brix-a-btn--ghost" href="/admin/blogs"><?= icon('file') ?> Blogs</a>
    </div>
</div>

<div class="brix-a-split">
    <section class="brix-a-card">
        <header class="brix-a-card__head">
            <h2 class="brix-a-h2">All categories <span class="brix-a-muted brix-a-small">(<?= count($categories) ?>)</span></h2>
        </header>
        <?php if (!$categories): ?>
            <div class="brix-a-empty"><span class="brix-a-empty__icon"><?= icon('layers') ?></span><p>No categories yet. Add one with the form.</p></div>
        <?php else: ?>
            <div class="brix-a-table-wrap">
                <table class="brix-a-table">
                    <thead>
                        <tr><th scope="col">Name</th><th scope="col">Description</th><th scope="col" class="brix-a-num">Posts</th><th scope="col" class="brix-a-num">Order</th><th scope="col" class="brix-a-actions"><span class="brix-a-sr">Actions</span></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $c):
                        $cid = (int) $c['id'];
                        $isEditing = $editId === $cid;
                        $ev = $isEditing ? $edit['values'] : $c;
                        $ee = $isEditing ? $edit['errors'] : [];
                        $posts = (int) $c['post_count'];
                    ?>
                        <tr data-editable-row<?= $isEditing ? ' class="is-editing"' : '' ?>>
                            <td>
                                <span class="brix-a-cell-title__main"><?= e($c['name']) ?></span>
                                <span class="brix-a-cell-title__sub">/blog/category/<?= e($c['slug']) ?></span>
                            </td>
                            <td class="brix-a-muted brix-a-wrap"><?= $c['description'] !== '' ? e(str_excerpt($c['description'], 110)) : '<span class="brix-a-faint">None</span>' ?></td>
                            <td class="brix-a-num"><?= $posts ?></td>
                            <td class="brix-a-num brix-a-muted"><?= (int) $c['sort_order'] ?></td>
                            <td class="brix-a-actions">
                                <div class="brix-a-rowactions">
                                    <button type="button" class="brix-a-btn brix-a-btn--quiet brix-a-btn--sm" data-row-edit aria-expanded="<?= $isEditing ? 'true' : 'false' ?>" aria-controls="cat-edit-<?= $cid ?>"><?= icon('edit') ?> Edit</button>
                                    <form method="post" action="/admin/categories/<?= $cid ?>/delete" class="brix-a-inline"
                                          data-confirm="Delete the category “<?= e($c['name']) ?>”?<?= $posts ? ' Its ' . $posts . ' post' . ($posts === 1 ? '' : 's') . ' will be kept, with no category.' : '' ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="brix-a-iconbtn brix-a-iconbtn--sm brix-a-iconbtn--danger" aria-label="Delete “<?= e($c['name']) ?>”" title="Delete"><?= icon('trash') ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr class="brix-a-editrow" id="cat-edit-<?= $cid ?>" data-edit-panel<?= $isEditing ? '' : ' hidden' ?>>
                            <td colspan="5">
                                <form method="post" action="/admin/categories/<?= $cid ?>" class="brix-a-grid-form" novalidate>
                                    <?= csrf_field() ?>
                                    <div class="<?= Ui::fieldClass($ee, 'name') ?>">
                                        <label class="brix-a-label" for="cat-<?= $cid ?>-name">Name</label>
                                        <input class="brix-a-input" id="cat-<?= $cid ?>-name" name="name" value="<?= e($ev['name']) ?>" maxlength="80" required<?= Ui::invalid($ee, 'name') ?>>
                                        <?= Ui::error($ee, 'name') ?>
                                    </div>
                                    <div class="<?= Ui::fieldClass($ee, 'slug') ?>">
                                        <label class="brix-a-label" for="cat-<?= $cid ?>-slug">Slug</label>
                                        <input class="brix-a-input" id="cat-<?= $cid ?>-slug" name="slug" value="<?= e($ev['slug']) ?>" maxlength="100"<?= Ui::invalid($ee, 'slug') ?>>
                                        <?= Ui::error($ee, 'slug') ?>
                                    </div>
                                    <div class="<?= Ui::fieldClass($ee, 'sort_order') ?>">
                                        <label class="brix-a-label" for="cat-<?= $cid ?>-sort">Order</label>
                                        <input class="brix-a-input brix-a-input--short" type="number" step="1" id="cat-<?= $cid ?>-sort" name="sort_order" value="<?= e((string) $ev['sort_order']) ?>"<?= Ui::invalid($ee, 'sort_order') ?>>
                                        <?= Ui::error($ee, 'sort_order') ?>
                                    </div>
                                    <div class="<?= Ui::fieldClass($ee, 'description') ?> brix-a-grid-form__wide">
                                        <label class="brix-a-label" for="cat-<?= $cid ?>-desc">Description</label>
                                        <textarea class="brix-a-input" id="cat-<?= $cid ?>-desc" name="description" rows="2" maxlength="300"<?= Ui::invalid($ee, 'description') ?>><?= e($ev['description']) ?></textarea>
                                        <?= Ui::error($ee, 'description') ?>
                                    </div>
                                    <div class="brix-a-grid-form__actions">
                                        <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--sm">Save</button>
                                        <button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-row-cancel>Cancel</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="brix-a-card brix-a-card--pad brix-a-split__side">
        <h2 class="brix-a-h2">Add a category</h2>
        <form method="post" action="/admin/categories" novalidate>
            <?= csrf_field() ?>
            <div class="<?= Ui::fieldClass($errors, 'name') ?>">
                <label class="brix-a-label" for="name">Name</label>
                <input class="brix-a-input" id="name" name="name" value="<?= e($values['name']) ?>" maxlength="80" required<?= Ui::invalid($errors, 'name') ?>>
                <?= Ui::error($errors, 'name') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'slug') ?>">
                <label class="brix-a-label" for="slug">Slug <span class="brix-a-optional">optional</span></label>
                <input class="brix-a-input" id="slug" name="slug" value="<?= e($values['slug']) ?>" maxlength="100" data-slug-from="name" data-slug-auto="<?= $values['slug'] === '' ? '1' : '0' ?>"<?= Ui::invalid($errors, 'slug') ?>>
                <?= Ui::error($errors, 'slug') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'description') ?>">
                <div class="brix-a-label-row">
                    <label class="brix-a-label" for="description">Description <span class="brix-a-optional">optional</span></label>
                    <span class="brix-a-counter" data-counter-for="description"></span>
                </div>
                <textarea class="brix-a-input" id="description" name="description" rows="3" maxlength="300"<?= Ui::counter(300) ?><?= Ui::invalid($errors, 'description') ?>><?= e($values['description']) ?></textarea>
                <?= Ui::error($errors, 'description') ?>
            </div>
            <div class="<?= Ui::fieldClass($errors, 'sort_order') ?>">
                <label class="brix-a-label" for="sort_order">Order</label>
                <input class="brix-a-input brix-a-input--short" type="number" step="1" id="sort_order" name="sort_order" value="<?= e((string) $values['sort_order']) ?>" placeholder="0"<?= Ui::invalid($errors, 'sort_order') ?>>
                <p class="brix-a-help">Lower numbers show first.</p>
                <?= Ui::error($errors, 'sort_order') ?>
            </div>
            <button type="submit" class="brix-a-btn brix-a-btn--primary"><?= icon('plus') ?> Add category</button>
        </form>
    </section>
</div>
