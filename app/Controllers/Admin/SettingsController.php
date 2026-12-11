<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\RateLimit;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\Media;
use App\Models\Setting;

final class SettingsController extends BaseController
{
    /** Keys edited on this page. Pricing plans, currency, trial and pricing note are not editable in the admin. */
    private const KEYS = [
        'site_name', 'install_url', 'contact_email', 'footer_note',
        'default_meta_description', 'og_image_id', 'posts_per_page',
        'social_x', 'social_linkedin', 'social_instagram', 'social_youtube', 'social_facebook',
    ];

    public const SOCIAL = [
        'social_x'         => 'X (Twitter)',
        'social_linkedin'  => 'LinkedIn',
        'social_instagram' => 'Instagram',
        'social_youtube'   => 'YouTube',
        'social_facebook'  => 'Facebook',
    ];

    public function index(): void
    {
        Auth::require();
        $this->show($this->current(), [], $this->accountValues(), []);
    }

    public function update(): void
    {
        Auth::require();
        Csrf::check();
        $values = [];
        foreach (self::KEYS as $key) {
            $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
        }
        $errors = $this->validate($values);
        if ($errors) {
            $this->show($values, $errors, $this->accountValues(), [], 422);
            return;
        }
        Setting::setMany($values);
        Activity::log('updated', 'settings', null, 'Site settings');
        Session::flash('success', 'Settings saved.');
        redirect('/admin/settings');
    }

    public function account(): void
    {
        Auth::require();
        Csrf::check();
        $adminId = (int) Auth::id();
        $admin = Auth::user();
        $values = [
            'name'             => is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '',
            'email'            => is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '',
            'password'         => is_string($_POST['password'] ?? null) ? $_POST['password'] : '',
            'password_confirm' => is_string($_POST['password_confirm'] ?? null) ? $_POST['password_confirm'] : '',
        ];
        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';

        $errors = Admin::validate($values, false) + $this->lengthErrors($values, [
            'name' => [120, 'name'], 'email' => [190, 'email'],
        ]);
        if (mb_strlen($values['password']) > 200) {
            $errors['password'] = 'Use at most 200 characters.';
        }
        if (!isset($errors['email']) && Admin::emailTaken($values['email'], $adminId)) {
            $errors['email'] = 'Another admin already uses that email.';
        }

        $rateKey = 'admin:' . $adminId . '|' . client_ip();
        if (RateLimit::tooMany('account_pw', $rateKey, 5, 900)) {
            $errors['current_password'] = 'Too many wrong passwords. Wait 15 minutes and try again.';
        } else {
            $row = $admin ? Admin::findByEmail((string) $admin['email']) : null;
            if ($current === '') {
                $errors['current_password'] = 'Enter your current password to save these changes.';
            } elseif (!$row || !password_verify($current, (string) $row['password_hash'])) {
                RateLimit::hit('account_pw', $rateKey, 5, 900);
                $errors['current_password'] = 'That is not your current password.';
            }
        }

        if ($errors) {
            $this->show($this->current(), [], ['name' => $values['name'], 'email' => $values['email']], $errors, 422);
            return;
        }

        RateLimit::clear('account_pw', $rateKey);
        Admin::updateProfile($adminId, $values['name'], $values['email']);
        $message = 'Account details saved.';
        if ($values['password'] !== '') {
            Admin::updatePassword($adminId, $values['password']);
            Auth::login($adminId); // new session id after a password change
            $message = 'Account saved and password changed.';
        }
        Activity::log('updated', 'settings', $adminId, 'Admin account');
        Session::flash('success', $message);
        redirect('/admin/settings#account');
    }

    /* ----------------------------------------------------------- helpers */

    private function current(): array
    {
        $all = Setting::all();
        $values = [];
        foreach (self::KEYS as $key) {
            $values[$key] = (string) ($all[$key] ?? '');
        }
        return $values;
    }

    private function accountValues(): array
    {
        $admin = Auth::user();
        return ['name' => (string) ($admin['name'] ?? ''), 'email' => (string) ($admin['email'] ?? '')];
    }

    private function validate(array $v): array
    {
        $errors = $this->lengthErrors($v, [
            'site_name'                => [80, 'site name'],
            'install_url'              => [500, 'install link'],
            'contact_email'            => [190, 'email'],
            'footer_note'              => [300, 'footer note'],
            'default_meta_description' => [320, 'meta description'],
        ]);
        if ($v['site_name'] === '') {
            $errors['site_name'] = 'Add the site name.';
        }
        if ($v['install_url'] !== '' && !isset($errors['install_url'])
            && (!preg_match('#^https://#i', $v['install_url']) || !filter_var($v['install_url'], FILTER_VALIDATE_URL))) {
            $errors['install_url'] = 'Use the full https:// address of your Shopify App Store listing, or leave it empty.';
        }
        if ($v['contact_email'] !== '' && !isset($errors['contact_email']) && !filter_var($v['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['contact_email'] = 'Enter a valid email address, or leave it empty.';
        }
        if ($v['og_image_id'] !== '' && (!ctype_digit($v['og_image_id']) || !Media::find((int) $v['og_image_id']))) {
            $errors['og_image_id'] = 'That image no longer exists. Choose another one.';
        }
        if (!preg_match('/^\d{1,2}$/', $v['posts_per_page']) || (int) $v['posts_per_page'] < 3 || (int) $v['posts_per_page'] > 24) {
            $errors['posts_per_page'] = 'Use a number from 3 to 24.';
        }
        foreach (array_keys(self::SOCIAL) as $key) {
            $url = $v[$key];
            if ($url === '') {
                continue;
            }
            if (mb_strlen($url) > 300 || !preg_match('#^https://#i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
                $errors[$key] = 'Use a full address starting with https://, or leave it empty.';
            }
        }
        return $errors;
    }

    private function show(array $values, array $errors, array $account, array $accountErrors, int $status = 200): void
    {
        $ogId = (int) ($values['og_image_id'] ?? 0);
        $this->render('settings/index', [
            'title'         => 'Settings',
            'nav'           => 'settings',
            'values'        => $values,
            'errors'        => $errors,
            'account'       => $account,
            'accountErrors' => $accountErrors,
            'ogImage'       => $ogId ? Media::find($ogId) : null,
            'social'        => self::SOCIAL,
        ], $status);
    }
}
