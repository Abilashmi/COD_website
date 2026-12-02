<?php
/**
 * Import Word documents into the blog or case studies.
 *
 *   php database/import/docx.php blog "C:\path\Blog 1.docx" [--publish] [--author="Name"]
 *   php database/import/docx.php blog "C:\path\folder"            (every .docx in the folder)
 *   php database/import/docx.php case-study "C:\path\Story.docx"  [--publish]
 *
 * Blog documents: an optional 2-column table or "Key: value" lines before the title
 * (URL slug, SEO title, Meta description, Category, Tags, Excerpt, Author), the title
 * in Word's "Title" style, an optional "Author · Date · 6 min read" line, then the
 * article using Heading 1 / Heading 2 and normal Word lists.
 *
 * Case studies: the same, with Brand, Industry, Location and Website in the table, and
 * Heading 1 sections such as "Challenge", "Problems", "Solution", "Implementation",
 * "Results", "Testimonial". Metrics found in tables are imported UNVERIFIED: they stay
 * hidden on the site until someone ticks "Verified" in Admin > Case studies.
 *
 * Re-importing a document whose slug already exists updates that post or story.
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
define('BASE_PATH', dirname(__DIR__, 2));
require BASE_PATH . '/app/bootstrap.php';

use App\Core\DB;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Support\DocxReader;
use App\Support\Uploader;

$args = array_slice($argv, 1);
$type = $args[0] ?? '';
$target = $args[1] ?? '';
$publish = in_array('--publish', $args, true);
$author = null;
foreach ($args as $a) {
    if (str_starts_with($a, '--author=')) {
        $author = trim(substr($a, 9), "\"' ");
    }
}
if (!in_array($type, ['blog', 'case-study'], true) || $target === '') {
    fwrite(STDERR, "Usage: php database/import/docx.php blog|case-study <file.docx|folder> [--publish] [--author=\"Name\"]\n");
    exit(1);
}
$files = is_dir($target) ? (glob(rtrim($target, '/\\') . '/*.docx') ?: []) : [$target];
$files = array_values(array_filter($files, static fn ($f) => !str_starts_with(basename($f), '~$')));
if (!$files) {
    fwrite(STDERR, "No .docx files found at $target\n");
    exit(1);
}

$folder = $type === 'blog' ? 'blogs' : 'case-studies';
$firstImage = null;
$imageSaver = static function (string $name, string $bytes, string $alt) use ($folder, &$firstImage): ?string {
    $tmp = tempnam(sys_get_temp_dir(), 'docx');
    file_put_contents($tmp, $bytes);
    $res = Uploader::storeFromPath($tmp, $name, $folder, $alt);
    @unlink($tmp);
    if (!$res['ok']) {
        echo "   ! image $name skipped: {$res['error']}\n";
        return null;
    }
    $firstImage ??= (int) $res['id'];
    return $res['media']['path'];
};

$clean = static fn (string $s) => trim(preg_replace('/\s+/', ' ', $s) ?? $s);
$isPlaceholder = static fn (string $s) => $s === '' || str_starts_with(trim($s), '[');

foreach ($files as $file) {
    $firstImage = null;
    echo "\n→ " . basename($file) . "\n";
    try {
        $d = DocxReader::read($file, $imageSaver);
    } catch (Throwable $e) {
        echo "   ✗ " . $e->getMessage() . "\n";
        continue;
    }
    $m = $d['meta'];
    if ($d['title'] === '') {
        echo "   ✗ No title found (use Word's Title style, or Heading 1 for the title).\n";
        continue;
    }

    // Byline: "Author · Date · 6 min read"
    $bylineAuthor = '';
    $bylineDate = null;
    $minutes = 0;
    if ($d['byline'] !== '') {
        $parts = array_map('trim', preg_split('/\s*[·•|]\s*/u', $d['byline']) ?: []);
        foreach ($parts as $part) {
            if (preg_match('/(\d+)\s*min/i', $part, $mm)) {
                $minutes = (int) $mm[1];
            } elseif (!$isPlaceholder($part) && strtotime($part) !== false && preg_match('/\d/', $part)) {
                $bylineDate = date('Y-m-d H:i:s', strtotime($part));
            } elseif (!$isPlaceholder($part) && $bylineAuthor === '') {
                $bylineAuthor = $part;
            }
        }
    }
    $slug = slugify(preg_replace('#^/?(blog|case-studies)/#', '', ltrim((string) ($m['slug'] ?? ''), '/')) ?? '');

    if ($type === 'blog') {
        $categoryId = null;
        if (!empty($m['category'])) {
            $catName = $clean($m['category']);
            $cat = DB::one('SELECT id FROM blog_categories WHERE LOWER(name) = LOWER(?) OR slug = ?', [$catName, slugify($catName)]);
            $categoryId = $cat ? (int) $cat['id'] : Category::save(['name' => $catName]);
        }
        $existing = $slug !== '' ? DB::one('SELECT id, status, published_at, is_featured, featured_image_id FROM blogs WHERE slug = ?', [$slug]) : null;
        $firstPara = preg_match('#<p>(.*?)</p>#s', $d['html'], $pm) ? str_excerpt(html_entity_decode(strip_tags($pm[1]), ENT_QUOTES, 'UTF-8'), 300) : '';
        $data = [
            'title'             => $clean($d['title']),
            'slug'              => $slug ?: $d['title'],
            'excerpt'           => $clean($m['excerpt'] ?? '') ?: (!empty($m['meta_description']) ? $clean($m['meta_description']) : $firstPara),
            'content'           => $d['html'],
            'category_id'       => $categoryId,
            'featured_image_id' => $existing['featured_image_id'] ?? $firstImage,
            'author_name'       => $author ?? ($isPlaceholder($m['author'] ?? '') ? ($bylineAuthor ?: 'BRIX COD Team') : $clean($m['author'])),
            'author_role'       => '',
            'reading_time'      => $minutes,
            'seo_title'         => mb_substr($clean($m['seo_title'] ?? ''), 0, 120),
            'meta_description'  => mb_substr($clean($m['meta_description'] ?? ''), 0, 320),
            'status'            => $publish ? 'published' : ($existing['status'] ?? 'draft'),
            'published_at'      => $bylineDate ?? ($existing['published_at'] ?? date('Y-m-d H:i:s')),
            'is_featured'       => $existing['is_featured'] ?? 0,
            'tags'              => array_filter(array_map('trim', explode(',', (string) ($m['tags'] ?? '')))),
        ];
        $errors = Blog::validate($data);
        if ($errors) {
            echo '   ✗ ' . implode(' ', $errors) . "\n";
            continue;
        }
        $id = Blog::save($data, $existing ? (int) $existing['id'] : null);
        $post = Blog::find($id);
        echo '   ✓ ' . ($existing ? 'Updated' : 'Created') . " blog #$id ({$post['status']}): /blog/{$post['slug']}\n";
        echo "     category: " . ($post['category_name'] ?? '—') . " · author: {$post['author_name']} · {$post['reading_time']} min read"
            . " · SEO title: " . ($post['seo_title'] !== '' ? 'yes' : 'no') . ' · meta description: ' . ($post['meta_description'] !== '' ? 'yes' : 'no')
            . ' · images: ' . count($d['images']) . "\n";
        $unknown = array_diff(array_keys($m), ['slug', 'seo_title', 'meta_description', 'category', 'tags', 'excerpt', 'author']);
        if ($unknown) {
            echo '     note: ignored fields: ' . implode(', ', $unknown) . "\n";
        }
        continue;
    }

    /* ------------------------------------------------------ case study */
    $sections = ['introduction' => '', 'challenge' => '', 'existing_problems' => '', 'solution' => '', 'implementation' => '', 'results' => ''];
    $quote = '';
    $quoteBy = '';
    $metrics = [];
    $unmapped = [];
    foreach ($d['sections'] as $heading => $html) {
        $h = strtolower($heading);
        $field = match (true) {
            $heading === '_intro' || str_contains($h, 'about') || str_contains($h, 'introduc') || str_contains($h, 'overview') || str_contains($h, 'customer') => 'introduction',
            str_contains($h, 'problem') || str_contains($h, 'before') || str_contains($h, 'existing') || str_contains($h, 'pain') => 'existing_problems',
            str_contains($h, 'challenge') => 'challenge',
            str_contains($h, 'implement') || str_contains($h, 'set up') || str_contains($h, 'setup') || str_contains($h, 'how they') => 'implementation',
            str_contains($h, 'solution') || str_contains($h, 'why') || str_contains($h, 'brix') => 'solution',
            str_contains($h, 'result') || str_contains($h, 'impact') || str_contains($h, 'outcome') || str_contains($h, 'metric') => 'results',
            str_contains($h, 'testimonial') || str_contains($h, 'quote') || str_contains($h, 'in their words') => 'testimonial',
            default => null,
        };
        if ($field === 'testimonial') {
            $text = trim(html_entity_decode(strip_tags(str_replace(['</p>', '<br>'], "\n", $html)), ENT_QUOTES, 'UTF-8'));
            $lines = array_values(array_filter(array_map('trim', explode("\n", $text))));
            if ($lines && preg_match('/^[—–-]\s*(.+)$/u', end($lines), $by)) {
                $quoteBy = $by[1];
                array_pop($lines);
            }
            $quote = trim(implode(' ', $lines), " \"“”");
            continue;
        }
        // Metrics: table rows of [label, value] in the results section.
        if ($field === 'results' && preg_match_all('#<tr>(.*?)</tr>#s', $html, $rows)) {
            foreach (array_slice($rows[1], 1) as $row) {
                preg_match_all('#<t[dh]>(.*?)</t[dh]>#s', $row, $cells);
                $c = array_map(static fn ($x) => trim(html_entity_decode(strip_tags($x), ENT_QUOTES, 'UTF-8')), $cells[1]);
                if (count($c) >= 2 && preg_match('/^([^\d\-]*)(-?[\d,]*\.?\d+)\s*(.*)$/u', $c[1], $vm)) {
                    $metrics[] = ['label' => $c[0], 'prefix' => trim($vm[1]), 'value' => (float) str_replace(',', '', $vm[2]),
                        'suffix' => trim($vm[3]), 'decimals' => str_contains($vm[2], '.') ? min(2, strlen(substr(strrchr($vm[2], '.'), 1))) : 0,
                        'description' => $c[2] ?? '', 'is_verified' => 0];
                }
            }
        }
        if ($field === null) {
            $unmapped[] = $heading;
            $field = 'results';
            $html = '<h3>' . e($heading) . '</h3>' . $html;
        }
        $sections[$field] .= $html;
    }
    $plain = strtolower(strip_tags($d['html']));
    $featureHints = ['popup' => ['popup', 'cod form'], 'otp' => ['otp'], 'buttons' => ['buy it now', 'cart drawer', 'combo page'],
        'fees' => ['cod fee'], 'shipping' => ['shipping rule', 'pin code', 'dynamic shipping'], 'products' => ['unlisted', 'which products'],
        'paycards' => ['pay online'], 'prepaid' => ['prepaid'], 'analytics' => ['ga4', 'meta pixel'], 'status' => ['order status', 'webhook'],
        'dashboard' => ['dashboard'], 'protection' => ['fake order', 'per-ip', 'per-phone', 'rate limit']];
    $features = [];
    foreach ($featureHints as $key => $words) {
        foreach ($words as $w) {
            if (str_contains($plain, $w)) { $features[] = $key; break; }
        }
    }
    $brand = $clean($m['brand'] ?? '') ?: $clean(explode(':', $d['title'])[0]);
    $existing = DB::one('SELECT id, status, published_at FROM case_studies WHERE slug = ?', [$slug ?: slugify($brand)]);
    $introText = preg_match('#<p>(.*?)</p>#s', $sections['introduction'], $pm) ? str_excerpt(html_entity_decode(strip_tags($pm[1]), ENT_QUOTES, 'UTF-8'), 380) : '';
    $data = $sections + [
        'brand_name' => $brand, 'slug' => $slug ?: $brand, 'title' => $clean($d['title']),
        'industry' => $clean($m['industry'] ?? ''), 'location' => $clean($m['location'] ?? ''),
        'website_url' => $clean($m['website'] ?? ''), 'summary' => $clean($m['excerpt'] ?? '') ?: ($clean($m['meta_description'] ?? '') ?: $introText),
        'features_used' => $features, 'testimonial_quote' => $quote,
        'testimonial_author' => trim(explode(',', $quoteBy)[0] ?? ''), 'testimonial_role' => trim(implode(',', array_slice(explode(',', $quoteBy), 1))),
        'logo_id' => null, 'featured_image_id' => $firstImage,
        'seo_title' => mb_substr($clean($m['seo_title'] ?? ''), 0, 120), 'meta_description' => mb_substr($clean($m['meta_description'] ?? ''), 0, 320),
        'status' => $publish ? 'published' : ($existing['status'] ?? 'draft'),
        'published_at' => $existing['published_at'] ?? date('Y-m-d H:i:s'), 'metrics' => $metrics, 'is_featured' => 0,
    ];
    if ($data['website_url'] !== '' && !preg_match('#^https?://#i', $data['website_url'])) {
        $data['website_url'] = 'https://' . $data['website_url'];
    }
    $errors = CaseStudy::validate($data);
    if ($errors) {
        echo '   ✗ ' . implode(' ', $errors) . "\n";
        continue;
    }
    $id = CaseStudy::save($data, $existing ? (int) $existing['id'] : null);
    $s = CaseStudy::find($id);
    echo '   ✓ ' . ($existing ? 'Updated' : 'Created') . " case study #$id ({$s['status']}): /case-studies/{$s['slug']}\n";
    $filled = array_keys(array_filter($sections, static fn ($h) => trim(strip_tags($h)) !== ''));
    echo '     sections: ' . implode(', ', $filled) . ' · testimonial: ' . ($quote !== '' ? 'yes' : 'no')
        . ' · metrics: ' . count($metrics) . ' (unverified, hidden until verified in admin) · features: ' . implode(', ', $features) . "\n";
    if ($unmapped) {
        echo '     note: these headings were added to Results: ' . implode('; ', $unmapped) . "\n";
    }
}

