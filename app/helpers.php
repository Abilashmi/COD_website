<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Models\Setting;

/* ------------------------------------------------------------------ core */

function config(string $key, $default = null)
{
    return Config::get($key, $default);
}

/** Escape for HTML text and attribute context. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || str_starts_with((string) config('url', ''), 'https://') && PHP_SAPI !== 'cli-server';
}

function csp_nonce(): string
{
    static $nonce = null;
    return $nonce ??= base64_encode(random_bytes(16));
}

/** Root-relative URL with an optional query string. */
function url(string $path = '/', array $query = []): string
{
    $path = '/' . ltrim($path, '/');
    $query = array_filter($query, static fn ($v) => $v !== null && $v !== '' && $v !== false);
    return $path . ($query ? '?' . http_build_query($query) : '');
}

/** Absolute URL (canonical, Open Graph, sitemap). */
function abs_url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return config('url') . '/' . ltrim($path, '/');
}

/** Asset URL with a cache-busting version from the file's mtime. */
function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function redirect(string $to, int $status = 302): never
{
    header('Location: ' . $to, true, $status);
    exit;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    exit;
}

function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
}

function abort(int $status = 404): never
{
    if ($status === 404) {
        View::render('errors/404', ['seo' => ['title' => 'Page not found', 'noindex' => true]], 'layouts/site', 404);
    } else {
        View::render('errors/500', [], null, $status);
    }
    exit;
}

function view(string $template, array $data = [], ?string $layout = 'layouts/site', int $status = 200): void
{
    View::render($template, $data, $layout, $status);
}

function partial(string $name, array $data = []): string
{
    return View::make('partials/' . $name, $data);
}

/** Marketing copy from config/content.php, e.g. content('faqs'). */
function content(string $key, $default = [])
{
    static $content = null;
    $content ??= require BASE_PATH . '/config/content.php';
    return $content[$key] ?? $default;
}

/* --------------------------------------------------------------- request */

function input(string $key, $default = '')
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

function query_param(string $key, $default = '')
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function ip_hash(): string
{
    return hash('sha256', client_ip() . '|' . config('db.name'));
}

function csrf_field(): string
{
    return Csrf::field();
}

function csrf_token(): string
{
    return Csrf::token();
}

/** Previous form input after a failed admin save. */
function old(string $key, $default = '')
{
    static $old = null;
    $old ??= (array) (Session::flash('_old') ?? []);
    return $old[$key] ?? $default;
}

/* ------------------------------------------------------------ formatting */

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = strtr($text, ['&' => ' and ', '₹' => ' rs ', '%' => ' percent ']);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim(preg_replace('/-+/', '-', $text) ?? '', '-');
}

function format_date(?string $datetime, string $format = 'j M Y'): string
{
    if (!$datetime) {
        return '';
    }
    $ts = strtotime($datetime);
    return $ts ? date($format, $ts) : '';
}

function iso_date(?string $datetime): string
{
    $ts = $datetime ? strtotime($datetime) : false;
    return $ts ? date('c', $ts) : '';
}

function time_ago(?string $datetime): string
{
    $ts = $datetime ? strtotime($datetime) : false;
    if (!$ts) {
        return '';
    }
    $d = time() - $ts;
    return match (true) {
        $d < 60      => 'just now',
        $d < 3600    => floor($d / 60) . ' min ago',
        $d < 86400   => floor($d / 3600) . ' h ago',
        $d < 604800  => floor($d / 86400) . ' d ago',
        default      => date('j M Y', $ts),
    };
}

/** Reading time in minutes at ~220 words a minute. */
function reading_minutes(string $html): int
{
    $words = str_word_count(strip_tags($html));
    return max(1, (int) ceil($words / 220));
}

function str_excerpt(string $text, int $length = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    $cut = mb_substr($text, 0, $length);
    $space = mb_strrpos($cut, ' ');
    return rtrim(mb_substr($cut, 0, $space ?: $length), ' ,.;:') . '…';
}

/** Escape LIKE wildcards in user search input. */
function like_escape(string $value): string
{
    return addcslashes($value, '%_\\');
}

/**
 * Normalise a status + publish date pair. "published" with a future date
 * becomes "scheduled"; "scheduled" with a past date becomes "published";
 * publishing with no date publishes now.
 *
 * @return array{0:string, 1:?string}
 */
