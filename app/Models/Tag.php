<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Support\Slug;

final class Tag
{
    public static function allWithCounts(): array
    {
        return DB::all('SELECT t.*, COUNT(r.blog_id) AS post_count
            FROM blog_tags t LEFT JOIN blog_tag_relations r ON r.tag_id = t.id
            GROUP BY t.id ORDER BY t.name');
    }

    public static function names(): array
    {
        return array_column(DB::all('SELECT name FROM blog_tags ORDER BY name'), 'name');
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM blog_tags WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::one('SELECT * FROM blog_tags WHERE slug = ?', [$slug]);
    }

    public static function forBlog(int $blogId): array
    {
        return DB::all('SELECT t.id, t.name, t.slug FROM blog_tags t
            JOIN blog_tag_relations r ON r.tag_id = t.id WHERE r.blog_id = ? ORDER BY t.name', [$blogId]);
    }

    /** Replace a post's tags with $names, creating tags that do not exist yet. */
    public static function sync(int $blogId, array $names): void
    {
        DB::exec('DELETE FROM blog_tag_relations WHERE blog_id = ?', [$blogId]);
        $seen = [];
        foreach ($names as $name) {
            $name = trim(preg_replace('/\s+/', ' ', (string) $name) ?? '');
            $slug = slugify($name);
            if ($name === '' || $slug === '' || isset($seen[$slug]) || mb_strlen($name) > 60) {
                continue;
            }
            $seen[$slug] = true;
            $tagId = (int) (DB::value('SELECT id FROM blog_tags WHERE slug = ?', [$slug])
                ?: DB::insert('blog_tags', ['name' => $name, 'slug' => $slug]));
            DB::exec('INSERT IGNORE INTO blog_tag_relations (blog_id, tag_id) VALUES (?, ?)', [$blogId, $tagId]);
        }
    }

    public static function rename(int $id, string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            return;
        }
        DB::update('blog_tags', $id, ['name' => $name, 'slug' => Slug::unique('blog_tags', $name, $id)]);
    }

    public static function delete(int $id): void
    {
        DB::exec('DELETE FROM blog_tags WHERE id = ?', [$id]);
    }
}
