<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Plan;
use App\Models\Setting;

final class PlanController extends BaseController
{
    private const SETTING_KEYS = ['currency_symbol', 'trial_days', 'pricing_note'];

    public function index(): void
    {
        Auth::require();
        $all = Setting::all();
        $settings = [];
        foreach (self::SETTING_KEYS as $key) {
            $settings[$key] = (string) ($all[$key] ?? '');
        }
        $plans = [];
        foreach (Plan::all(false) as $p) {
            $plans[(int) $p['id']] = [
                'id'            => (int) $p['id'],
                'plan_key'      => $p['plan_key'],
                'name'          => $p['name'],
                'tagline'       => $p['tagline'],
                'monthly_price' => self::num($p['monthly_price']),
                'annual_price'  => $p['annual_price'] === null ? '' : self::num($p['annual_price']),
                'order_limit'   => $p['order_limit'] === null ? '' : (string) $p['order_limit'],
                'is_active'     => (bool) $p['is_active'],
                'sort_order'    => (string) $p['sort_order'],
            ];
        }
        $this->show($plans, $settings, [], []);
    }

    public function update(): void
    {
        Auth::require();
        Csrf::check();
        $posted = is_array($_POST['plans'] ?? null) ? $_POST['plans'] : [];
        $plans = [];
        $planErrors = [];

        foreach (Plan::all(false) as $p) {
            $id = (int) $p['id'];
            $in = is_array($posted[$id] ?? null) ? $posted[$id] : null;
            if ($in === null) {
                continue; // plan not in the form (added after the page loaded); leave it unchanged
            }
            $f = static fn (string $k): string => is_string($in[$k] ?? null) ? trim($in[$k]) : '';
            $row = [
                'id'            => $id,
                'plan_key'      => $p['plan_key'],
                'name'          => $f('name'),
                'tagline'       => $f('tagline'),
                'monthly_price' => $f('monthly_price'),
                'annual_price'  => $f('annual_price'),
                'order_limit'   => $f('order_limit'),
                'is_active'     => !empty($in['is_active']),
                'sort_order'    => $f('sort_order'),
            ];
            $errors = Plan::validate($row) + $this->lengthErrors($row, [
                'name' => [60, 'plan name'], 'tagline' => [120, 'tagline'],
            ]);
            if ($row['sort_order'] !== '' && !preg_match('/^-?\d{1,4}$/', $row['sort_order'])) {
                $errors['sort_order'] = 'Use a whole number.';
            }
            if (is_numeric($row['monthly_price']) && (float) $row['monthly_price'] > 99999999) {
                $errors['monthly_price'] = 'That price is too large.';
            }
            if (is_numeric($row['annual_price']) && (float) $row['annual_price'] > 99999999) {
                $errors['annual_price'] = 'That price is too large.';
            }
            if ($row['order_limit'] !== '' && ctype_digit($row['order_limit']) && (int) $row['order_limit'] > 4000000000) {
                $errors['order_limit'] = 'That limit is too large.';
            }
            if ($errors) {
                $planErrors[$id] = $errors;
            }
            $plans[$id] = $row;
        }

        $settings = [];
        foreach (self::SETTING_KEYS as $key) {
            $settings[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        }
        $settingErrors = [];
        if ($settings['currency_symbol'] === '' || mb_strlen($settings['currency_symbol']) > 8) {
            $settingErrors['currency_symbol'] = 'Use a symbol of 1 to 8 characters, like $ or ₹.';
        }
        if (!preg_match('/^\d{1,3}$/', $settings['trial_days']) || (int) $settings['trial_days'] > 365) {
            $settingErrors['trial_days'] = 'Use a number of days from 0 to 365.';
        }
        if (mb_strlen($settings['pricing_note']) > 600) {
            $settingErrors['pricing_note'] = 'Keep the note under 600 characters.';
        }

        if ($planErrors || $settingErrors) {
            $this->show($plans, $settings, $planErrors, $settingErrors, 422);
            return;
        }

        foreach ($plans as $id => $row) {
            Plan::update($id, $row);
        }
        Setting::setMany($settings);
        Activity::log('updated', 'pricing', null, 'Plans and pricing');
        Session::flash('success', 'Pricing saved. The pricing page now shows these plans.');
        redirect('/admin/pricing');
    }

    private function show(array $plans, array $settings, array $planErrors, array $settingErrors, int $status = 200): void
    {
        $this->render('pricing/index', [
            'title'         => 'Pricing',
            'nav'           => 'pricing',
            'plans'         => $plans,
            'settings'      => $settings,
            'planErrors'    => $planErrors,
            'settingErrors' => $settingErrors,
        ], $status);
    }

    private static function num($n): string
    {
        $f = (float) $n;
        return floor($f) == $f ? (string) (int) $f : rtrim(rtrim(number_format($f, 2, '.', ''), '0'), '.');
    }
}
