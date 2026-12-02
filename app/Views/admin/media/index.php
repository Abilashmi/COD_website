<?php
/**
 * @var array $result
 * @var string $folder
 * @var string $q
 * @var array|null $selected
 * @var array $usage
 * @var bool $webp
 * @var int $maxMb
 * @var string $back
 */
use App\Controllers\Admin\Ui;
use App\Models\Media;

$filters = ['folder' => $folder, 'q' => $q, 'page' => $result['page'] > 1 ? $result['page'] : null];
$closeUrl = url('/admin/media', $filters);
?>
<div class="brix-a-pagehead">
    <p class="brix-a-muted">Images for posts, case studies and the site. Files in use cannot be deleted.</p>
</div>

<section class="brix-a-card brix-a-upload">
    <form method="post" action="/admin/media/upload" enctype="multipart/form-data" data-upload-zone data-max-mb="<?= (int) $maxMb ?>">
        <?= csrf_field() ?>
        <div class="brix-a-upload__drop" data-upload-drop>
            <span class="brix-a-upload__icon"><?= icon('image') ?></span>
            <div class="brix-a-upload__copy">
                <p class="brix-a-upload__title"><strong>Drop images here</strong> or
                    <label class="brix-a-upload__browse">browse your files<input type="file" name="files[]" multiple accept="image/jpeg,image/png,image/webp,image/gif" data-upload-input></label>
                </p>
                <p class="brix-a-help">
                    JPG, PNG, WebP or GIF · up to <?= (int) $maxMb ?> MB and 6000px a side ·
                    <?php if ($webp): ?>
                        <span class="brix-a-ok"><?= icon('check') ?> WebP copies are generated automatically</span>
                    <?php else: ?>
                        <span class="brix-a-warn-text">WebP copies are not generated on this server (the PHP GD extension is off)</span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="brix-a-upload__opts">
                <label class="brix-a-sr" for="upload-folder">Upload to folder</label>
                <select class="brix-a-input brix-a-select" id="upload-folder" name="folder" data-upload-folder>
                    <?php foreach (Media::FOLDERS as $key => $label): ?>
                        <option value="<?= e($key) ?>"<?= Ui::selected(($folder !== '' ? $folder : 'media') === $key) ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="brix-a-btn brix-a-btn--primary" data-upload-submit><?= icon('arrow-up-right') ?> Upload</button>
            </div>
        </div>
        <ul class="brix-a-upload__list" data-upload-list aria-live="polite"></ul>
    </form>
</section>

