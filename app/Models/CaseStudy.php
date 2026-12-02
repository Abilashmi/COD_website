<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Support\HtmlSanitizer;
use App\Support\Slug;

/**
 * Customer stories. Metrics are shown on the public site only when an admin
 * has ticked "verified" for that metric; nothing unverified is ever published.
 */
final class CaseStudy
{
    public const STATUSES = Blog::STATUSES;

    /** Long-form story sections, in reading order. */
    public const SECTIONS = [
        'introduction'      => 'Customer introduction',
        'challenge'         => 'Business challenge',
        'existing_problems' => 'Problems with the existing COD process',
        'solution'          => 'Solution',
        'implementation'    => 'BRIX COD implementation',
        'results'           => 'Results',
    ];

    private const LIVE = "s.status IN ('published','scheduled') AND s.published_at IS NOT NULL AND s.published_at <= NOW()";

    private const SELECT = 'SELECT s.*,
            l.path AS logo_path, l.webp_path AS logo_webp, l.width AS logo_width, l.height AS logo_height, l.alt_text AS logo_alt,
            m.path AS image_path, m.webp_path AS image_webp, m.width AS image_width, m.height AS image_height, m.alt_text AS image_alt
        FROM case_studies s
        LEFT JOIN media_library l ON l.id = s.logo_id
        LEFT JOIN media_library m ON m.id = s.featured_image_id';

    /* ------------------------------------------------------------ public */

