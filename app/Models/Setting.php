<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

/**
 * Key/value site settings. Empty values hide their element on the site
 * (for example, an empty social link shows no icon).
 */
final class Setting
{
    /** Every editable setting with its default value. */
    public const DEFAULTS = [
        'site_name'                => 'BRIX COD',
        'install_url'              => '',
        'contact_email'            => '',
        'default_meta_description' => 'Add a one-page Cash on Delivery form to your Shopify store. OTP phone check for India, COD fees, dynamic shipping, prepaid discounts and order tracking.',
        'og_image_id'              => '',
        'footer_note'              => 'BRIX COD is a Shopify app for Cash on Delivery orders, with OTP phone verification for India.',
        'currency_symbol'          => '$',
        'trial_days'               => '7',
        'pricing_note'             => 'Every plan has every COD feature. Plans differ only in how many COD orders a month they include. Past the limit, the COD button pauses on the storefront until the 1st of next month.',
        'posts_per_page'           => '9',
        'social_x'                 => '',
        'social_linkedin'          => '',
        'social_instagram'         => '',
        'social_youtube'           => '',
        'social_facebook'          => '',
    ];

    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            $rows = DB::all('SELECT setting_key, setting_value FROM site_settings');
            self::$cache = self::DEFAULTS;
            foreach ($rows as $r) {
                self::$cache[$r['setting_key']] = $r['setting_value'];
            }
        }
        return self::$cache;
    }

    public static function get(string $key): ?string
    {
        $all = self::all();
        return isset($all[$key]) ? (string) $all[$key] : null;
    }

    /** Save known keys only; unknown keys are ignored. */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            if (!array_key_exists($key, self::DEFAULTS)) {
                continue;
            }
            DB::exec('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$key, trim((string) $value)]);
        }
        self::$cache = null;
    }
}
