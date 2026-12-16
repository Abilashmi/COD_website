<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Enquiry;
use App\Models\Plan;
use App\Support\EnquiryHandler;

final class SiteController
{
    public function home(): void
    {
        $plans = Plan::all();
        view('home/index', [
            'plans'   => $plans,
            'stories' => CaseStudy::featured(3),
            'posts'   => Blog::latest(3),
            'page'    => 'home',
            'seo'     => [
                'title'       => 'BRIX COD: Cash on Delivery Form & OTP App for Shopify',
                'raw_title'   => true,
                'description' => setting('default_meta_description'),
                'canonical'   => '/',
                'schema'      => ['software' => $plans, 'faq' => content('faqs')],
            ],
        ]);
    }

    public function features(): void
    {
        view('pages/features', [
            'page' => 'features',
            'seo'  => [
                'title'       => 'Features: COD Form, OTP, Fees, Shipping and Tracking',
                'description' => 'Every BRIX COD feature: COD popup form, OTP phone verification for India, COD fees and discounts, dynamic shipping, prepaid discounts, GA4 and Meta tracking, order status tracking and fake order protection.',
                'canonical'   => '/features',
                'crumbs'      => [['Home', '/'], ['Features', '/features']],
            ],
        ]);
    }

    public function pricing(): void
    {
        $plans = Plan::all();
        view('pages/pricing', [
            'plans' => $plans,
            'page'  => 'pricing',
            'seo'   => [
                'title'       => 'Pricing: Plans with Unlimited COD Orders',
                'description' => 'BRIX COD plans start free. Every plan includes every COD feature and unlimited COD orders, with transaction fees that vary by plan.',
                'canonical'   => '/pricing',
                'crumbs'      => [['Home', '/'], ['Pricing', '/pricing']],
                'schema'      => ['software' => $plans],
            ],
        ]);
    }

    public function contact(array $errors = [], array $values = []): void
    {
        $topic = (string) ($values['topic'] ?? query_param('topic', 'general'));
        $planKey = (string) ($values['plan_key'] ?? query_param('plan'));
        $plans = Plan::all();
        if (!in_array($planKey, array_column($plans, 'plan_key'), true)) {
            $planKey = '';
        }
        view('pages/contact', [
            'page'    => 'contact',
            'plans'   => $plans,
            'topics'  => Enquiry::TOPICS,
            'errors'  => $errors,
            'values'  => $values + ['topic' => array_key_exists($topic, Enquiry::TOPICS) ? $topic : 'general', 'plan_key' => $planKey],
            'sent'    => query_param('sent') === '1',
            'seo'     => [
                'title'       => 'Contact BRIX COD',
                'description' => 'Questions about installing BRIX COD, plans or setup? Send us a message.',
                'canonical'   => '/contact',
                'crumbs'      => [['Home', '/'], ['Contact', '/contact']],
            ],
        ], 'layouts/site', $errors ? 422 : 200);
    }

    /** Form post without JavaScript. The fetch() version is ApiController::enquiries. */
    public function contactSubmit(): void
    {
        Csrf::check();
        $result = EnquiryHandler::handle($_POST);
        if ($result['ok']) {
            redirect('/contact?sent=1');
        }
        $this->contact($result['errors'], $_POST);
    }
}