function publish_state(string $status, $publishedAt): array
{
    $ts = ($publishedAt !== null && $publishedAt !== '') ? strtotime((string) $publishedAt) : false;
    $date = $ts ? date('Y-m-d H:i:s', $ts) : null;
    if ($status === 'draft') {
        return ['draft', $date];
    }
    if ($date === null) {
        return ['published', date('Y-m-d H:i:s')];
    }
    return [$ts > time() ? 'scheduled' : 'published', $date];
}

/** Price as shown on the site, from the currency symbol setting. */
function money($amount): string
{
    $symbol = setting('currency_symbol', '$');
    $n = (float) $amount;
    return $symbol . (floor($n) == $n ? number_format($n) : number_format($n, 2));
}

function is_current_path(string $prefix): bool
{
    $path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
    return $prefix === '/' ? $path === '/' : ($path === $prefix || str_starts_with($path, $prefix . '/'));
}

/* -------------------------------------------------------------- settings */

function setting(string $key, $default = '')
{
    try {
        $v = Setting::get($key);
    } catch (Throwable) {
        return $default;
    }
    return ($v === null || $v === '') ? $default : $v;
}

/** Where "Install" buttons go: the app listing when set, else the plan picker. */
function install_url(): string
{
    return setting('install_url', '/pricing');
}

function install_is_external(): bool
{
    return (bool) preg_match('#^https?://#i', install_url());
}

/** Where a plan's button goes: the app listing when set, else an install request for that plan. */
function plan_cta_url(string $planKey): string
{
    $listing = setting('install_url', '');
    return $listing !== '' ? $listing : url('/contact', ['topic' => 'install', 'plan' => $planKey]);
}

/* ----------------------------------------------------------------- media */

/**
 * <picture> for a media row (path, webp_path, width, height, alt_text).
 * Lazy-loads unless $eager, and serves the WebP copy when one exists.
 */
function picture(?array $media, string $class = '', bool $eager = false, string $sizes = '100vw', ?string $alt = null): string
{
    if (!$media || empty($media['path'])) {
        return '';
    }
    $alt = $alt ?? (string) ($media['alt_text'] ?? '');
    $dims = !empty($media['width']) ? ' width="' . (int) $media['width'] . '" height="' . (int) $media['height'] . '"' : '';
    $loading = $eager ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"';
    $img = '<img src="' . e($media['path']) . '" alt="' . e($alt) . '"' . $dims . $loading
        . ($class ? ' class="' . e($class) . '"' : '') . ' sizes="' . e($sizes) . '">';
    if (!empty($media['webp_path'])) {
        return '<picture><source type="image/webp" srcset="' . e($media['webp_path']) . '">' . $img . '</picture>';
    }
    return $img;
}

/* ----------------------------------------------------------------- icons */

