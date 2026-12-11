<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\CaseStudyController as PublicCaseStudyController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Activity;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Media;
use App\Support\HtmlSanitizer;

final class CaseStudyController extends BaseController
{
    private const TABS = ['live', 'scheduled', 'draft'];

    public function index(): void
    {
        Auth::require();
        $status = in_array(query_param('status'), self::TABS, true) ? query_param('status') : '';
        $q = mb_substr((string) query_param('q'), 0, 80);

        $this->render('case-studies/index', [
            'title'  => 'Case studies',
            'nav'    => 'case-studies',
            'result' => CaseStudy::adminPaginate(['status' => $status, 'q' => $q], $this->page(), 20),
            'counts' => CaseStudy::counts(),
            'status' => $status,
            'q'      => $q,
            'back'   => $this->currentUrl(),
        ]);
    }

    public function create(): void
    {
        Auth::require();
        $story = [
            'id' => 0, 'brand_name' => '', 'slug' => '', 'title' => '', 'industry' => '', 'location' => '',
            'website_url' => '', 'summary' => '', 'features' => [], 'logo_id' => 0, 'featured_image_id' => 0,
            'testimonial_quote' => '', 'testimonial_author' => '', 'testimonial_role' => '',
            'seo_title' => '', 'meta_description' => '', 'status' => 'draft', 'published_at' => '',
            'is_featured' => false, 'metrics' => [],
        ];
        foreach (array_keys(CaseStudy::SECTIONS) as $field) {
            $story[$field] = '';
        }
        $this->form($story, [], null);
    }

