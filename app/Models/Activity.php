<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Auth;
use App\Core\DB;

/** Content activity feed for the admin dashboard. */
final class Activity
{
    public static function log(string $action, string $entityType, ?int $entityId, string $label): void
    {
        try {
            DB::insert('activity_log', [
                'admin_id'    => Auth::id(),
                'action'      => mb_substr($action, 0, 40),
                'entity_type' => mb_substr($entityType, 0, 40),
                'entity_id'   => $entityId,
                'label'       => mb_substr($label, 0, 255),
            ]);
        } catch (\Throwable $e) {
            error_log('Activity log failed: ' . $e->getMessage());
        }
    }

    public static function recent(int $limit = 12): array
    {
        return DB::all('SELECT a.*, ad.name AS admin_name FROM activity_log a
            LEFT JOIN admins ad ON ad.id = a.admin_id ORDER BY a.created_at DESC, a.id DESC LIMIT ' . (int) $limit);
    }

    /** Daily counts for the last $days days (for the dashboard sparkline). */
    public static function perDay(int $days = 14): array
    {
        $rows = DB::all('SELECT DATE(created_at) AS d, COUNT(*) AS n FROM activity_log
            WHERE created_at >= CURDATE() - INTERVAL ? DAY GROUP BY DATE(created_at)', [$days - 1]);
        $map = array_column($rows, 'n', 'd');
        $out = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i day"));
            $out[] = ['date' => $d, 'count' => (int) ($map[$d] ?? 0)];
        }
        return $out;
    }
}
