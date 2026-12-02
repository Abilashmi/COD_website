<?php
declare(strict_types=1);

namespace App\Support;

/** JSON-LD builders. Output through Schema::tag(). */
final class Schema
{
    public static function tag(array $data): string
    {
        return '<script type="application/ld+json" nonce="' . e(csp_nonce()) . '">'
            . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
            . '</script>';
    }

    public static function organization(): array
    {
        $same = array_values(array_filter([
            setting('social_x'), setting('social_linkedin'), setting('social_instagram'),
            setting('social_youtube'), setting('social_facebook'),
        ]));
        return array_filter([
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => setting('site_name', 'BRIX COD'),
            'url'      => abs_url('/'),
            'logo'     => abs_url('/assets/img/brix-cod-mark.svg'),
            'sameAs'   => $same ?: null,
        ]);
    }

    public static function website(): array
    {
        return [
            '@context'        => 'https://schema.org',
            '@type'           => 'WebSite',
            'name'            => setting('site_name', 'BRIX COD'),
            'url'             => abs_url('/'),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => abs_url('/blog') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function software(array $plans): array
    {
        $prices = array_column($plans, 'monthly_price');
        $data = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => 'BRIX COD',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'Web (Shopify)',
            'description'         => setting('default_meta_description'),
            'url'                 => abs_url('/'),
        ];
        if ($prices) {
            $data['offers'] = [
                '@type'         => 'AggregateOffer',
                'priceCurrency' => self::currencyCode(),
                'lowPrice'      => (string) min($prices),
                'highPrice'     => (string) max($prices),
                'offerCount'    => count($prices),
            ];
        }
        return $data;
    }

    public static function faq(array $faqs): array
    {
        return [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(static fn ($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    }

    /** @param array<int, array{0:string,1:string}> $crumbs [name, path] */
    public static function breadcrumbs(array $crumbs): array
    {
        $items = [];
        foreach (array_values($crumbs) as $i => [$name, $path]) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($path)];
        }
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    public static function blogPosting(array $post): array
    {
        return array_filter([
            '@context'         => 'https://schema.org',
            '@type'            => 'BlogPosting',
            'headline'         => $post['title'],
            'description'      => $post['meta_description'] ?: $post['excerpt'],
            'image'            => !empty($post['image']['path']) ? abs_url($post['image']['path']) : null,
            'datePublished'    => iso_date($post['published_at']),
            'dateModified'     => iso_date($post['updated_at']),
            'author'           => $post['author_name'] ? ['@type' => 'Person', 'name' => $post['author_name']] : self::organization(),
            'publisher'        => self::organization(),
            'mainEntityOfPage' => abs_url($post['url']),
            'articleSection'   => $post['category_name'] ?? null,
            'keywords'         => !empty($post['tags']) ? implode(', ', array_column($post['tags'], 'name')) : null,
            'timeRequired'     => 'PT' . (int) $post['reading_time'] . 'M',
        ]);
    }

    public static function caseStudy(array $s): array
    {
        return array_filter([
            '@context'         => 'https://schema.org',
            '@type'            => 'Article',
            'headline'         => $s['title'],
            'description'      => $s['meta_description'] ?: $s['summary'],
            'image'            => !empty($s['image']['path']) ? abs_url($s['image']['path']) : null,
            'datePublished'    => iso_date($s['published_at']),
            'dateModified'     => iso_date($s['updated_at']),
            'about'            => ['@type' => 'Organization', 'name' => $s['brand_name']],
            'publisher'        => self::organization(),
            'mainEntityOfPage' => abs_url($s['url']),
        ]);
    }

    private static function currencyCode(): string
    {
        return match (setting('currency_symbol', '$')) {
            '₹' => 'INR', '€' => 'EUR', '£' => 'GBP', default => 'USD',
        };
    }
}
