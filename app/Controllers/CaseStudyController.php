<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CaseStudy;

final class CaseStudyController
{
    public function index(): void
    {
        $industry = slugify(query_param('industry'));
        $page = max(1, (int) query_param('page', '1'));
        $industries = CaseStudy::industries();
        if ($industry !== '' && !in_array($industry, array_column($industries, 'industry_slug'), true)) {
            $industry = '';
        }
        $result = CaseStudy::paginateLive($industry, $page, 9);

        view('case-studies/index', [
            'result'     => $result,
            'industries' => $industries,
            'industry'   => $industry,
            'page'       => 'case-studies',
            'seo'        => [
                'title'       => 'Customer Stories: Shopify Stores Using BRIX COD',
                'description' => 'How Shopify stores run Cash on Delivery with BRIX COD: the challenge, the setup and the results each customer has confirmed.',
                'canonical'   => '/case-studies' . ($industry !== '' ? '?industry=' . $industry : ''),
                'crumbs'      => [['Home', '/'], ['Case Studies', '/case-studies']],
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $story = CaseStudy::findLiveBySlug($slug) ?? abort(404);
        self::renderStory($story);
    }

    /**
     * Render one story. The admin preview passes an unsaved story shaped like
     * CaseStudy::find() (metrics include unverified ones) with $preview = true;
     * unverified metrics are then shown with a "hidden on the live site" label.
     */
    public static function renderStory(array $story, bool $preview = false): void
    {
        if (!$preview) {
            $story['metrics'] = array_values(array_filter($story['metrics'] ?? [], static fn ($m) => (int) $m['is_verified'] === 1));
        }
        if ($preview) {
            header('X-Robots-Tag: noindex, nofollow');
            header('Cache-Control: no-store');
        }
        view('case-studies/show', [
            'story'   => $story,
            'related' => !empty($story['id']) ? CaseStudy::related($story, 2) : [],
            'preview'  => $preview,
            'page'     => 'case-studies',
            'darkHero' => true,
            'seo'     => [
                'title'       => $story['seo_title'] ?: $story['brand_name'] . ': ' . $story['title'],
                'description' => $story['meta_description'] ?: $story['summary'],
                'canonical'   => $story['url'],
                'image'       => $story['image']['path'] ?? null,
                'type'        => 'article',
                'noindex'     => $preview,
                'crumbs'      => [['Home', '/'], ['Case Studies', '/case-studies'], [$story['brand_name'], $story['url']]],
                'schema'      => ['story' => $story],
            ],
        ]);
    }
}