/** Inline SVG icon. Decorative unless a $label is given. */
function icon(string $name, string $class = '', ?string $label = null): string
{
    static $stroke = [
        'phone'        => '<rect x="5" y="2" width="14" height="20" rx="3"/><path d="M11 18h2"/>',
        'shield'       => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
        'shield-alert' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v4M12 16h.01"/>',
        'message'      => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'lock'         => '<rect x="4" y="11" width="16" height="11" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'truck'        => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2M15 18H9M19 18h2a1 1 0 0 0 1-1v-3.6a1 1 0 0 0-.2-.6l-3.5-4.4a1 1 0 0 0-.8-.4H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
        'percent'      => '<path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
        'tag'          => '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'pin'          => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'package'      => '<path d="M16.5 9.4 7.5 4.2M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.7z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>',
        'chart'        => '<path d="M3 3v18h18"/><path d="M8 17v-6M13 17V7M18 17v-4"/>',
        'activity'     => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
        'eye'          => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'zap'          => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
        'layers'       => '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/>',
        'sparkles'     => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 3v4M21 5h-4M5 17v4M7 19H3"/>',
        'check'        => '<path d="M20 6 9 17l-5-5"/>',
        'x'            => '<path d="M18 6 6 18M6 6l12 12"/>',
        'arrow-right'  => '<path d="M5 12h14M13 5l7 7-7 7"/>',
        'arrow-left'   => '<path d="M19 12H5M11 19l-7-7 7-7"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M7 7h10v10"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-right'=> '<path d="m9 6 6 6-6 6"/>',
        'chevron-left' => '<path d="m15 6-6 6 6 6"/>',
        'play'         => '<path d="m7 4 13 8-13 8z"/>',
        'refresh'      => '<path d="M3 12a9 9 0 0 1 15-6.7L21 8M21 3v5h-5M21 12a9 9 0 0 1-15 6.7L3 16M3 21v-5h5"/>',
        'trophy'       => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.7V17c0 .6-.5 1-1 1.2-1.2.6-2 2-2 3.8M14 14.7V17c0 .6.5 1 1 1.2 1.2.6 2 2 2 3.8"/><path d="M18 2H6v7a6 6 0 0 0 12 0z"/>',
        'star'         => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
        'target'       => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'clock'        => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'calendar'     => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'search'       => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'menu'         => '<path d="M4 7h16M4 12h16M4 17h10"/>',
        'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'link'         => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
        'store'        => '<path d="M3 9 5 3h14l2 6"/><path d="M4 9v11a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M10 21v-5h4v5"/>',
        'card'         => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
        'cash'         => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/>',
        'cursor'       => '<path d="m9 9 5 12 1.8-5.2L21 14z"/><path d="M7.2 2.2 8 5.1M5.1 8l-2.9-.8M14 4.1 12 6M6 12l-1.9 2"/>',
        'sliders'      => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
        'globe'        => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 4 10 15 15 0 0 1-4 10 15 15 0 0 1-4-10 15 15 0 0 1 4-10z"/>',
        'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
        'grid'         => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
        'file'         => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v5h5M16 13H8M16 17H8M10 9H8"/>',
        'image'        => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>',
        'inbox'        => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.8 4H7.2a2 2 0 0 0-1.7 1.1z"/>',
        'trash'        => '<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'edit'         => '<path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/>',
        'logout'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'plus'         => '<path d="M12 5v14M5 12h14"/>',
        'external'     => '<path d="M15 3h6v6M10 14 21 3M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'route'        => '<circle cx="6" cy="19" r="3"/><path d="M9 19h8.5a3.5 3.5 0 0 0 0-7h-11a3.5 3.5 0 0 1 0-7H15"/><circle cx="18" cy="5" r="3"/>',
        'settings'     => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
        'rupee'        => '<path d="M6 3h12M6 8h12M6 13l8.5 8M6 13h3a5 5 0 0 0 0-10"/>',
        'hash'         => '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
        'filter'       => '<path d="M22 3H2l8 9.5V19l4 2v-8.5z"/>',
        'bolt-badge'   => '<circle cx="12" cy="12" r="10"/><path d="m13 6-5 7h4l-1 5 5-7h-4z"/>',
        'webhook'      => '<path d="M18 16.98h-5.99c-1.1 0-1.95.94-2.48 1.9A4 4 0 0 1 2 17c.01-.7.2-1.4.57-2"/><path d="m6 17 3.13-5.78c.53-.97.1-2.18-.5-3.1a4 4 0 1 1 6.89-4.06"/><path d="m12 6 3.13 5.73C15.66 12.7 16.9 13 18 13a4 4 0 0 1 0 8"/>',
        'quote'        => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.76-2-2-2H4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 0-1 1v3c0 1 0 1 1 1zM15 21c3 0 7-1 7-8V5c0-1.25-.76-2-2-2h-4c-1.25 0-2 .75-2 2v6c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
        'instagram'    => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'whatsapp'     => '<path d="M3 21l1.7-4.6A9 9 0 1 1 8 19.6z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-2.3-2.3l.8-1-1-2z"/>',
        'medal'        => '<circle cx="12" cy="15" r="6"/><path d="M8.5 10.5 6 2h4l2 5 2-5h4l-2.5 8.5M12 12.5l.9 1.8 2 .3-1.4 1.4.3 2-1.8-1-1.8 1 .3-2-1.4-1.4 2-.3z"/>',
        'flag'         => '<path d="M4 22V4a1 1 0 0 1 .4-.8A6 6 0 0 1 8 2c3 0 5 2 8 2a6 6 0 0 0 3.6-1.2.5.5 0 0 1 .4.4V14a1 1 0 0 1-.4.8A6 6 0 0 1 16 16c-3 0-5-2-8-2a8 8 0 0 0-4 1"/>',
    ];
    static $fill = [
        'x-social' => '<path d="M18.9 2H22l-7.2 8.2L23 22h-6.6l-5.2-6.8L5.3 22H2.2l7.7-8.8L1.8 2h6.8l4.7 6.2zM17.8 20h1.7L7.3 3.9H5.5z"/>',
        'linkedin' => '<path d="M20.5 2h-17A1.5 1.5 0 0 0 2 3.5v17A1.5 1.5 0 0 0 3.5 22h17a1.5 1.5 0 0 0 1.5-1.5v-17A1.5 1.5 0 0 0 20.5 2zM8 19H5V9h3zM6.5 7.7a1.8 1.8 0 1 1 0-3.5 1.8 1.8 0 0 1 0 3.5zM19 19h-3v-4.9c0-1.2 0-2.7-1.6-2.7s-1.9 1.3-1.9 2.6v5h-3V9h2.9v1.4c.4-.8 1.4-1.6 2.9-1.6 3.1 0 3.7 2 3.7 4.7z"/>',
        'facebook' => '<path d="M24 12a12 12 0 1 0-13.9 11.9v-8.4h-3V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0 0 24 12z"/>',
        'youtube'  => '<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6z"/>',
    ];

    $aria = $label === null ? ' aria-hidden="true" focusable="false"' : ' role="img" aria-label="' . e($label) . '"';
    $cls = 'brix-icon' . ($class !== '' ? ' ' . $class : '');
    if (isset($fill[$name])) {
        return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="currentColor"' . $aria . '>' . $fill[$name] . '</svg>';
    }
    $paths = $stroke[$name] ?? $stroke['sparkles'];
    return '<svg class="' . e($cls) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"' . $aria . '>' . $paths . '</svg>';
}