    public static function paginateLive(string $industrySlug = '', int $page = 1, int $perPage = 9, array $exclude = []): array
    {
        $where = [self::LIVE];
        $params = [];
        if ($industrySlug !== '') {
            $where[] = 's.industry_slug = ?';
            $params[] = $industrySlug;
        }
        foreach (array_filter($exclude) as $id) {
            $where[] = 's.id <> ?';
            $params[] = (int) $id;
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM case_studies s WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $rows = DB::all(self::SELECT . " WHERE $sqlWhere ORDER BY s.is_featured DESC, s.published_at DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);
        $items = self::withMetrics(array_map([self::class, 'hydrate'], $rows), true);
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    public static function featured(int $limit = 3): array
    {
        $rows = DB::all(self::SELECT . ' WHERE ' . self::LIVE . ' ORDER BY s.is_featured DESC, s.published_at DESC LIMIT ' . (int) $limit);
        return self::withMetrics(array_map([self::class, 'hydrate'], $rows), true);
    }

    public static function findLiveBySlug(string $slug): ?array
    {
        $row = DB::one(self::SELECT . ' WHERE s.slug = ? AND ' . self::LIVE . ' LIMIT 1', [$slug]);
        if (!$row) {
            return null;
        }
        $story = self::hydrate($row);
        $story['metrics'] = self::metrics((int) $story['id'], true);
        return $story;
    }

    public static function related(array $story, int $limit = 2): array
    {
        $rows = DB::all(self::SELECT . ' WHERE ' . self::LIVE . ' AND s.id <> ?
            ORDER BY (s.industry_slug = ?) DESC, s.published_at DESC LIMIT ' . (int) $limit,
            [(int) $story['id'], (string) $story['industry_slug']]);
        return self::withMetrics(array_map([self::class, 'hydrate'], $rows), true);
    }

    /** Industries that have at least one live story, for the filter chips. */
    public static function industries(): array
    {
        return DB::all("SELECT s.industry, s.industry_slug, COUNT(*) AS story_count FROM case_studies s
            WHERE " . self::LIVE . " AND s.industry_slug <> '' GROUP BY s.industry_slug, s.industry ORDER BY s.industry");
    }

    public static function forSitemap(): array
    {
        return DB::all('SELECT slug, updated_at FROM case_studies s WHERE ' . self::LIVE . ' ORDER BY published_at DESC');
    }

    /* ------------------------------------------------------------- admin */

    public static function adminPaginate(array $f = [], int $page = 1, int $perPage = 20): array
    {
        $where = ['1=1'];
        $params = [];
        switch ($f['status'] ?? '') {
            case 'live':
                $where[] = self::LIVE;
                break;
            case 'scheduled':
                $where[] = "s.status IN ('published','scheduled') AND s.published_at > NOW()";
                break;
            case 'draft':
                $where[] = "s.status = 'draft'";
                break;
        }
        if (($f['q'] ?? '') !== '') {
            $like = '%' . like_escape($f['q']) . '%';
            $where[] = '(s.brand_name LIKE ? OR s.title LIKE ? OR s.industry LIKE ?)';
            array_push($params, $like, $like, $like);
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM case_studies s WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $rows = DB::all(self::SELECT . " WHERE $sqlWhere ORDER BY s.updated_at DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);
        return ['items' => array_map([self::class, 'hydrate'], $rows), 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    public static function find(int $id): ?array
    {
        $row = DB::one(self::SELECT . ' WHERE s.id = ? LIMIT 1', [$id]);
        if (!$row) {
            return null;
        }
        $story = self::hydrate($row);
        $story['metrics'] = self::metrics($id, false);
        return $story;
    }

    public static function metrics(int $id, bool $verifiedOnly): array
    {
        return DB::all('SELECT * FROM case_study_metrics WHERE case_study_id = ?'
            . ($verifiedOnly ? ' AND is_verified = 1' : '') . ' ORDER BY sort_order, id', [$id]);
    }

    public static function industryOptions(): array
    {
        return array_column(DB::all("SELECT DISTINCT industry FROM case_studies WHERE industry <> '' ORDER BY industry"), 'industry');
    }

    public static function validate(array $d): array
    {
        $errors = [];
        if (trim((string) ($d['brand_name'] ?? '')) === '') {
            $errors['brand_name'] = 'Add the customer brand name.';
        }
        if (trim((string) ($d['title'] ?? '')) === '') {
            $errors['title'] = 'Add a story headline.';
        }
        if (!array_key_exists((string) ($d['status'] ?? ''), self::STATUSES)) {
            $errors['status'] = 'Choose a status.';
        }
        if (($d['status'] ?? '') === 'scheduled' && empty($d['published_at'])) {
            $errors['published_at'] = 'Pick the date and time to publish.';
        }
        $url = trim((string) ($d['website_url'] ?? ''));
        if ($url !== '' && !preg_match('#^https?://#i', $url)) {
            $errors['website_url'] = 'Start the website address with https://';
        }
        foreach ((array) ($d['metrics'] ?? []) as $i => $m) {
            if (trim((string) ($m['label'] ?? '')) !== '' && !is_numeric($m['value'] ?? null)) {
                $errors["metrics.$i"] = 'Metric values must be numbers.';
            }
        }
        if (($d['status'] ?? 'draft') !== 'draft' && str_contains((string) ($d['brand_name'] ?? '') . ($d['title'] ?? ''), '[')) {
            $errors['brand_name'] = 'Replace the [placeholder] text before publishing.';
        }
        return $errors;
    }

    /** Create or update a story and replace its metrics. Returns the id. */
    public static function save(array $d, ?int $id = null, ?int $adminId = null): int
    {
        [$status, $publishedAt] = publish_state((string) $d['status'], $d['published_at'] ?? null);
        $industry = trim((string) ($d['industry'] ?? ''));
        $features = array_intersect(array_map('strval', (array) ($d['features_used'] ?? [])), array_keys(content('features')));

        $row = [
            'brand_name'         => trim((string) $d['brand_name']),
            'slug'               => Slug::unique('case_studies', (string) (($d['slug'] ?? '') ?: $d['brand_name']), $id),
            'title'              => trim((string) $d['title']),
            'industry'           => $industry,
            'industry_slug'      => slugify($industry),
            'location'           => trim((string) ($d['location'] ?? '')),
            'website_url'        => trim((string) ($d['website_url'] ?? '')),
            'summary'            => trim((string) ($d['summary'] ?? '')),
            'features_used'      => implode(',', $features),
            'testimonial_quote'  => trim((string) ($d['testimonial_quote'] ?? '')),
            'testimonial_author' => trim((string) ($d['testimonial_author'] ?? '')),
            'testimonial_role'   => trim((string) ($d['testimonial_role'] ?? '')),
            'logo_id'            => ((int) ($d['logo_id'] ?? 0)) ?: null,
            'featured_image_id'  => ((int) ($d['featured_image_id'] ?? 0)) ?: null,
            'seo_title'          => trim((string) ($d['seo_title'] ?? '')),
            'meta_description'   => trim((string) ($d['meta_description'] ?? '')),
            'status'             => $status,
            'is_featured'        => empty($d['is_featured']) ? 0 : 1,
            'published_at'       => $publishedAt,
        ];
        foreach (array_keys(self::SECTIONS) as $field) {
            $row[$field] = HtmlSanitizer::clean((string) ($d[$field] ?? ''));
        }

        return DB::transaction(static function () use ($row, $id, $adminId, $d): int {
            if ($id) {
                DB::update('case_studies', $id, $row);
            } else {
                $row['created_by'] = $adminId;
                $id = DB::insert('case_studies', $row);
            }
            DB::exec('DELETE FROM case_study_metrics WHERE case_study_id = ?', [$id]);
            $order = 0;
            foreach ((array) ($d['metrics'] ?? []) as $m) {
                $label = trim((string) ($m['label'] ?? ''));
                if ($label === '' || !is_numeric($m['value'] ?? null)) {
                    continue;
                }
                DB::insert('case_study_metrics', [
                    'case_study_id' => $id,
                    'label'         => mb_substr($label, 0, 120),
                    'value'         => (float) $m['value'],
                    'decimals'      => max(0, min(2, (int) ($m['decimals'] ?? 0))),
                    'prefix'        => mb_substr(trim((string) ($m['prefix'] ?? '')), 0, 8),
                    'suffix'        => mb_substr(trim((string) ($m['suffix'] ?? '')), 0, 16),
                    'description'   => mb_substr(trim((string) ($m['description'] ?? '')), 0, 200),
                    'is_verified'   => empty($m['is_verified']) ? 0 : 1,
                    'sort_order'    => $order++,
                ]);
            }
            return $id;
        });
    }

    public static function setStatus(int $id, string $status): void
    {
        if ($status === 'published') {
            DB::exec("UPDATE case_studies SET status = 'published',
                published_at = IF(published_at IS NULL OR published_at > NOW(), NOW(), published_at) WHERE id = ?", [$id]);
        } else {
            DB::exec("UPDATE case_studies SET status = 'draft' WHERE id = ?", [$id]);
        }
    }

    public static function delete(int $id): void
    {
        DB::exec('DELETE FROM case_studies WHERE id = ?', [$id]);
    }

    public static function counts(): array
    {
        $r = DB::one("SELECT COUNT(*) AS total, SUM(" . self::LIVE . ") AS live, SUM(s.status = 'draft') AS drafts,
            SUM(s.status IN ('published','scheduled') AND s.published_at > NOW()) AS scheduled FROM case_studies s");
        return array_map('intval', $r ?? ['total' => 0, 'live' => 0, 'drafts' => 0, 'scheduled' => 0]);
    }

    /* ----------------------------------------------------------- helpers */

    public static function hydrate(array $row): array
    {
        $row['logo'] = $row['logo_path'] ? [
            'path' => $row['logo_path'], 'webp_path' => $row['logo_webp'], 'width' => $row['logo_width'],
            'height' => $row['logo_height'], 'alt_text' => $row['logo_alt'] ?: $row['brand_name'] . ' logo',
        ] : null;
        $row['image'] = $row['image_path'] ? [
            'path' => $row['image_path'], 'webp_path' => $row['image_webp'], 'width' => $row['image_width'],
            'height' => $row['image_height'], 'alt_text' => $row['image_alt'] ?: $row['title'],
        ] : null;
        $row['features'] = array_values(array_filter(explode(',', (string) $row['features_used'])));
        $row['url'] = '/case-studies/' . $row['slug'];
        return $row;
    }

    private static function withMetrics(array $items, bool $verifiedOnly): array
    {
        foreach ($items as &$item) {
            $item['metrics'] = self::metrics((int) $item['id'], $verifiedOnly);
        }
        return $items;
    }
}
