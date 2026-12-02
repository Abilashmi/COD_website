<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Tag;
use App\Support\EnquiryHandler;

/**
 * JSON endpoints used by the site's fetch() calls. Listing endpoints return
 * server-rendered card HTML so cards look identical with or without JS.
 */
final class ApiController
{
    /** GET /api/blogs?q=&category=&tag=&page= */
    public function blogs(): void
    {
        $q = mb_substr(query_param('q'), 0, 80);
        $category = query_param('category') !== '' ? Category::findBySlug(slugify(query_param('category'))) : null;
        $tag = query_param('tag') !== '' ? Tag::findBySlug(slugify(query_param('tag'))) : null;
        $page = max(1, (int) query_param('page', '1'));
        $perPage = max(3, min(24, (int) setting('posts_per_page', '9')));

        $result = Blog::paginateLive(['category_id' => $category['id'] ?? null, 'tag_id' => $tag['id'] ?? null, 'q' => $q], $page, $perPage);
        $html = '';
        foreach ($result['items'] as $i => $post) {
            $html .= partial('post-card', ['post' => $post, 'index' => $i]);
        }
        header('Cache-Control: public, max-age=60');
        json_response([
            'ok'        => true,
            'html'      => $html,
            'total'     => $result['total'],
            'page'      => $result['page'],
            'pages'     => $result['pages'],
            'items'     => array_map(static fn ($p) => [
                'title' => $p['title'], 'url' => $p['url'], 'excerpt' => $p['excerpt'],
                'category' => $p['category_name'], 'reading_time' => (int) $p['reading_time'],
                'published_at' => iso_date($p['published_at']),
            ], $result['items']),
        ]);
    }

    /** GET /api/case-studies?industry=&page= */
    public function caseStudies(): void
    {
        $result = CaseStudy::paginateLive(slugify(query_param('industry')), max(1, (int) query_param('page', '1')), 9);
        $html = '';
        foreach ($result['items'] as $i => $story) {
            $html .= partial('story-card', ['story' => $story, 'index' => $i]);
        }
        json_response(['ok' => true, 'html' => $html, 'total' => $result['total'], 'page' => $result['page'], 'pages' => $result['pages']]);
    }

    /** POST /api/enquiries (form-encoded or JSON body, CSRF header or field) */
    public function enquiries(): void
    {
        if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
            $_POST = (array) json_decode((string) file_get_contents('php://input'), true);
        }
        if (!Csrf::valid()) {
            json_response(['ok' => false, 'errors' => ['form' => 'Your session expired. Reload the page and send again.']], 419);
        }
        $result = EnquiryHandler::handle($_POST);
        json_response(
            ['ok' => $result['ok'], 'message' => $result['message'], 'errors' => (object) $result['errors']],
            $result['ok'] ? 200 : 422
        );
    }
}
