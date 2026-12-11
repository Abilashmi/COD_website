<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BlogController as PublicBlogController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use App\Support\HtmlSanitizer;

final class BlogController extends BaseController
{
    private const TABS = ['live', 'scheduled', 'draft'];

    public function index(): void
    {
        Auth::require();
        $status = in_array(query_param('status'), self::TABS, true) ? query_param('status') : '';
        $q = mb_substr((string) query_param('q'), 0, 80);
        $categoryId = $this->intParam('category');

        $this->render('blogs/index', [
            'title'      => 'Blogs',
            'nav'        => 'blogs',
            'result'     => Blog::adminPaginate(['status' => $status, 'q' => $q, 'category_id' => $categoryId], $this->page(), 20),
            'counts'     => Blog::counts(),
            'categories' => Category::options(),
            'status'     => $status,
            'q'          => $q,
            'categoryId' => $categoryId,
            'back'       => $this->currentUrl(),
        ]);
    }

    public function create(): void
    {
        Auth::require();
        $admin = Auth::user();
        $this->form([
            'id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'status' => 'draft',
            'published_at' => '', 'category_id' => 0, 'featured_image_id' => 0, 'tags_text' => '',
            'author_name' => (string) ($admin['name'] ?? ''), 'author_role' => '', 'reading_time' => '',
            'is_featured' => false, 'seo_title' => '', 'meta_description' => '',
        ], [], null);
    }

