<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Pricing plans, edited in Admin > Pricing. Seeded from the BRIX COD app's
 * plan config (app/config/plans.js): every plan has every COD feature and
 * plans differ by COD orders a month.
 */
final class Plan
{
    private static ?array $cache = null;

    public static function all(bool $activeOnly = true): array
    {
        if ($activeOnly && self::$cache !== null) {
            return self::$cache;
        }
        $rows = DB::all('SELECT * FROM pricing_plans' . ($activeOnly ? ' WHERE is_active = 1' : '') . ' ORDER BY sort_order, monthly_price');
        $prev = 0;
        foreach ($rows as &$p) {
            $p['monthly_price'] = (float) $p['monthly_price'];
            $p['annual_price'] = $p['annual_price'] === null ? null : (float) $p['annual_price'];
            $p['order_limit'] = $p['order_limit'] === null ? null : (int) $p['order_limit'];
            $p['order_from'] = $prev + 1;
            $p['is_free'] = $p['monthly_price'] <= 0;
            $p['annual_saving'] = ($p['annual_price'] !== null && !$p['is_free'])
                ? max(0, $p['monthly_price'] * 12 - $p['annual_price']) : 0;
            if ($p['order_limit'] !== null) {
                $prev = $p['order_limit'];
            }
        }
        unset($p);
        if ($activeOnly) {
            self::$cache = $rows;
        }
        return $rows;
    }

    /** True when at least one paid plan has a yearly price. */
    public static function hasAnnual(array $plans): bool
    {
        foreach ($plans as $p) {
            if (!$p['is_free'] && $p['annual_price'] !== null) {
                return true;
            }
        }
        return false;
    }

    /** Smallest active plan that covers $orders COD orders a month. */
    public static function forOrders(int $orders): ?array
    {
        foreach (self::all() as $p) {
            if ($p['order_limit'] === null || $orders <= $p['order_limit']) {
                return $p;
            }
        }
        return null;
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM pricing_plans WHERE id = ?', [$id]);
    }

    public static function validate(array $d): array
    {
        $errors = [];
        if (trim((string) ($d['name'] ?? '')) === '') {
            $errors['name'] = 'Add a plan name.';
        }
        if (!is_numeric($d['monthly_price'] ?? null) || (float) $d['monthly_price'] < 0) {
            $errors['monthly_price'] = 'Monthly price must be 0 or more.';
        }
        if (($d['annual_price'] ?? '') !== '' && (!is_numeric($d['annual_price']) || (float) $d['annual_price'] < 0)) {
            $errors['annual_price'] = 'Yearly price must be 0 or more, or empty.';
        }
        if (($d['order_limit'] ?? '') !== '' && (!ctype_digit((string) $d['order_limit']) || (int) $d['order_limit'] < 1)) {
            $errors['order_limit'] = 'Order limit must be a whole number, or empty for no limit.';
        }
        return $errors;
    }

    public static function update(int $id, array $d): void
    {
        DB::update('pricing_plans', $id, [
            'name'          => trim((string) $d['name']),
            'tagline'       => trim((string) ($d['tagline'] ?? '')),
            'monthly_price' => (float) $d['monthly_price'],
            'annual_price'  => ($d['annual_price'] ?? '') === '' ? null : (float) $d['annual_price'],
            'order_limit'   => ($d['order_limit'] ?? '') === '' ? null : (int) $d['order_limit'],
            'is_active'     => empty($d['is_active']) ? 0 : 1,
            'sort_order'    => (int) ($d['sort_order'] ?? 0),
        ]);
        self::$cache = null;
    }
}