<div class="brix-a-media-layout<?= $selected ? ' has-details' : '' ?>">
    <section class="brix-a-card">
        <div class="brix-a-listbar">
            <nav class="brix-a-tabs" aria-label="Filter by folder">
                <a class="brix-a-tabs__tab<?= $folder === '' ? ' is-active' : '' ?>" href="<?= e(url('/admin/media', ['q' => $q])) ?>"<?= $folder === '' ? ' aria-current="page"' : '' ?>>All</a>
                <?php foreach (Media::FOLDERS as $key => $label): ?>
                    <a class="brix-a-tabs__tab<?= $folder === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/media', ['folder' => $key, 'q' => $q])) ?>"<?= $folder === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
            <form class="brix-a-filters" method="get" action="/admin/media" role="search">
                <?php if ($folder !== ''): ?><input type="hidden" name="folder" value="<?= e($folder) ?>"><?php endif; ?>
                <label class="brix-a-search">
                    <span class="brix-a-sr">Search images</span>
                    <?= icon('search') ?>
                    <input type="search" class="brix-a-input" name="q" value="<?= e($q) ?>" placeholder="Search name or alt text" maxlength="80">
                </label>
                <button type="submit" class="brix-a-btn brix-a-btn--ghost">Search</button>
            </form>
        </div>

        <?php if (!$result['items']): ?>
            <div class="brix-a-empty">
                <span class="brix-a-empty__icon"><?= icon('image') ?></span>
                <p><?= ($q !== '' || $folder !== '') ? 'No images match these filters.' : 'No images yet. Drop some into the upload area above.' ?></p>
            </div>
        <?php else: ?>
            <ul class="brix-a-tiles">
                <?php foreach ($result['items'] as $m):
                    $mid = (int) $m['id'];
                    $isSel = $selected && (int) $selected['id'] === $mid;
                ?>
                    <li>
                        <a class="brix-a-tile<?= $isSel ? ' is-selected' : '' ?>" href="<?= e(url('/admin/media', $filters + ['id' => $mid])) ?>#details"<?= $isSel ? ' aria-current="true"' : '' ?>>
                            <span class="brix-a-tile__img"><img src="<?= e($m['path']) ?>" alt="<?= e($m['alt_text']) ?>" loading="lazy"<?= $m['width'] ? ' width="' . (int) $m['width'] . '" height="' . (int) $m['height'] . '"' : '' ?>></span>
                            <span class="brix-a-tile__meta">
                                <span class="brix-a-tile__name"><?= e($m['original_name']) ?></span>
                                <span class="brix-a-tile__sub"><?= $m['width'] ? (int) $m['width'] . '×' . (int) $m['height'] . ' · ' : '' ?><?= e(Ui::bytes((int) $m['size_bytes'])) ?><?= $m['alt_text'] === '' ? ' · <span class="brix-a-warn-text">no alt</span>' : '' ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <footer class="brix-a-card__foot">
                <p class="brix-a-muted brix-a-small"><?= number_format($result['total']) ?> image<?= $result['total'] === 1 ? '' : 's' ?></p>
                <?= Ui::pagination($result, '/admin/media', ['folder' => $folder, 'q' => $q]) ?>
            </footer>
        <?php endif; ?>
    </section>

    <?php if ($selected):
        $sid = (int) $selected['id'];
        $absUrl = abs_url($selected['path']);
    ?>
        <aside class="brix-a-card brix-a-details" id="details" aria-labelledby="details-title" tabindex="-1">
            <header class="brix-a-card__head">
                <h2 class="brix-a-h2" id="details-title">Image details</h2>
                <a class="brix-a-iconbtn" href="<?= e($closeUrl) ?>" aria-label="Close details"><?= icon('x') ?></a>
            </header>
            <div class="brix-a-details__preview"><img src="<?= e($selected['path']) ?>" alt="<?= e($selected['alt_text']) ?>"></div>
            <div class="brix-a-details__body">
                <dl class="brix-a-dl">
                    <div><dt>File name</dt><dd class="brix-a-break"><?= e($selected['original_name']) ?></dd></div>
                    <div><dt>Dimensions</dt><dd><?= $selected['width'] ? (int) $selected['width'] . ' × ' . (int) $selected['height'] . ' px' : 'Unknown' ?></dd></div>
                    <div><dt>Size</dt><dd><?= e(Ui::bytes((int) $selected['size_bytes'])) ?> · <?= e(strtoupper(str_replace('image/', '', (string) $selected['mime_type']))) ?></dd></div>
                    <div><dt>Folder</dt><dd><?= e(Media::FOLDERS[$selected['folder']] ?? $selected['folder']) ?></dd></div>
                    <div><dt>WebP copy</dt><dd><?= $selected['webp_path'] ? Ui::pill('Yes') : Ui::pill('No') ?></dd></div>
                    <div><dt>Uploaded</dt><dd><?= e(format_date($selected['created_at'], 'j M Y, g:i a')) ?></dd></div>
                </dl>

                <div class="brix-a-field">
                    <label class="brix-a-label" for="media-url">File URL</label>
                    <div class="brix-a-copy">
                        <input class="brix-a-input" id="media-url" value="<?= e($absUrl) ?>" readonly>
                        <button type="button" class="brix-a-btn brix-a-btn--ghost brix-a-btn--sm" data-copy="#media-url"><?= icon('link') ?> <span data-copy-label>Copy URL</span></button>
                    </div>
                    <p class="brix-a-help brix-a-break">Path: <?= e($selected['path']) ?></p>
                </div>

                <div class="brix-a-usage">
                    <p class="brix-a-label">Used in</p>
                    <?php if (!$usage): ?>
                        <p class="brix-a-muted brix-a-small">Not used anywhere yet.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($usage as $u): ?>
                                <li><a href="<?= e($u['url']) ?>"><span class="brix-a-chip brix-a-chip--soft"><?= e($u['type']) ?></span> <?= e($u['label']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <form method="post" action="/admin/media/<?= $sid ?>" class="brix-a-details__form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="back" value="<?= e($back) ?>">
                    <div class="brix-a-field">
                        <div class="brix-a-label-row">
                            <label class="brix-a-label" for="alt_text">Alt text</label>
                            <span class="brix-a-counter" data-counter-for="alt_text"></span>
                        </div>
                        <textarea class="brix-a-input" id="alt_text" name="alt_text" rows="2" maxlength="255" placeholder="Describe the image for screen readers and search"<?= Ui::counter(125) ?>><?= e($selected['alt_text']) ?></textarea>
                        <p class="brix-a-help">Used wherever the image appears, unless a post sets its own.</p>
                    </div>
                    <button type="submit" class="brix-a-btn brix-a-btn--primary brix-a-btn--sm">Save alt text</button>
                </form>

                <form method="post" action="/admin/media/<?= $sid ?>/delete" class="brix-a-details__delete"
                      data-confirm="<?= $usage ? 'This image is used in ' . count($usage) . ' place' . (count($usage) === 1 ? '' : 's') . ', so it will not be deleted until you replace it there. Try anyway?' : 'Delete “' . e($selected['original_name']) . '” for good? This cannot be undone.' ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="back" value="<?= e($back) ?>">
                    <button type="submit" class="brix-a-btn brix-a-btn--danger-ghost brix-a-btn--sm"><?= icon('trash') ?> Delete image</button>
                    <?php if ($usage): ?><p class="brix-a-help">In use, so it cannot be deleted yet.</p><?php endif; ?>
                </form>
            </div>
        </aside>
    <?php endif; ?>
</div>