/** The BRIX COD mark, traced from the app icon. */
function brand_mark(string $class = ''): string
{
    return '<svg class="brix-mark ' . e($class) . '" viewBox="0 0 1106 1107" aria-hidden="true" focusable="false">'
        . '<rect width="1106" height="1107" rx="250" fill="#000"/>'
        . '<path fill="#fff" d="M295 228q0-19 19-19h85l118 107-222 211zM557 209h138q115 0 115 111v35q0 57-43 82 41 27 41 83v25q0 107-118 107H315l362-339z"/>'
        . '<path fill="#fff" d="M182 745q90 153 333 153 202 0 345-140l-6-6q-170 86-339 86-170 0-333-93zM750 712q75-9 160-1 18 2 12 22-35 76-77 135-7 3-5-6 13-48 47-124-75-6-135-22-6-2-2-4z"/>'
        . '</svg>';
}

/**
 * Two-colour line illustration from config/art.php. It draws in the text colour
 * of its section (--fg) on the section's background (--bg), so the same parcel
 * works on black and on white.
 */
function art(string $name, string $class = ''): string
{
    static $all = null;
    $all ??= require BASE_PATH . '/config/art.php';
    if (!isset($all[$name])) {
        return '';
    }
    [$box, $markup] = $all[$name];
    return '<svg class="brix-art brix-art--' . e($name) . ($class !== '' ? ' ' . e($class) : '') . '" viewBox="' . e($box) . '" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $markup . '</svg>';
}

/** Decorative barcode. The same text always gives the same bars. It does not scan to anything. */
function barcode(string $seed, string $class = '', int $bars = 44): string
{
    $h = md5($seed) . md5(strrev($seed)) . md5($seed . $seed);
    $x = 0;
    $path = '';
    for ($i = 0; $i < $bars; $i++) {
        $w = 1 + (hexdec($h[$i % 96]) % 4);
        $path .= "M{$x} 0h{$w}v10h-{$w}z";
        $x += $w + 1 + (hexdec($h[($i * 7 + 3) % 96]) % 3);
    }
    return '<svg class="brix-barcode' . ($class !== '' ? ' ' . e($class) : '') . '" viewBox="0 0 ' . $x . ' 10" preserveAspectRatio="none" shape-rendering="crispEdges" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . $path . '"/></svg>';
}
