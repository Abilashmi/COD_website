<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\DB;

final class Slug
{
    private const TABLES = ['blogs', 'case_studies', 'blog_categories', 'blog_tags'];

    /** A slug for $text that no other row in $table uses (adds -2, -3, ...). */
    public static function unique(string $table, string $text, ?int $ignoreId = null): string
    {
        if (!in_array($table, self::TABLES, true)) {
            throw new \InvalidArgumentException('Slug table not allowed: ' . $table);
        }
        $base = mb_substr(slugify($text), 0, 180) ?: 'item';
        $base = rtrim($base, '-');
        $slug = $base;
        $n = 2;
        while (DB::value("SELECT 1 FROM `$table` WHERE slug = ? AND id <> ? LIMIT 1", [$slug, (int) $ignoreId])) {
            $slug = $base . '-' . $n++;
        }
        return $slug;
    }
}