/* Cross-link: where one post names another post's exact title, link it (first mention, outside existing links). */
$posts = DB::all('SELECT id, title, slug, content FROM blogs');
foreach ($posts as $p) {
    $html = $p['content'];
    $changed = false;
    foreach ($posts as $o) {
        if ($o['id'] === $p['id'] || mb_strlen($o['title']) < 12) {
            continue;
        }
        $needle = htmlspecialchars($o['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $parts = preg_split('#(<a\b[^>]*>.*?</a>|<[^>]+>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];
        foreach ($parts as $i => $part) {
            if ($part === '' || $part[0] === '<') {
                continue;
            }
            foreach ([$o['title'], $needle] as $n) {
                $pos = mb_stripos($part, $n);
                if ($pos !== false) {
                    $found = mb_substr($part, $pos, mb_strlen($n));
                    $parts[$i] = mb_substr($part, 0, $pos) . '<a href="/blog/' . $o['slug'] . '">' . $found . '</a>' . mb_substr($part, $pos + mb_strlen($n));
                    $changed = true;
                    break 2;
                }
            }
        }
        $html = implode('', $parts);
    }
    if ($changed && $html !== $p['content']) {
        DB::exec('UPDATE blogs SET content = ? WHERE id = ?', [$html, $p['id']]);
        echo "\n↔ Linked other article titles inside “{$p['title']}”\n";
    }
}
echo "\nDone.\n";
