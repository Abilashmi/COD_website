<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Category;

final class SeoController
{
    public function sitemap(): void
    {
        $urls = [
            ['/', null, '1.0'],
            ['/features', null, '0.9'],
            ['/pricing', null, '0.9'],
            ['/blog', null, '0.8'],
            ['/case-studies', null, '0.7'],
            ['/contact', null, '0.5'],
        ];
        foreach (Category::allWithLiveCounts() as $c) {
            if ((int) $c['post_count'] > 0) {
                $urls[] = ['/blog/category/' . $c['slug'], null, '0.6'];
            }
        }
        foreach (Blog::forSitemap() as $b) {
            $urls[] = ['/blog/' . $b['slug'], $b['updated_at'], '0.7'];
        }
        foreach (CaseStudy::forSitemap() as $s) {
            $urls[] = ['/case-studies/' . $s['slug'], $s['updated_at'], '0.7'];
        }

        header('Content-Type: application/xml; charset=utf-8');
        header('Cache-Control: public, max-age=3600');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$path, $mod, $priority]) {
            echo '  <url><loc>' . e(abs_url($path)) . '</loc>'
                . ($mod ? '<lastmod>' . e(date('Y-m-d', strtotime($mod))) . '</lastmod>' : '')
                . '<priority>' . $priority . '</priority></url>' . "\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: public, max-age=86400');
        $production = config('env') === 'production';
        echo "User-agent: *\n";
        echo $production ? "Disallow: /admin\nDisallow: /api/\nAllow: /\n" : "Disallow: /\n";
        echo "\nSitemap: " . abs_url('/sitemap.xml') . "\n";
    }
}
