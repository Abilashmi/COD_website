<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Synchronizer-token CSRF protection. Forms post `_token`; fetch() calls send
 * the same value in an X-CSRF-Token header.
 */
final class Csrf
{
    public static function token(): string
    {
        Session::start();
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function valid(): bool
    {
        Session::start();
        $sent = (string) ($_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $known = (string) ($_SESSION['_csrf'] ?? '');
        return $known !== '' && $sent !== '' && hash_equals($known, $sent);
    }

    /** Stop the request with 419 unless the token matches. */
    public static function check(): void
    {
        if (self::valid()) {
            return;
        }
        http_response_code(419);
        if (wants_json()) {
            json_response(['ok' => false, 'error' => 'Your session expired. Reload the page and try again.'], 419);
        }
        echo View::make('errors/419', ['seo' => ['title' => 'Session expired', 'noindex' => true]]);
        exit;
    }
}