    public function store(): void
    {
        Auth::require();
        Csrf::check();
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->form($this->asFormValues($data, 0), $errors, null, 422);
            return;
        }
        $id = CaseStudy::save($data, null, Auth::id());
        $this->saveImageAlts($data, ['logo_id', 'featured_image_id']);
        $saved = CaseStudy::find($id);
        $now = Blog::displayStatus($saved);
        Activity::log($now === 'Draft' ? 'created' : ($now === 'Live' ? 'published' : 'scheduled'), 'case_study', $id, $data['brand_name']);
        Session::flash('success', $this->savedMessage($saved, true));
        redirect('/admin/case-studies/' . $id . '/edit');
    }

    public function previewDraft(): void
    {
        Auth::require();
        Csrf::check();
        PublicCaseStudyController::renderStory($this->previewStory($this->formData()), true);
    }

    public function edit(string $id): void
    {
        Auth::require();
        $saved = CaseStudy::find((int) $id) ?? $this->notFound('case study');
        $story = $saved;
        $story['status'] = match (Blog::displayStatus($saved)) {
            'Draft' => 'draft', 'Scheduled' => 'scheduled', default => 'published',
        };
        $story['published_at'] = Ui::dtLocal($saved['published_at']);
        $this->form($story, [], $saved);
    }

    public function update(string $id): void
    {
        Auth::require();
        Csrf::check();
        $existing = CaseStudy::find((int) $id) ?? $this->notFound('case study');
        $data = $this->formData();
        $errors = $this->validate($data);
        if ($errors) {
            $this->form($this->asFormValues($data, (int) $id), $errors, $existing, 422);
            return;
        }
        CaseStudy::save($data, (int) $id, Auth::id());
        $this->saveImageAlts($data, ['logo_id', 'featured_image_id']);
        $saved = CaseStudy::find((int) $id);
        $was = Blog::displayStatus($existing);
        $now = Blog::displayStatus($saved);
        $action = match (true) {
            $was === 'Draft' && $now === 'Live'      => 'published',
            $was === 'Draft' && $now === 'Scheduled' => 'scheduled',
            $was !== 'Draft' && $now === 'Draft'     => 'unpublished',
            default                                  => 'updated',
        };
        Activity::log($action, 'case_study', (int) $id, $data['brand_name']);
        Session::flash('success', $this->savedMessage($saved, $was === 'Draft'));
        redirect('/admin/case-studies/' . (int) $id . '/edit');
    }

    public function preview(string $id): void
    {
        Auth::require();
        $story = CaseStudy::find((int) $id) ?? $this->notFound('case study');
        PublicCaseStudyController::renderStory($story, true);
    }

    public function status(string $id): void
    {
        Auth::require();
        Csrf::check();
        $story = CaseStudy::find((int) $id) ?? $this->notFound('case study');
        $publish = ($_POST['status'] ?? '') === 'published';
        if ($publish) {
            // The same placeholder rule the form applies: never publish template text.
            $check = CaseStudy::validate(['brand_name' => $story['brand_name'], 'title' => $story['title'], 'status' => 'published']);
            if ($check) {
                Session::flash('error', '“' . $story['brand_name'] . '” was not published: ' . reset($check));
                redirect($this->back('/admin/case-studies'));
            }
        }
        CaseStudy::setStatus((int) $id, $publish ? 'published' : 'draft');
        Activity::log($publish ? 'published' : 'unpublished', 'case_study', (int) $id, $story['brand_name']);
        Session::flash('success', $publish
            ? 'The ' . $story['brand_name'] . ' story is live.'
            : 'The ' . $story['brand_name'] . ' story moved to drafts. It is no longer on the site.');
        redirect($this->back('/admin/case-studies'));
    }

    public function destroy(string $id): void
    {
        Auth::require();
        Csrf::check();
        $story = CaseStudy::find((int) $id) ?? $this->notFound('case study');
        CaseStudy::delete((int) $id);
        Activity::log('deleted', 'case_study', (int) $id, $story['brand_name']);
        Session::flash('success', 'The ' . $story['brand_name'] . ' story was deleted.');
        $back = $this->back('/admin/case-studies');
        redirect(str_contains($back, '/' . (int) $id . '/') ? '/admin/case-studies' : $back);
    }

    /* ----------------------------------------------------------- helpers */

    private function form(array $story, array $errors, ?array $saved, int $status = 200): void
    {
        $isNew = empty($story['id']);
        $logoId = (int) ($story['logo_id'] ?? 0);
        $imageId = (int) ($story['featured_image_id'] ?? 0);
        $this->render('case-studies/form', [
            'title'      => $isNew ? 'New case study' : 'Edit case study',
            'nav'        => 'case-studies',
            'story'      => $story,
            'saved'      => $saved,
            'isNew'      => $isNew,
            'errors'     => $errors,
            'logo'       => $logoId ? Media::find($logoId) : null,
            'image'      => $imageId ? Media::find($imageId) : null,
            'industries' => CaseStudy::industryOptions(),
            'features'   => content('features'),
        ], $status);
    }

    private function formData(): array
    {
        $str = static fn (string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        $media = static function (string $k) use ($str): int {
            $id = (int) $str($k);
            return ($id && Media::find($id)) ? $id : 0;
        };
        $status = $str('status');

        $features = array_values(array_intersect(
            array_map('strval', array_filter((array) ($_POST['features_used'] ?? []), 'is_string')),
            array_keys(content('features'))
        ));

        $metrics = [];
        foreach (array_slice((array) ($_POST['metrics'] ?? []), 0, 24) as $m) {
            if (!is_array($m)) {
                continue;
            }
            $f = static fn (string $k): string => is_string($m[$k] ?? null) ? trim($m[$k]) : '';
            $row = [
                'label' => $f('label'), 'prefix' => $f('prefix'), 'value' => $f('value'), 'suffix' => $f('suffix'),
                'decimals' => $f('decimals'), 'description' => $f('description'), 'is_verified' => !empty($m['is_verified']) ? 1 : 0,
            ];
            if ($row['label'] === '' && $row['value'] === '' && $row['prefix'] === '' && $row['suffix'] === '' && $row['description'] === '') {
                continue; // an empty row added in the form
            }
            $metrics[] = $row;
        }

        $d = [
            'brand_name'         => $str('brand_name'),
            'slug'               => $str('slug'),
            'title'              => $str('title'),
            'industry'           => $str('industry'),
            'location'           => $str('location'),
            'website_url'        => $str('website_url'),
            'summary'            => $str('summary'),
            'features_used'      => $features,
            'logo_id'            => $media('logo_id'),
            'featured_image_id'  => $media('featured_image_id'),
            'testimonial_quote'  => $str('testimonial_quote'),
            'testimonial_author' => $str('testimonial_author'),
            'testimonial_role'   => $str('testimonial_role'),
            'seo_title'          => $str('seo_title'),
            'meta_description'   => $str('meta_description'),
            'status'             => array_key_exists($status, CaseStudy::STATUSES) ? $status : 'draft',
            'published_at'       => $str('published_at'),
            'is_featured'        => !empty($_POST['is_featured']),
            'metrics'            => $metrics,
        ];
        foreach (array_keys(CaseStudy::SECTIONS) as $field) {
            $d[$field] = is_string($_POST[$field] ?? null) ? $_POST[$field] : '';
        }
        return $d;
    }

    private function validate(array $d): array
    {
        $errors = CaseStudy::validate($d) + $this->lengthErrors($d, [
            'brand_name'         => [150, 'brand name'],
            'title'              => [200, 'headline'],
            'industry'           => [80, 'industry'],
            'location'           => [120, 'location'],
            'website_url'        => [255, 'website address'],
            'summary'            => [400, 'summary'],
            'testimonial_quote'  => [2000, 'quote'],
            'testimonial_author' => [120, 'name'],
            'testimonial_role'   => [150, 'role'],
            'seo_title'          => [120, 'SEO title'],
            'meta_description'   => [320, 'meta description'],
            'slug'               => [170, 'slug'],
        ]);
        if ($d['slug'] !== '' && slugify($d['slug']) === '' && !isset($errors['slug'])) {
            $errors['slug'] = 'Use letters, numbers and hyphens.';
        }
        if ($d['published_at'] !== '' && strtotime($d['published_at']) === false) {
            $errors['published_at'] = 'That date is not valid.';
        }
        if ($d['website_url'] !== '' && !isset($errors['website_url']) && !filter_var($d['website_url'], FILTER_VALIDATE_URL)) {
            $errors['website_url'] = 'That website address is not valid.';
        }
        foreach ($d['metrics'] as $i => $m) {
            if (isset($errors["metrics.$i"])) {
                continue;
            }
            if ($m['label'] === '') {
                $errors["metrics.$i"] = 'Give this metric a label, or remove the row.';
            } elseif (abs((float) $m['value']) >= 1e12) {
                $errors["metrics.$i"] = 'That value is too large.';
            } elseif ($m['decimals'] !== '' && !in_array($m['decimals'], ['0', '1', '2'], true)) {
                $errors["metrics.$i"] = 'Decimals must be 0, 1 or 2.';
            }
        }
        return $errors;
    }

    /** Turn posted data back into the shape the form view reads. */
    private function asFormValues(array $d, int $id): array
    {
        $d['id'] = $id;
        $d['features'] = $d['features_used'];
        return $d;
    }

    private function savedMessage(?array $story, bool $created): string
    {
        if (!$story) {
            return 'Saved.';
        }
        return match (Blog::displayStatus($story)) {
            'Draft'     => $created ? 'Draft saved. It is not on the site yet.' : 'Draft saved.',
            'Scheduled' => 'Scheduled. It goes live on ' . format_date($story['published_at'], 'j M Y, g:i a') . '.',
            default     => $created ? 'Published. The story is live on the site.' : 'Saved. Your changes are live.',
        };
    }

    private static function mediaShape(?array $m, string $fallbackAlt): ?array
    {
        return $m ? [
            'path' => $m['path'], 'webp_path' => $m['webp_path'], 'width' => $m['width'],
            'height' => $m['height'], 'alt_text' => $m['alt_text'] ?: $fallbackAlt,
        ] : null;
    }

    /** Shape an unsaved story like CaseStudy::find() for the public renderer. */
    private function previewStory(array $d): array
    {
        [$status, $publishedAt] = publish_state($d['status'], $d['published_at'] !== '' ? $d['published_at'] : null);
        $brand = $d['brand_name'] !== '' ? $d['brand_name'] : 'Brand name';
        $title = $d['title'] !== '' ? $d['title'] : 'Story headline';
        $slug = slugify($d['slug'] !== '' ? $d['slug'] : $brand) ?: 'preview';
        $logo = $d['logo_id'] ? Media::find($d['logo_id']) : null;
        $image = $d['featured_image_id'] ? Media::find($d['featured_image_id']) : null;
        if ($logo) {
            $logo['alt_text'] = $this->postedAlt('logo_id') ?? $logo['alt_text'];
        }
        if ($image) {
            $image['alt_text'] = $this->postedAlt('featured_image_id') ?? $image['alt_text'];
        }
        $now = date('Y-m-d H:i:s');

        $metrics = [];
        foreach ($d['metrics'] as $i => $m) {
            if ($m['label'] === '' || !is_numeric($m['value'])) {
                continue;
            }
            $metrics[] = [
                'id' => 0, 'case_study_id' => 0, 'label' => $m['label'], 'value' => (float) $m['value'],
                'decimals' => max(0, min(2, (int) $m['decimals'])), 'prefix' => $m['prefix'], 'suffix' => $m['suffix'],
                'description' => $m['description'], 'is_verified' => $m['is_verified'], 'sort_order' => $i,
            ];
        }

        $story = [
            'id'                 => 0,
            'brand_name'         => $brand,
            'slug'               => $slug,
            'url'                => '/case-studies/' . $slug,
            'title'              => $title,
            'industry'           => $d['industry'],
            'industry_slug'      => slugify($d['industry']),
            'location'           => $d['location'],
            'website_url'        => $d['website_url'],
            'summary'            => $d['summary'],
            'features_used'      => implode(',', $d['features_used']),
            'features'           => $d['features_used'],
            'testimonial_quote'  => $d['testimonial_quote'],
            'testimonial_author' => $d['testimonial_author'],
            'testimonial_role'   => $d['testimonial_role'],
            'logo_id'            => $logo['id'] ?? null,
            'featured_image_id'  => $image['id'] ?? null,
            'logo'               => self::mediaShape($logo, $brand . ' logo'),
            'image'              => self::mediaShape($image, $title),
            'seo_title'          => $d['seo_title'],
            'meta_description'   => $d['meta_description'],
            'status'             => $status,
            'is_featured'        => $d['is_featured'] ? 1 : 0,
            'published_at'       => $publishedAt ?? $now,
            'created_at'         => $now,
            'updated_at'         => $now,
            'metrics'            => $metrics,
        ];
        foreach (array_keys(CaseStudy::SECTIONS) as $field) {
            $story[$field] = HtmlSanitizer::clean($d[$field]);
        }
        return $story;
    }
}