    public function store(): void
    {
        Auth::require();
        Csrf::check();
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->form($data + ['id' => 0], $errors, null, 422);
            return;
        }
        $id = Blog::save($data, null, Auth::id());
        $this->saveImageAlts($data, ['featured_image_id']);
        [$status] = publish_state($data['status'], $data['published_at']);
        $saved = Blog::find($id);
        Activity::log($status === 'draft' ? 'created' : $status, 'blog', $id, $data['title']);
        Session::flash('success', $this->savedMessage($saved, true));
        redirect('/admin/blogs/' . $id . '/edit');
    }

    public function previewDraft(): void
    {
        Auth::require();
        Csrf::check();
        PublicBlogController::renderPost($this->previewPost($this->formData()), true);
    }

    public function edit(string $id): void
    {
        Auth::require();
        $saved = Blog::find((int) $id) ?? $this->notFound('blog post');
        $post = $saved;
        $post['tags_text'] = implode(', ', array_column($post['tags'], 'name'));
        $post['status'] = $this->formStatus($post);
        $post['published_at'] = Ui::dtLocal($post['published_at']);
        // A stored value equal to the automatic estimate was almost certainly auto-filled: keep it automatic.
        $post['reading_time'] = (int) $post['reading_time'] === reading_minutes((string) $post['content']) ? '' : (string) $post['reading_time'];
        $this->form($post, [], $saved);
    }

    public function update(string $id): void
    {
        Auth::require();
        Csrf::check();
        $existing = Blog::find((int) $id) ?? $this->notFound('blog post');
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->form($data + ['id' => (int) $id], $errors, $existing, 422);
            return;
        }
        Blog::save($data, (int) $id, Auth::id());
        $this->saveImageAlts($data, ['featured_image_id']);
        $saved = Blog::find((int) $id);
        $was = Blog::displayStatus($existing);
        $now = Blog::displayStatus($saved);
        $action = match (true) {
            $was === 'Draft' && $now === 'Live'      => 'published',
            $was === 'Draft' && $now === 'Scheduled' => 'scheduled',
            $was !== 'Draft' && $now === 'Draft'     => 'unpublished',
            default                                  => 'updated',
        };
        Activity::log($action, 'blog', (int) $id, $data['title']);
        Session::flash('success', $this->savedMessage($saved, $was === 'Draft'));
        redirect('/admin/blogs/' . (int) $id . '/edit');
    }

    public function preview(string $id): void
    {
        Auth::require();
        $post = Blog::find((int) $id) ?? $this->notFound('blog post');
        PublicBlogController::renderPost($post, true);
    }

    public function status(string $id): void
    {
        Auth::require();
        Csrf::check();
        $post = Blog::find((int) $id) ?? $this->notFound('blog post');
        $publish = ($_POST['status'] ?? '') === 'published';
        Blog::setStatus((int) $id, $publish ? 'published' : 'draft');
        Activity::log($publish ? 'published' : 'unpublished', 'blog', (int) $id, $post['title']);
        Session::flash('success', $publish
            ? '“' . $post['title'] . '” is live.'
            : '“' . $post['title'] . '” moved to drafts. It is no longer on the site.');
        redirect($this->back('/admin/blogs'));
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $post = Blog::find((int) $id) ?? $this->notFound('blog post');
        Blog::delete((int) $id);
        Activity::log('deleted', 'blog', (int) $id, $post['title']);
        Session::flash('success', '“' . $post['title'] . '” was deleted.');
        $back = $this->back('/admin/blogs');
        redirect(str_contains($back, '/' . (int) $id . '/') ? '/admin/blogs' : $back);
    }

    /* ----------------------------------------------------------- helpers */

    private function form(array $post, array $errors, ?array $saved, int $status = 200): void
    {
        $isNew = empty($post['id']);
        $imageId = (int) ($post['featured_image_id'] ?? 0);
        $this->render('blogs/form', [
            'title'      => $isNew ? 'New blog post' : 'Edit blog post',
            'nav'        => 'blogs',
            'post'       => $post,
            'saved'      => $saved,
            'isNew'      => $isNew,
            'errors'     => $errors,
            'image'      => $imageId ? Media::find($imageId) : null,
            'categories' => Category::options(),
            'tagNames'   => Tag::names(),
        ], $status);
    }

    private function formData(): array
    {
        $str = static fn (string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        $tagsText = $str('tags');
        $tags = array_values(array_unique(array_filter(array_map(
            static fn ($t) => trim(preg_replace('/\s+/', ' ', $t) ?? ''),
            explode(',', $tagsText)
        ), static fn ($t) => $t !== '')));

        $categoryId = (int) $str('category_id');
        if ($categoryId && !Category::find($categoryId)) {
            $categoryId = 0;
        }
        $imageId = (int) $str('featured_image_id');
        if ($imageId && !Media::find($imageId)) {
            $imageId = 0;
        }
        $status = $str('status');

        return [
            'title'             => $str('title'),
            'slug'              => $str('slug'),
            'excerpt'           => $str('excerpt'),
            'content'           => is_string($_POST['content'] ?? null) ? $_POST['content'] : '',
            'status'            => array_key_exists($status, Blog::STATUSES) ? $status : 'draft',
            'published_at'      => $str('published_at'),
            'category_id'       => $categoryId,
            'featured_image_id' => $imageId,
            'tags'              => array_slice($tags, 0, 30),
            'tags_text'         => $tagsText,
            'author_name'       => $str('author_name'),
            'author_role'       => $str('author_role'),
            'reading_time'      => $str('reading_time'),
            'is_featured'       => !empty($_POST['is_featured']),
            'seo_title'         => $str('seo_title'),
            'meta_description'  => $str('meta_description'),
        ];
    }

    private function validate(array $d): array
    {
        $errors = Blog::validate($d) + $this->lengthErrors($d, [
            'author_name' => [120, 'author name'],
            'author_role' => [120, 'author role'],
        ]);
        $rt = $d['reading_time'];
        if ($rt !== '' && (!ctype_digit($rt) || (int) $rt < 1 || (int) $rt > 120)) {
            $errors['reading_time'] = 'Use a number of minutes from 1 to 120, or leave it blank.';
        }
        foreach ($d['tags'] as $tag) {
            if (mb_strlen($tag) > 60) {
                $errors['tags'] = 'Keep each tag under 60 characters.';
                break;
            }
        }
        return $errors;
    }

    /** Map a saved post to the Draft / Publish / Schedule radio. */
    private function formStatus(array $post): string
    {
        return match (Blog::displayStatus($post)) {
            'Draft'     => 'draft',
            'Scheduled' => 'scheduled',
            default     => 'published',
        };
    }

    private function savedMessage(?array $post, bool $created): string
    {
        if (!$post) {
            return 'Saved.';
        }
        return match (Blog::displayStatus($post)) {
            'Draft'     => $created ? 'Draft saved. It is not on the site yet.' : 'Draft saved.',
            'Scheduled' => 'Scheduled. It goes live on ' . format_date($post['published_at'], 'j M Y, g:i a') . '.',
            default     => $created ? 'Published. The post is live on the site.' : 'Saved. Your changes are live.',
        };
    }

    /** Shape an unsaved post like Blog::find() for the public renderer. */
    private function previewPost(array $d): array
    {
        $content = HtmlSanitizer::clean($d['content']);
        [$status, $publishedAt] = publish_state($d['status'], $d['published_at'] !== '' ? $d['published_at'] : null);
        $title = $d['title'] !== '' ? $d['title'] : 'Untitled post';
        $slug = slugify($d['slug'] !== '' ? $d['slug'] : $title) ?: 'preview';
        $category = $d['category_id'] ? Category::find($d['category_id']) : null;
        $media = $d['featured_image_id'] ? Media::find($d['featured_image_id']) : null;
        if ($media) {
            $media['alt_text'] = $this->postedAlt('featured_image_id') ?? $media['alt_text'];
        }
        $now = date('Y-m-d H:i:s');

        return [
            'id'                => 0,
            'title'             => $title,
            'slug'              => $slug,
            'url'               => '/blog/' . $slug,
            'excerpt'           => $d['excerpt'] !== '' ? $d['excerpt'] : str_excerpt($content, 220),
            'content'           => $content,
            'category_id'       => $category['id'] ?? null,
            'category_name'     => $category['name'] ?? null,
            'category_slug'     => $category['slug'] ?? null,
            'featured_image_id' => $media['id'] ?? null,
            'image_path'        => $media['path'] ?? null,
            'image_webp'        => $media['webp_path'] ?? null,
            'image_width'       => $media['width'] ?? null,
            'image_height'      => $media['height'] ?? null,
            'image_alt'         => $media['alt_text'] ?? null,
            'image'             => $media ? [
                'path' => $media['path'], 'webp_path' => $media['webp_path'],
                'width' => $media['width'], 'height' => $media['height'],
                'alt_text' => $media['alt_text'] ?: $title,
            ] : null,
            'author_name'       => $d['author_name'],
            'author_role'       => $d['author_role'],
            'reading_time'      => ((int) $d['reading_time']) ?: reading_minutes($content),
            'seo_title'         => $d['seo_title'],
            'meta_description'  => $d['meta_description'],
            'status'            => $status,
            'is_featured'       => $d['is_featured'] ? 1 : 0,
            'published_at'      => $publishedAt ?? $now,
            'created_at'        => $now,
            'updated_at'        => $now,
            'tags'              => array_map(static fn ($n) => ['id' => 0, 'name' => $n, 'slug' => slugify($n)], $d['tags']),
        ];
    }
}
