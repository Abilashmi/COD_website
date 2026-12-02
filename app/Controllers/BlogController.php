<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Support\Toc;

final class BlogController
{
    public function index(): void
    {
        $this->listing();
    }

    public function category(string $slug): void
    {
        $category = Category::findBySlug($slug) ?? abort(404);
        $this->listing($category);
    }

    public function tag(string $slug): void
    {
        $tag = Tag::findBySlug($slug) ?? abort(404);
        $this->listing(null, $tag);
    }

    public function show(string $slug): void
    {
        $post = Blog::findLiveBySlug($slug) ?? abort(404);
        self::renderPost($post);
    }

    /**
     * Render one article. Also used by the admin preview, which passes an
     * unsaved post shaped like Blog::find() with $preview = true.
     */
    public static function renderPost(array $post, bool $preview = false): void
    {
        $toc = Toc::build((string) $post['content']);
        $post['content_html'] = Toc::lazyImages($toc['html']);
        $related = !empty($post['id']) ? Blog::related($post, 3) : Blog::latest(3);
        $exclude = array_merge([(int) ($post['id'] ?? 0)], array_map('intval', array_column($related, 'id')));
        if ($preview) {
            header('X-Robots-Tag: noindex, nofollow');
            header('Cache-Control: no-store');
        }

        view('blog/show', [
            'post'    => $post,
            'toc'     => $toc['items'],
            'related' => $related,
            'latest'  => Blog::latest(4, $exclude),
            'preview' => $preview,
            'page'    => 'blog',
            'seo'     => [
                'title'       => $post['seo_title'] ?: $post['title'],
                'description' => $post['meta_description'] ?: $post['excerpt'],
                'canonical'   => $post['url'],
                'image'       => $post['image']['path'] ?? null,
                'type'        => 'article',
                'published'   => $post['published_at'],
                'modified'    => $post['updated_at'] ?? null,
                'noindex'     => $preview,
                'crumbs'      => array_values(array_filter([
                    ['Home', '/'], ['Blog', '/blog'],
                    !empty($post['category_slug']) ? [$post['category_name'], '/blog/category/' . $post['category_slug']] : null,
                    [$post['title'], $post['url']],
                ])),
                'schema'      => ['post' => $post],
            ],
        ]);
    }

    private function listing(?array $category = null, ?array $tag = null): void
    {
        $q = mb_substr(query_param('q'), 0, 80);
        $page = max(1, (int) query_param('page', '1'));
        $perPage = max(3, min(24, (int) setting('posts_per_page', '9')));
        $filtered = $category || $tag || $q !== '';

        $featured = (!$filtered && $page === 1) ? Blog::featured() : null;
        $result = Blog::paginateLive([
            'category_id' => $category['id'] ?? null,
            'tag_id'      => $tag['id'] ?? null,
            'q'           => $q,
            'exclude'     => (!$filtered && $featured) ? [$featured['id']] : [],
        ], $page, $perPage);

        if ($category) {
            $title = $category['name'] . ': COD Articles';
            $desc = $category['description'] ?: 'Articles about ' . $category['name'] . ' from the BRIX COD team.';
            $base = '/blog/category/' . $category['slug'];
        } elseif ($tag) {
            $title = 'Articles tagged “' . $tag['name'] . '”';
            $desc = 'BRIX COD articles about ' . $tag['name'] . '.';
            $base = '/blog/tag/' . $tag['slug'];
        } else {
            $title = $q !== '' ? 'Search results for “' . $q . '”' : 'Blog: Cash on Delivery Guides for Shopify';
            $desc = 'Guides on Cash on Delivery for Shopify: OTP verification, COD fees, prepaid discounts, shipping rules and order tracking.';
            $base = '/blog';
        }

        view('blog/index', [
            'featured'   => $featured,
            'result'     => $result,
            'categories' => Category::allWithLiveCounts(),
            'category'   => $category,
            'tag'        => $tag,
            'q'          => $q,
            'base'       => $base,
            'page'       => 'blog',
            'seo'        => [
                'title'       => $title,
                'description' => $desc,
                'canonical'   => $base . ($page > 1 ? '?page=' . $page : ''),
                'noindex'     => $q !== '' || $result['total'] === 0,
                'crumbs'      => array_values(array_filter([
                    ['Home', '/'], ['Blog', '/blog'],
                    $category ? [$category['name'], $base] : null,
                    $tag ? [$tag['name'], $base] : null,
                ])),
            ],
        ]);
    }
}
