<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Media library rows. Deleting is "safe": a file that a post, story or
 * setting still uses is never removed; usage() says where it is used.
 */
final class Media
{
    public const FOLDERS = ['blogs' => 'Blogs', 'case-studies' => 'Case studies', 'media' => 'General'];

    public static function create(array $row): int
    {
        return DB::insert('media_library', [
            'folder'        => $row['folder'],
            'path'          => $row['path'],
            'webp_path'     => $row['webp_path'] ?? null,
            'original_name' => mb_substr((string) $row['original_name'], 0, 255),
            'mime_type'     => $row['mime_type'],
            'size_bytes'    => (int) $row['size_bytes'],
            'width'         => $row['width'] ?? null,
            'height'        => $row['height'] ?? null,
            'alt_text'      => mb_substr((string) ($row['alt_text'] ?? ''), 0, 255),
            'uploaded_by'   => $row['uploaded_by'] ?? null,
        ]);
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM media_library WHERE id = ?', [$id]);
    }

    public static function paginate(string $folder = '', string $q = '', int $page = 1, int $perPage = 24): array
    {
        $where = ['1=1'];
        $params = [];
        if (isset(self::FOLDERS[$folder])) {
            $where[] = 'folder = ?';
            $params[] = $folder;
        }
        if ($q !== '') {
            $like = '%' . like_escape($q) . '%';
            $where[] = '(original_name LIKE ? OR alt_text LIKE ?)';
            array_push($params, $like, $like);
        }
        $sqlWhere = implode(' AND ', $where);
        $total = (int) DB::value("SELECT COUNT(*) FROM media_library WHERE $sqlWhere", $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $items = DB::all("SELECT * FROM media_library WHERE $sqlWhere ORDER BY created_at DESC, id DESC LIMIT "
            . (int) $perPage . ' OFFSET ' . (int) (($page - 1) * $perPage), $params);
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    public static function updateAlt(int $id, string $alt): void
    {
        DB::exec('UPDATE media_library SET alt_text = ? WHERE id = ?', [mb_substr(trim($alt), 0, 255), $id]);
    }

    /** @return array<int, array{type:string, label:string, url:string}> */
    public static function usage(int $id): array
    {
        $media = self::find($id);
        if (!$media) {
            return [];
        }
        $uses = [];
        $like = '%' . like_escape($media['path']) . '%';

        foreach (DB::all('SELECT id, title FROM blogs WHERE featured_image_id = ? OR content LIKE ?', [$id, $like]) as $b) {
            $uses[] = ['type' => 'Blog', 'label' => $b['title'], 'url' => '/admin/blogs/' . $b['id'] . '/edit'];
        }
        $sections = implode(' LIKE ? OR ', array_keys(CaseStudy::SECTIONS)) . ' LIKE ?';
        $params = array_merge([$id, $id], array_fill(0, count(CaseStudy::SECTIONS), $like));
        foreach (DB::all("SELECT id, brand_name FROM case_studies WHERE logo_id = ? OR featured_image_id = ? OR $sections", $params) as $s) {
            $uses[] = ['type' => 'Case study', 'label' => $s['brand_name'], 'url' => '/admin/case-studies/' . $s['id'] . '/edit'];
        }
        if ((string) Setting::get('og_image_id') === (string) $id) {
            $uses[] = ['type' => 'Setting', 'label' => 'Default social share image', 'url' => '/admin/settings'];
        }
        return $uses;
    }

    /**
     * Delete a file that nothing uses. Returns the list of uses when it is
     * still in use (and deletes nothing), or an empty array on success.
     */
    public static function delete(int $id): array
    {
        $media = self::find($id);
        if (!$media) {
            return [];
        }
        $uses = self::usage($id);
        if ($uses) {
            return $uses;
        }
        DB::exec('DELETE FROM media_library WHERE id = ?', [$id]);
        foreach ([$media['path'], $media['webp_path']] as $webPath) {
            if (!$webPath || !str_starts_with($webPath, '/uploads/')) {
                continue;
            }
            $file = realpath(BASE_PATH . '/public' . $webPath);
            $root = realpath(BASE_PATH . '/public/uploads');
            if ($file && $root && str_starts_with($file, $root) && is_file($file)) {
                @unlink($file);
            }
        }
        return [];
    }

    public static function count(): int
    {
        return (int) DB::value('SELECT COUNT(*) FROM media_library');
    }

    /** Shape used by the admin media picker. */
    public static function toPicker(array $m): array
    {
        return [
            'id' => (int) $m['id'], 'path' => $m['path'], 'webp_path' => $m['webp_path'],
            'name' => $m['original_name'], 'alt' => $m['alt_text'], 'width' => $m['width'],
            'height' => $m['height'], 'size' => (int) $m['size_bytes'], 'folder' => $m['folder'],
        ];
    }
}
