<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Support\HtmlSanitizer;
use App\Support\Slug;

/**
 * Blog posts. A post is live when status is published/scheduled and
 * published_at has passed, so scheduled posts appear on time without a cron job.
 */
final class Blog
{
    public const STATUSES = ['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled'];

    private const LIVE = "b.status IN ('published','scheduled') AND b.published_at IS NOT NULL AND b.published_at <= NOW()";

    private const SELECT = 'SELECT b.*, c.name AS category_name, c.slug AS category_slug,
            m.path AS image_path, m.webp_path AS image_webp, m.width AS image_width,
            m.height AS image_height, m.alt_text AS image_alt
        FROM blogs b
        LEFT JOIN blog_categories c ON c.id = b.category_id
        LEFT JOIN media_library m ON m.id = b.featured_image_id';

    /* ------------------------------------------------------------ public */

    /**
     * @param array{category_id?:int|null, tag_id?:int|null, q?:string, exclude?:int[]} $f
     * @return array{items:array, total:int, page:int, pages:int, per_page:int}
     */
    public static function paginateLive(array $f = [], int $page = 1, int $perPage = 9): array
    {
        $where = [self::LIVE];
        $params = [];
        if (!empty($f['category_id'])) {
            $where[] = 'b.category_id = ?';
            $params[] = (int) $f['category_id'];
        }
        if (!empty($f['tag_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM blog_tag_relations r WHERE r.blog_id = b.id AND r.tag_id = ?)';
            $params[] = (int) $f['tag_id'];
        }
        if (($f['q'] ?? '') !== '') {
            $like = '%' . like_escape($f['q']) . '%';
            $where[] = '(b.title LIKE ? OR b.excerpt LIKE ? OR b.content LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        foreach (array_filter((array) ($f['exclude'] ?? [])) as $id) {
            $where[] = 'b.id <> ?';
            $params[] = (int) $id;
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM blogs b WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $rows = DB::all(self::SELECT . " WHERE $sqlWhere ORDER BY b.published_at DESC, b.id DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);

        return ['items' => self::hydrateMany($rows), 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    /** The newest featured post, or the newest post when none is featured. */
    public static function featured(): ?array
    {
        $row = DB::one(self::SELECT . ' WHERE ' . self::LIVE . ' ORDER BY b.is_featured DESC, b.published_at DESC LIMIT 1');
        return $row ? self::hydrate($row) : null;
    }

    public static function latest(int $limit = 3, array $excludeIds = []): array
    {
        $where = self::LIVE;
        $params = [];
        foreach (array_filter($excludeIds) as $id) {
            $where .= ' AND b.id <> ?';
            $params[] = (int) $id;
        }
        return self::hydrateMany(DB::all(self::SELECT . " WHERE $where ORDER BY b.published_at DESC LIMIT " . (int) $limit, $params));
    }

    public static function findLiveBySlug(string $slug): ?array
    {
        $row = DB::one(self::SELECT . ' WHERE b.slug = ? AND ' . self::LIVE . ' LIMIT 1', [$slug]);
        if (!$row) {
            return null;
        }
        $post = self::hydrate($row);
        $post['tags'] = Tag::forBlog((int) $post['id']);
        return $post;
    }

    /** Same category scores 2, each shared tag scores 1; ties go to the newest. */
    public static function related(array $post, int $limit = 3): array
    {
        $rows = DB::all(
            self::SELECT . ' WHERE ' . self::LIVE . ' AND b.id <> ?
             ORDER BY ((b.category_id <=> ?) * 2
                + (SELECT COUNT(*) FROM blog_tag_relations r WHERE r.blog_id = b.id
                   AND r.tag_id IN (SELECT t2.tag_id FROM blog_tag_relations t2 WHERE t2.blog_id = ?))) DESC,
                b.published_at DESC
             LIMIT ' . (int) $limit,
            [(int) $post['id'], $post['category_id'], (int) $post['id']]
        );
        return self::hydrateMany($rows);
    }

    public static function forSitemap(): array
    {
        return DB::all('SELECT slug, updated_at, published_at FROM blogs b WHERE ' . self::LIVE . ' ORDER BY published_at DESC');
    }

    /* ------------------------------------------------------------- admin */

    /** @param array{status?:string, q?:string, category_id?:int} $f */
    public static function adminPaginate(array $f = [], int $page = 1, int $perPage = 20): array
    {
        $where = ['1=1'];
        $params = [];
        switch ($f['status'] ?? '') {
            case 'live':
                $where[] = self::LIVE;
                break;
            case 'scheduled':
                $where[] = "b.status IN ('published','scheduled') AND b.published_at > NOW()";
                break;
            case 'draft':
                $where[] = "b.status = 'draft'";
                break;
        }
        if (($f['q'] ?? '') !== '') {
            $where[] = '(b.title LIKE ? OR b.slug LIKE ?)';
            $like = '%' . like_escape($f['q']) . '%';
            array_push($params, $like, $like);
        }
        if (!empty($f['category_id'])) {
            $where[] = 'b.category_id = ?';
            $params[] = (int) $f['category_id'];
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM blogs b WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $rows = DB::all(self::SELECT . " WHERE $sqlWhere ORDER BY b.updated_at DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);
        return ['items' => self::hydrateMany($rows), 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    public static function find(int $id): ?array
    {
        $row = DB::one(self::SELECT . ' WHERE b.id = ? LIMIT 1', [$id]);
        if (!$row) {
            return null;
        }
        $post = self::hydrate($row);
        $post['tags'] = Tag::forBlog($id);
        return $post;
    }

    /** @return array<string,string> field => message */
    public static function validate(array $d): array
    {
        $errors = [];
        if (trim((string) ($d['title'] ?? '')) === '') {
            $errors['title'] = 'Add a title.';
        } elseif (mb_strlen($d['title']) > 200) {
            $errors['title'] = 'Keep the title under 200 characters.';
        }
        if (trim(strip_tags((string) ($d['content'] ?? ''), '<img>')) === '') {
            $errors['content'] = 'Write the article before saving.';
        }
        if (!array_key_exists((string) ($d['status'] ?? ''), self::STATUSES)) {
            $errors['status'] = 'Choose a status.';
        }
        if (($d['status'] ?? '') === 'scheduled' && empty($d['published_at'])) {
            $errors['published_at'] = 'Pick the date and time to publish.';
        }
        if (!empty($d['published_at']) && strtotime((string) $d['published_at']) === false) {
            $errors['published_at'] = 'That date is not valid.';
        }
        if (($d['slug'] ?? '') !== '' && slugify((string) $d['slug']) === '') {
            $errors['slug'] = 'Use letters, numbers and hyphens.';
        }
        if (mb_strlen((string) ($d['excerpt'] ?? '')) > 400) {
            $errors['excerpt'] = 'Keep the excerpt under 400 characters.';
        }
        if (mb_strlen((string) ($d['seo_title'] ?? '')) > 120) {
            $errors['seo_title'] = 'Keep the SEO title under 120 characters.';
        }
        if (mb_strlen((string) ($d['meta_description'] ?? '')) > 320) {
            $errors['meta_description'] = 'Keep the meta description under 320 characters.';
        }
        return $errors;
    }

    /**
     * Create or update a post. Content is sanitised here, so every caller gets
     * the same protection. Returns the post id.
     */
    public static function save(array $d, ?int $id = null, ?int $adminId = null): int
    {
        $content = HtmlSanitizer::clean((string) $d['content']);
        [$status, $publishedAt] = publish_state((string) $d['status'], $d['published_at'] ?? null);
        $readingTime = (int) ($d['reading_time'] ?? 0) ?: reading_minutes($content);

        $row = [
            'title'             => trim((string) $d['title']),
            'slug'              => Slug::unique('blogs', (string) (($d['slug'] ?? '') ?: $d['title']), $id),
            'excerpt'           => trim((string) ($d['excerpt'] ?? '')) ?: str_excerpt($content, 220),
            'content'           => $content,
            'category_id'       => ((int) ($d['category_id'] ?? 0)) ?: null,
            'featured_image_id' => ((int) ($d['featured_image_id'] ?? 0)) ?: null,
            'author_name'       => trim((string) ($d['author_name'] ?? '')),
            'author_role'       => trim((string) ($d['author_role'] ?? '')),
            'reading_time'      => max(1, min(120, $readingTime)),
            'seo_title'         => trim((string) ($d['seo_title'] ?? '')),
            'meta_description'  => trim((string) ($d['meta_description'] ?? '')),
            'status'            => $status,
            'is_featured'       => empty($d['is_featured']) ? 0 : 1,
            'published_at'      => $publishedAt,
        ];

        return DB::transaction(static function () use ($row, $id, $adminId, $d): int {
            if ($id) {
                DB::update('blogs', $id, $row);
            } else {
                $row['created_by'] = $adminId;
                $id = DB::insert('blogs', $row);
            }
            Tag::sync($id, (array) ($d['tags'] ?? []));
            return $id;
        });
    }

    public static function setStatus(int $id, string $status): void
    {
        if ($status === 'published') {
            DB::exec("UPDATE blogs SET status = 'published',
                published_at = IF(published_at IS NULL OR published_at > NOW(), NOW(), published_at) WHERE id = ?", [$id]);
        } else {
            DB::exec("UPDATE blogs SET status = 'draft' WHERE id = ?", [$id]);
        }
    }

    public static function delete(int $id): void
    {
        DB::exec('DELETE FROM blogs WHERE id = ?', [$id]);
    }

    /** @return array{total:int, live:int, drafts:int, scheduled:int} */
    public static function counts(): array
    {
        $r = DB::one("SELECT COUNT(*) AS total,
            SUM(" . self::LIVE . ") AS live,
            SUM(b.status = 'draft') AS drafts,
            SUM(b.status IN ('published','scheduled') AND b.published_at > NOW()) AS scheduled
            FROM blogs b");
        return array_map('intval', $r ?? ['total' => 0, 'live' => 0, 'drafts' => 0, 'scheduled' => 0]);
    }

    /** Human status for admin tables: Live, Scheduled or Draft. */
    public static function displayStatus(array $post): string
    {
        if ($post['status'] === 'draft') {
            return 'Draft';
        }
        return (!empty($post['published_at']) && strtotime($post['published_at']) > time()) ? 'Scheduled' : 'Live';
    }

    /* ----------------------------------------------------------- helpers */

    public static function hydrate(array $row): array
    {
        $row['image'] = $row['image_path'] ? [
            'path' => $row['image_path'], 'webp_path' => $row['image_webp'],
            'width' => $row['image_width'], 'height' => $row['image_height'],
            'alt_text' => $row['image_alt'] ?: $row['title'],
        ] : null;
        $row['url'] = '/blog/' . $row['slug'];
        return $row;
    }

    private static function hydrateMany(array $rows): array
    {
        return array_map([self::class, 'hydrate'], $rows);
    }
}
