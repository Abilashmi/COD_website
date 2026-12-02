<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Admin;

final class AuthController extends BaseController
{
    public function loginForm(): void
    {
        $this->noindex();
        if (Admin::count() === 0) {
            redirect('/admin/setup');
        }
        if (Auth::check()) {
            redirect($this->safeNext((string) query_param('next')));
        }
        $notice = query_param('bye') === '1' ? 'You have signed out.' : '';
        $this->authPage('login', [
            'title'  => 'Sign in',
            'email'  => '',
            'error'  => '',
            'notice' => $notice,
            'next'   => $this->safeNext((string) query_param('next'), ''),
        ]);
    }

    public function login(): void
    {
        $this->noindex();
        Csrf::check();
        $email = mb_substr(trim((string) ($_POST['email'] ?? '')), 0, 190);
        $password = (string) ($_POST['password'] ?? '');
        $next = $this->safeNext((string) ($_POST['next'] ?? ''), '');

        $error = ($email === '' || $password === '')
            ? 'Enter your email and password.'
            : Auth::attempt($email, mb_substr($password, 0, 4096));

        if ($error !== null) {
            $this->authPage('login', [
                'title' => 'Sign in', 'email' => $email, 'error' => $error, 'notice' => '', 'next' => $next,
            ], 422);
            return;
        }
        redirect($next !== '' ? $next : '/admin');
    }

    public function logout(): void
    {
        $this->noindex();
        Csrf::check();
        Auth::logout();
        redirect('/admin/login?bye=1');
    }

    public function setupForm(): void
    {
        $this->noindex();
        if (Admin::count() > 0) {
            redirect('/admin/login');
        }
        $this->authPage('setup', ['title' => 'Create the owner account', 'values' => [], 'errors' => []]);
    }

    public function setup(): void
    {
        $this->noindex();
        Csrf::check();
        if (Admin::count() > 0) {
            redirect('/admin/login');
        }
        $values = [
            'name'             => mb_substr(trim((string) ($_POST['name'] ?? '')), 0, 120),
            'email'            => mb_substr(trim((string) ($_POST['email'] ?? '')), 0, 190),
            'password'         => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ];
        $errors = Admin::validate($values, true);
        if (mb_strlen($values['password']) > 200) {
            $errors['password'] = 'Use at most 200 characters.';
        }
        if ($errors) {
            unset($values['password'], $values['password_confirm']);
            $this->authPage('setup', ['title' => 'Create the owner account', 'values' => $values, 'errors' => $errors], 422);
            return;
        }
        $id = Admin::createFirstOwner($values['name'], $values['email'], $values['password']);
        if ($id === null) {
            redirect('/admin/login'); // another request created the owner first
        }
        Auth::login($id);
        Activity::log('created', 'admin', $id, $values['name'] . ' (owner)');
        Session::flash('success', 'Welcome, ' . $values['name'] . '. Your owner account is ready.');
        redirect('/admin');
    }

    /* ----------------------------------------------------------- helpers */

    private function authPage(string $template, array $data, int $status = 200): void
    {
        view('admin/auth/' . $template, $data + ['bare' => true], 'layouts/admin', $status);
    }

    private function noindex(): void
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
    }

    /** Only same-site admin paths are allowed as a post-login destination. */
    private function safeNext(string $next, string $fallback = '/admin'): string
    {
        $path = parse_url($next, PHP_URL_PATH) ?: '';
        if (!self::safeAdminPath($next) || in_array(rtrim($path, '/'), ['/admin/login', '/admin/logout', '/admin/setup'], true)) {
            return $fallback;
        }
        return $next;
    }
}
