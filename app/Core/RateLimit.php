<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Fixed-window rate limiter stored in MySQL (rate_limits). Keys are hashed, so
 * raw IPs and emails never touch the table.
 */
final class RateLimit
{
    /** Count one hit. Returns false when the bucket is already full. */
    public static function hit(string $bucket, string $key, int $max, int $windowSeconds): bool
    {
        if (self::tooMany($bucket, $key, $max, $windowSeconds)) {
            return false;
        }
        $hash = hash('sha256', $key);
        DB::exec(
            'INSERT INTO rate_limits (bucket, key_hash, hits, window_start) VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE
               hits = IF(window_start < NOW() - INTERVAL ? SECOND, 1, hits + 1),
               window_start = IF(window_start < NOW() - INTERVAL ? SECOND, NOW(), window_start)',
            [$bucket, $hash, $windowSeconds, $windowSeconds]
        );
        return true;
    }

    public static function tooMany(string $bucket, string $key, int $max, int $windowSeconds): bool
    {
        $hits = DB::value(
            'SELECT hits FROM rate_limits WHERE bucket = ? AND key_hash = ? AND window_start >= NOW() - INTERVAL ? SECOND',
            [$bucket, hash('sha256', $key), $windowSeconds]
        );
        return $hits !== null && (int) $hits >= $max;
    }

    public static function clear(string $bucket, string $key): void
    {
        DB::exec('DELETE FROM rate_limits WHERE bucket = ? AND key_hash = ?', [$bucket, hash('sha256', $key)]);
    }
}
