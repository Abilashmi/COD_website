<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Admin;

/**
 * Admin authentication: password_hash / password_verify, session id
 * regeneration on sign-in, idle timeout, user-agent binding, and login
 * throttling (5 failures per 15 minutes per IP + email).
 */
final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW = 900;

    private static ?array $user = null;

    /** @return string|null null on success, or an error message */
    public static function attempt(string $email, string $password): ?string
    {
        $email = strtolower(trim($email));
        $key = client_ip() . '|' . $email;

        // Per IP+email (5 per 15 min) and per IP across all emails (20 per 15 min).
        if (RateLimit::tooMany('login', $key, self::MAX_ATTEMPTS, self::WINDOW)
            || RateLimit::tooMany('login-ip', client_ip(), self::MAX_ATTEMPTS * 4, self::WINDOW)) {
            return 'Too many sign-in attempts. Wait 15 minutes and try again.';
        }

        $admin = Admin::findByEmail($email);
        // Verify against a dummy hash when the email is unknown so timing does not reveal accounts.
        $hash = $admin['password_hash'] ?? password_hash('timing-equaliser', PASSWORD_DEFAULT);
        if (!password_verify($password, $hash) || !$admin) {
            RateLimit::hit('login', $key, self::MAX_ATTEMPTS, self::WINDOW);
            RateLimit::hit('login-ip', client_ip(), self::MAX_ATTEMPTS * 4, self::WINDOW);
            return 'That email and password do not match.';
        }

        if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
            Admin::updatePassword((int) $admin['id'], $password);
        }

        RateLimit::clear('login', $key);
        self::login((int) $admin['id']);
        return null;
    }

    public static function login(int $adminId): void
    {
        Session::regenerate();
        unset($_SESSION['_csrf']); // new session, new CSRF token
        $_SESSION['admin_id'] = $adminId;
        $_SESSION['admin_seen'] = time();
        $_SESSION['admin_ua'] = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        Admin::touchLogin($adminId);
        self::$user = null;
    }

    public static function check(): bool
    {
        Session::start();
        $id = $_SESSION['admin_id'] ?? null;
        if (!$id) {
            return false;
        }
        $idle = (int) Config::get('admin_idle_mins', 120) * 60;
        $uaOk = hash_equals((string) ($_SESSION['admin_ua'] ?? ''), hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (!$uaOk || time() - (int) ($_SESSION['admin_seen'] ?? 0) > $idle) {
            self::logout();
            return false;
        }
        $_SESSION['admin_seen'] = time();
        return self::user() !== null;
    }

    public static function user(): ?array
    {
        if (self::$user === null && !empty($_SESSION['admin_id'])) {
            self::$user = Admin::find((int) $_SESSION['admin_id']);
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
    }

    /** Redirect to the sign-in page unless an admin is signed in. */
    public static function require(): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
        if (self::check()) {
            return;
        }
        if (wants_json()) {
            json_response(['ok' => false, 'error' => 'Please sign in again.'], 401);
        }
        // Only GET pages make sense to return to; a POST-only URL would 405.
        $next = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? ($_SERVER['REQUEST_URI'] ?? '/admin') : '/admin';
        redirect('/admin/login?next=' . rawurlencode($next));
    }

    public static function logout(): void
    {
        self::$user = null;
        Session::destroy();
    }
}
