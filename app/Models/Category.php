<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Support\Slug;

final class Category
{
    /** Categories with their number of live posts (public filters hide empty ones). */
    public static function allWithLiveCounts(): array
    {
        return DB::all("SELECT c.*, COUNT(b.id) AS post_count
            FROM blog_categories c
            LEFT JOIN blogs b ON b.category_id = c.id AND b.status IN ('published','scheduled')
                AND b.published_at IS NOT NULL AND b.published_at <= NOW()
            GROUP BY c.id ORDER BY c.sort_order, c.name");
    }

    /** Admin list: every category with its total number of posts. */
    public static function allWithCounts(): array
    {
        return DB::all('SELECT c.*, COUNT(b.id) AS post_count
            FROM blog_categories c LEFT JOIN blogs b ON b.category_id = c.id
            GROUP BY c.id ORDER BY c.sort_order, c.name');
    }

    public static function options(): array
    {
        return DB::all('SELECT id, name FROM blog_categories ORDER BY sort_order, name');
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM blog_categories WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::one('SELECT * FROM blog_categories WHERE slug = ?', [$slug]);
    }

    public static function validate(array $d): array
    {
        $errors = [];
        $name = trim((string) ($d['name'] ?? ''));
        if ($name === '') {
            $errors['name'] = 'Add a name.';
        } elseif (mb_strlen($name) > 80) {
            $errors['name'] = 'Keep the name under 80 characters.';
        }
        if (mb_strlen((string) ($d['description'] ?? '')) > 300) {
            $errors['description'] = 'Keep the description under 300 characters.';
        }
        return $errors;
    }

    public static function save(array $d, ?int $id = null): int
    {
        $row = [
            'name'        => trim((string) $d['name']),
            'slug'        => Slug::unique('blog_categories', (string) (($d['slug'] ?? '') ?: $d['name']), $id),
            'description' => trim((string) ($d['description'] ?? '')),
            'sort_order'  => (int) ($d['sort_order'] ?? 0),
        ];
        if ($id) {
            DB::update('blog_categories', $id, $row);
            return $id;
        }
        return DB::insert('blog_categories', $row);
    }

    /** Posts in a deleted category keep existing with no category (FK SET NULL). */
    public static function delete(int $id): void
    {
        DB::exec('DELETE FROM blog_categories WHERE id = ?', [$id]);
    }
}
