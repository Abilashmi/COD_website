<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Tag;

final class TagController extends BaseController
{
    public function index(): void
    {
        Auth::require();
        $this->listPage(0, '', '');
    }

    public function update(string $id): void
    {
        Auth::require();
        Csrf::check();
        $tag = Tag::find((int) $id) ?? $this->notFound('tag');
        $name = trim(preg_replace('/\s+/', ' ', is_string($_POST['name'] ?? null) ? $_POST['name'] : '') ?? '');
        $other = $name !== '' ? Tag::findBySlug(slugify($name)) : null;
        $error = match (true) {
            $name === ''               => 'Add a name.',
            mb_strlen($name) > 60      => 'Keep the name under 60 characters.',
            slugify($name) === ''      => 'Use at least one letter or number.',
            $other !== null && (int) $other['id'] !== (int) $id
                                       => 'Another tag (“' . $other['name'] . '”) already uses that name.',
            default                    => '',
        };
        if ($error !== '') {
            $this->listPage((int) $id, $name, $error, 422);
            return;
        }
        Tag::rename((int) $id, $name);
        Activity::log('updated', 'tag', (int) $id, $tag['name'] === $name ? $name : $tag['name'] . ' → ' . $name);
        Session::flash('success', 'Tag renamed to “' . $name . '”.');
        redirect('/admin/tags');
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $tag = Tag::find((int) $id) ?? $this->notFound('tag');
        Tag::delete((int) $id);
        Activity::log('deleted', 'tag', (int) $id, $tag['name']);
        Session::flash('success', 'Tag “' . $tag['name'] . '” deleted. It was removed from every post that used it.');
        redirect('/admin/tags');
    }

    private function listPage(int $editId, string $editName, string $editError, int $status = 200): void
    {
        $this->render('tags/index', [
            'title'     => 'Tags',
            'nav'       => 'tags',
            'tags'      => Tag::allWithCounts(),
            'editId'    => $editId,
            'editName'  => $editName,
            'editError' => $editError,
        ], $status);
    }
}
