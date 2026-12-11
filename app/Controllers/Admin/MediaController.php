<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Media;
use App\Support\Uploader;

final class MediaController extends BaseController
{
    public function index(): void
    {
        Auth::require();
        [$folder, $q] = $this->filters();
        $result = Media::paginate($folder, $q, $this->page(), 24);

        $selected = null;
        $usage = [];
        if ($id = $this->intParam('id')) {
            $selected = Media::find($id);
            $usage = $selected ? Media::usage($id) : [];
        }

        $this->render('media/index', [
            'title'    => 'Media library',
            'nav'      => 'media',
            'result'   => $result,
            'folder'   => $folder,
            'q'        => $q,
            'selected' => $selected,
            'usage'    => $usage,
            'webp'     => Uploader::webpSupported(),
            'maxMb'    => (int) config('upload_max_mb', 5),
            'back'     => $this->currentUrl(),
        ]);
    }

    public function upload(): void
    {
        Auth::require();
        // A body over post_max_size arrives with no fields at all, which would
        // otherwise look like a missing CSRF token. Nothing is stored here.
        if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->uploadFailed('That file is larger than the server allows (' . ini_get('post_max_size') . ').');
        }
        Csrf::check();

        $folder = is_string($_POST['folder'] ?? null) && isset(Media::FOLDERS[$_POST['folder']]) ? $_POST['folder'] : 'media';
        $alt = mb_substr(is_string($_POST['alt'] ?? null) ? trim($_POST['alt']) : '', 0, 255);

        $files = $this->collectFiles();
        if (!$files) {
            $this->uploadFailed('Choose an image to upload.');
        }

        if (wants_json()) {
            $result = Uploader::store($files[0], $folder, $alt, Auth::id());
            if (!$result['ok']) {
                json_response(['ok' => false, 'error' => $result['error']], 422);
            }
            Activity::log('uploaded', 'media', (int) $result['id'], (string) $result['media']['original_name']);
            json_response(['ok' => true, 'item' => Media::toPicker($result['media'])]);
        }

        $ok = 0;
        $failed = [];
        foreach (array_slice($files, 0, 20) as $file) {
            $result = Uploader::store($file, $folder, $alt, Auth::id());
            if ($result['ok']) {
                $ok++;
                Activity::log('uploaded', 'media', (int) $result['id'], (string) $result['media']['original_name']);
            } else {
                $failed[] = basename((string) ($file['name'] ?? 'file')) . ': ' . $result['error'];
            }
        }
        if ($ok) {
            Session::flash('success', $ok === 1 ? '1 image uploaded.' : "$ok images uploaded.");
        }
        if ($failed) {
            Session::flash('error', 'Not uploaded: ' . implode(' ', $failed));
        }
        redirect('/admin/media' . ($folder !== 'media' ? '?folder=' . rawurlencode($folder) : ''));
    }

    public function update(string $id): void
    {
        Auth::require();
        Csrf::check();
        $media = Media::find((int) $id) ?? $this->notFound('image');
        $alt = is_string($_POST['alt_text'] ?? null) ? trim($_POST['alt_text']) : '';
        if (mb_strlen($alt) > 255) {
            if (wants_json()) {
                json_response(['ok' => false, 'error' => 'Keep the alt text under 255 characters.'], 422);
            }
            Session::flash('error', 'Keep the alt text under 255 characters.');
            redirect($this->back('/admin/media?id=' . (int) $id));
        }
        Media::updateAlt((int) $id, $alt);
        Activity::log('updated', 'media', (int) $id, $media['original_name']);
        if (wants_json()) {
            json_response(['ok' => true, 'alt' => $alt]); // the media picker saves alt text this way
        }
        Session::flash('success', 'Alt text saved.');
        redirect($this->back('/admin/media?id=' . (int) $id));
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $media = Media::find((int) $id) ?? $this->notFound('image');
        $uses = Media::delete((int) $id);
        if ($uses) {
            $where = array_map(static fn ($u) => $u['type'] . ' “' . $u['label'] . '”', $uses);
            Session::flash('error', 'This image was not deleted because it is still used in: ' . implode(', ', $where)
                . '. Replace it there first.');
            redirect($this->back('/admin/media?id=' . (int) $id));
        }
        Activity::log('deleted', 'media', (int) $id, $media['original_name']);
        Session::flash('success', '“' . $media['original_name'] . '” was deleted.');
        $back = $this->back('/admin/media');
        // Drop the ?id= of the deleted image from the return URL.
        $back = preg_replace('/([?&])id=\d+&?/', '$1', $back) ?? '/admin/media';
        redirect(rtrim($back, '?&'));
    }

    public function apiList(): void
    {
        Auth::require();
        [$folder, $q] = $this->filters();
        $result = Media::paginate($folder, $q, $this->page(), 24);
        json_response([
            'ok'    => true,
            'items' => array_map([Media::class, 'toPicker'], $result['items']),
            'page'  => $result['page'],
            'pages' => $result['pages'],
            'total' => $result['total'],
        ]);
    }

    /* ----------------------------------------------------------- helpers */

    /** @return array{0:string, 1:string} */
    private function filters(): array
    {
        $folder = (string) query_param('folder');
        return [isset(Media::FOLDERS[$folder]) ? $folder : '', mb_substr((string) query_param('q'), 0, 80)];
    }

    /** Accepts a single `file` field or a multiple `files[]` field. */
    private function collectFiles(): array
    {
        $files = [];
        if (isset($_FILES['file']) && is_array($_FILES['file']) && !is_array($_FILES['file']['name'] ?? null)) {
            $files[] = $_FILES['file'];
        }
        if (isset($_FILES['files']['name']) && is_array($_FILES['files']['name'])) {
            foreach (array_keys($_FILES['files']['name']) as $i) {
                if ((int) ($_FILES['files']['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $files[] = [
                    'name'     => $_FILES['files']['name'][$i],
                    'type'     => $_FILES['files']['type'][$i] ?? '',
                    'tmp_name' => $_FILES['files']['tmp_name'][$i] ?? '',
                    'error'    => $_FILES['files']['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                    'size'     => $_FILES['files']['size'][$i] ?? 0,
                ];
            }
        }
        return array_values(array_filter($files, static fn ($f) => (int) ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE));
    }

    private function uploadFailed(string $message): never
    {
        if (wants_json()) {
            json_response(['ok' => false, 'error' => $message], 422);
        }
        Session::flash('error', $message);
        redirect('/admin/media');
    }
}
