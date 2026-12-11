<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\Enquiry;
use App\Models\Media;

/**
 * Shared plumbing for admin controllers: rendering inside the admin layout,
 * an admin-styled 404, safe "back" redirects and extra length checks that
 * keep values inside their column sizes (the DB runs in strict mode).
 */
abstract class BaseController
{
    /** Render an admin page inside layouts/admin. */
    protected function render(string $template, array $data = [], int $status = 200): void
    {
        unset($data['content']); // reserved by the layout for the rendered page
        view('admin/' . $template, $data + [
            'admin'        => Auth::user(),
            'newEnquiries' => Enquiry::countNew(),
            'nav'          => '',
            'title'        => 'Admin',
        ], 'layouts/admin', $status);
    }

    protected function notFound(string $what = 'page'): never
    {
        $this->render('not-found', ['title' => 'Not found', 'what' => $what], 404);
        exit;
    }

    protected function page(): int
    {
        return max(1, min(10000, (int) query_param('page', '1')));
    }

    protected function intParam(string $key): int
    {
        return max(0, (int) query_param($key, '0'));
    }

    /** A posted "back" URL when it is a safe admin path, else $fallback. */
    protected function back(string $fallback): string
    {
        $back = (string) ($_POST['back'] ?? '');
        return self::safeAdminPath($back) ? $back : $fallback;
    }

    /** True for same-site admin paths only: no scheme, no //, no backslashes, no control characters. */
    public static function safeAdminPath(string $path): bool
    {
        return $path !== ''
            && preg_match('#^/admin(?:[/?\#]|$)#', $path) === 1
            && !str_contains($path, '//')
            && !str_contains($path, '\\')
            && preg_match('/[\x00-\x1F\x7F]/', $path) === 0;
    }

    /**
     * @param array<string, array{0:int, 1:string}> $limits field => [max length, label]
     * @return array<string,string>
     */
    protected function lengthErrors(array $data, array $limits): array
    {
        $errors = [];
        foreach ($limits as $field => [$max, $label]) {
            if (mb_strlen(trim((string) ($data[$field] ?? ''))) > $max) {
                $errors[$field] = "Keep the $label under " . number_format($max) . ' characters.';
            }
        }
        return $errors;
    }

    /** Alt text typed beside an image field (posted as "{$field}_alt"), or null when none was sent. */
    protected function postedAlt(string $field): ?string
    {
        $alt = $_POST[$field . '_alt'] ?? null;
        return is_string($alt) ? mb_substr(trim($alt), 0, 255) : null;
    }

    /**
     * Save the alt text typed beside each image field to that image in the media library.
     *
     * @param array<string, mixed> $data validated form data holding the media ids
     * @param string[] $fields image id fields, e.g. ['featured_image_id']
     */
    protected function saveImageAlts(array $data, array $fields): void
    {
        foreach ($fields as $field) {
            $id = (int) ($data[$field] ?? 0);
            $alt = $this->postedAlt($field);
            if ($id > 0 && $alt !== null) {
                Media::updateAlt($id, $alt);
            }
        }
    }

    /** Current request path + query, for "back" fields on list pages. */
    protected function currentUrl(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/admin');
        return self::safeAdminPath($uri) ? $uri : '/admin';
    }
}
