<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Category;

final class CategoryController extends BaseController
{
    public function index(): void
    {
        Auth::require();
        $this->listPage([], [], 0, []);
    }

    public function store(): void
    {
        Auth::require();
        Csrf::check();
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->listPage($data, $errors, 0, [], 422);
            return;
        }
        $id = Category::save($data);
        Activity::log('created', 'category', $id, $data['name']);
        Session::flash('success', 'Category “' . $data['name'] . '” added.');
        redirect('/admin/categories');
    }

    public function update(string $id): void
    {
        Auth::require();
        Csrf::check();
        $category = Category::find((int) $id) ?? $this->notFound('category');
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->listPage([], [], (int) $id, ['values' => $data, 'errors' => $errors], 422);
            return;
        }
        Category::save($data, (int) $id);
        Activity::log('updated', 'category', (int) $id, $data['name']);
        Session::flash('success', 'Category “' . $data['name'] . '” saved.');
        redirect('/admin/categories');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $category = Category::find((int) $id) ?? $this->notFound('category');
        Category::delete((int) $id);
        Activity::log('deleted', 'category', (int) $id, $category['name']);
        Session::flash('success', 'Category “' . $category['name'] . '” deleted. Its posts were kept, with no category.');
        redirect('/admin/categories');
    }

    /* ----------------------------------------------------------- helpers */

    /**
     * @param array $edit ['values' => ..., 'errors' => ...] for the row being edited after a failed save
     */
    private function listPage(array $values, array $errors, int $editId, array $edit, int $status = 200): void
    {
        $this->render('categories/index', [
            'title'      => 'Categories',
            'nav'        => 'categories',
            'categories' => Category::allWithCounts(),
            'values'     => $values + ['name' => '', 'slug' => '', 'description' => '', 'sort_order' => ''],
            'errors'     => $errors,
            'editId'     => $editId,
            'edit'       => $edit,
        ], $status);
    }

    private function formData(): array
    {
        $str = static fn (string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        return [
            'name'        => $str('name'),
            'slug'        => $str('slug'),
            'description' => $str('description'),
            'sort_order'  => $str('sort_order'),
        ];
    }

    private function validate(array $d): array
    {
        $errors = Category::validate($d);
        if ($d['slug'] !== '' && slugify($d['slug']) === '') {
            $errors['slug'] = 'Use letters, numbers and hyphens.';
        } elseif (mb_strlen($d['slug']) > 100) {
            $errors['slug'] = 'Keep the slug under 100 characters.';
        }
        if ($d['sort_order'] !== '' && (!preg_match('/^-?\d{1,4}$/', $d['sort_order']))) {
            $errors['sort_order'] = 'Use a whole number.';
        }
        return $errors;
    }
}
