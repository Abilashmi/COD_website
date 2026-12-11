<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\View;

/**
 * Small view helpers for admin templates. Everything returned here is
 * already escaped and safe to echo.
 */
final class Ui
{
    private const PILLS = [
        'live' => 'live', 'published' => 'live', 'scheduled' => 'scheduled', 'draft' => 'draft',
        'new' => 'new', 'read' => 'read', 'replied' => 'replied', 'archived' => 'archived',
        'active' => 'live', 'hidden' => 'draft', 'yes' => 'live', 'no' => 'archived',
    ];

    public static function pill(string $label): string
    {
        $kind = self::PILLS[strtolower($label)] ?? 'read';
        return '<span class="brix-a-pill brix-a-pill--' . $kind . '">' . e($label) . '</span>';
    }

    /** Inline field error, linked from the input with aria-describedby. */
    public static function error(array $errors, string $key): string
    {
        if (empty($errors[$key])) {
            return '';
        }
        return '<p class="brix-a-error" id="err-' . e(self::id($key)) . '">' . e($errors[$key]) . '</p>';
    }

    /** aria attributes for an input whose field may have an error. */
    public static function invalid(array $errors, string $key): string
    {
        return empty($errors[$key]) ? '' : ' aria-invalid="true" aria-describedby="err-' . e(self::id($key)) . '"';
    }

    public static function fieldClass(array $errors, string $key): string
    {
        return 'brix-a-field' . (empty($errors[$key]) ? '' : ' brix-a-field--error');
    }

    public static function id(string $key): string
    {
        return trim(preg_replace('/[^a-z0-9]+/i', '-', $key) ?? '', '-');
    }

    /** Value for <input type="datetime-local">. */
    public static function dtLocal(?string $datetime): string
    {
        $ts = $datetime ? strtotime($datetime) : false;
        return $ts ? date('Y-m-d\TH:i', $ts) : '';
    }

    /** "38.00" → "38", "1.50" → "1.5"; non-numeric input is returned as typed. */
    public static function number($value): string
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '' || !is_numeric($value) || !str_contains($value, '.')) {
            return $value;
        }
        return rtrim(rtrim($value, '0'), '.') ?: '0';
    }

    public static function bytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    public static function checked(bool $on): string
    {
        return $on ? ' checked' : '';
    }

    public static function selected(bool $on): string
    {
        return $on ? ' selected' : '';
    }

    /** Pagination links that keep the current filters. */
    public static function pagination(array $result, string $base, array $query = []): string
    {
        return View::make('admin/partials/pagination', ['result' => $result, 'base' => $base, 'query' => $query]);
    }

    /** Rich-text editor bound to a textarea (works as a plain textarea without JS). */
    public static function editor(string $name, string $label, string $value, array $errors = [], string $help = '', int $rows = 14): string
    {
        return View::make('admin/partials/editor', compact('name', 'label', 'value', 'errors', 'help', 'rows'));
    }

    /**
     * Media picker field: hidden id input, thumbnail, Choose / Remove buttons and,
     * when $withAlt is true, an alt text input posted as "{$name}_alt". The controller
     * saves that alt text to the image in the media library (BaseController::saveImageAlts).
     */
    public static function mediaField(string $name, string $label, ?array $media, string $folder = 'media', string $help = '', bool $withAlt = true): string
    {
        // After a failed save the form is re-rendered from POST: keep what was typed.
        $posted = $_POST[$name . '_alt'] ?? null;
        $alt = is_string($posted) ? $posted : (string) ($media['alt_text'] ?? '');
        return View::make('admin/partials/media-field', compact('name', 'label', 'media', 'folder', 'help', 'withAlt', 'alt'));
    }

    /** Character counter target for an input (rendered by admin.js). */
    public static function counter(int $target): string
    {
        return ' data-counter="' . $target . '"';
    }
}
