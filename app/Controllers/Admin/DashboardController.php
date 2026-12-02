<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\Activity;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Enquiry;
use App\Models\Media;

final class DashboardController extends BaseController
{
    public function index(): void
    {
        Auth::require();

        $recent = [];
        foreach (Blog::adminPaginate([], 1, 6)['items'] as $b) {
            $recent[] = [
                'type' => 'Blog', 'title' => $b['title'], 'status' => Blog::displayStatus($b),
                'updated_at' => $b['updated_at'], 'edit' => '/admin/blogs/' . $b['id'] . '/edit',
                'thumb' => $b['image']['path'] ?? null,
            ];
        }
        foreach (CaseStudy::adminPaginate([], 1, 6)['items'] as $s) {
            $recent[] = [
                'type' => 'Case study', 'title' => $s['brand_name'] . ': ' . $s['title'], 'status' => Blog::displayStatus($s),
                'updated_at' => $s['updated_at'], 'edit' => '/admin/case-studies/' . $s['id'] . '/edit',
                'thumb' => $s['logo']['path'] ?? ($s['image']['path'] ?? null),
            ];
        }
        usort($recent, static fn ($a, $b) => strcmp((string) $b['updated_at'], (string) $a['updated_at']));

        $this->render('dashboard', [
            'title'      => 'Dashboard',
            'nav'        => 'dashboard',
            'blogs'      => Blog::counts(),
            'stories'    => CaseStudy::counts(),
            'newCount'   => Enquiry::countNew(),
            'mediaCount' => Media::count(),
            'recent'     => array_slice($recent, 0, 6),
            'activity'   => Activity::recent(10),
            'perDay'     => Activity::perDay(14),
            'enquiries'  => Enquiry::recent(4),
        ]);
    }
}
