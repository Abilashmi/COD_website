<?php
/**
 * Sample content. Returns a callable that the installer runs.
 *
 * Rules followed here:
 *  - Plans are the BRIX COD app's plan config (app/config/plans.js in brix-cod-app).
 *  - Blog articles only restate product facts from the original site copy.
 *  - The case study is a DRAFT template with [placeholders] and unverified
 *    metrics. It cannot be published until the placeholders are replaced, and
 *    unverified metrics never show on the site.
 */
declare(strict_types=1);

use App\Core\DB;
use App\Models\Blog;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Setting;

return static function (): array {
    $added = ['Settings' => 0, 'Plans' => 0, 'Categories' => 0, 'Blog posts' => 0, 'Case study templates' => 0];

    /* ------------------------------------------------------- settings */
    foreach (Setting::DEFAULTS as $key => $value) {
        $added['Settings'] += DB::exec('INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)', [$key, $value]);
    }

    /* ---------------------------------------------------------- plans */
    $plans = [
        // key, name, tagline, monthly, annual, COD orders a month (null = no limit)
        ['free', 'Free', 'Launch & learn', 0, 0, 50],
        ['lite', 'Lite', 'Your first sales', 9, 90, 250],
        ['starter', 'Starter', 'Grow your AOV', 29, 290, 500],
        ['growth', 'Growth', 'Scaling stores', 59, 590, 2000],
        ['pro', 'Pro', 'High-volume brands', 79, 790, 5000],
        ['scale', 'Scale', 'Big catalogues, busy months', 99, 990, 10000],
        ['enterprise', 'Enterprise', 'No order limit', 199, 1990, null],
    ];
    foreach ($plans as $i => [$key, $name, $tagline, $monthly, $annual, $limit]) {
        $added['Plans'] += DB::exec(
            'INSERT IGNORE INTO pricing_plans (plan_key, name, tagline, monthly_price, annual_price, order_limit, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$key, $name, $tagline, $monthly, $annual, $limit, $i]
        );
    }

    /* ----------------------------------------------------- categories */
    $categories = [
        ['COD Basics', 'cod-basics', 'What Cash on Delivery is, and how a COD app works on Shopify.'],
        ['Fake Order Protection', 'fake-order-protection', 'OTP checks and limits that keep COD orders real.'],
        ['Fees, Shipping & Discounts', 'fees-shipping-discounts', 'COD fees, prepaid discounts and shipping rules.'],
        ['Tracking & Analytics', 'tracking-analytics', 'Order status, the COD dashboard, and GA4 and Meta events.'],
    ];
    $catId = [];
    foreach ($categories as $i => [$name, $slug, $desc]) {
        $existing = Category::findBySlug($slug);
        if ($existing) {
            $catId[$slug] = (int) $existing['id'];
            continue;
        }
        $catId[$slug] = DB::insert('blog_categories', ['name' => $name, 'slug' => $slug, 'description' => $desc, 'sort_order' => $i]);
        $added['Categories']++;
    }

    /* ---------------------------------------------------------- posts */
    $posts = [
        [
            'title' => 'What Is a COD App for Shopify, and Do You Need One?',
            'slug' => 'what-is-a-cod-app-for-shopify',
            'category' => 'cod-basics', 'featured' => true, 'days_ago' => 20,
            'tags' => ['Shopify', 'COD', 'India'],
            'excerpt' => 'Cash on Delivery lets shoppers pay when the parcel arrives. Here is what a COD app does, the risks COD brings, and what you can set up with BRIX COD.',
            'content' => '<p>Cash on Delivery (COD) lets a shopper pay when the parcel arrives instead of paying online at checkout. Many shoppers, especially in India, want to pay this way. If your store has no easy Cash on Delivery option, they leave.</p>
<h2>What a COD app does</h2>
<p>A COD app for Shopify lets shoppers place Cash on Delivery orders through a short form, instead of the full checkout. With BRIX COD, shoppers fill one short form, check their order and place it. The order is created in Shopify as Cash on Delivery.</p>
<h2>The risks that come with COD</h2>
<p>COD also has risks. Fake numbers, wrong addresses and refused parcels (RTO) cost you shipping both ways. That is why a good COD setup does more than show a button:</p>
<ul><li>It checks the phone number before the order is placed. In India, BRIX COD sends an OTP by SMS.</li><li>It limits repeat orders from the same phone number or IP address.</li><li>It nudges shoppers to pay online with a prepaid discount.</li></ul>
<h2>What you can set up with BRIX COD</h2>
<ul><li>Show a Cash on Delivery popup form</li><li>Check phone numbers with an OTP (India only)</li><li>Add a COD fee, or give a discount for paying online</li><li>Set shipping rates by zone, PIN code, weight or order value</li><li>Track every COD order from placed to delivered or returned</li><li>Stop fake orders with OTP and rate limits</li></ul>
<h2>Who it is for</h2>
<h3>Indian D2C brands</h3>
<p>Fashion, beauty, food and home brands where most orders are COD. Use OTP to cut fake orders.</p>
<h3>Stores selling outside India</h3>
<p>Offer a simple COD form with fees and shipping rules. OTP is not used outside India.</p>
<h3>Stores with combo pages</h3>
<p>Add COD buttons on product pages, combo pages, the cart drawer and your theme\'s drawer.</p>',
        ],
        [
            'title' => 'How OTP Verification Works for COD Orders in India',
            'slug' => 'how-otp-verification-works-for-cod-orders',
            'category' => 'fake-order-protection', 'days_ago' => 16,
            'tags' => ['OTP', 'India', 'Fake orders'],
            'excerpt' => 'A one-time SMS code confirms the shopper\'s number before a COD order is placed. Here is how it works, where it works, and what else protects your store.',
            'content' => '<p>One of the simplest ways to keep Cash on Delivery orders real is to confirm the shopper\'s phone number before the order is placed. That is what OTP verification does.</p>
<h2>What an OTP is</h2>
<p>OTP stands for one-time password: a short code sent to the shopper\'s phone by SMS. The shopper types it into the COD form, which shows the number is real and belongs to them.</p>
<h2>How it works in the BRIX COD form</h2>
<ol><li>The shopper opens the COD popup and enters their phone number.</li><li>BRIX COD sends a one-time code by SMS.</li><li>The shopper enters the code in the form.</li><li>The order is placed only after the code is entered.</li></ol>
<h2>Why it helps</h2>
<p>OTP checks that the phone number is real and belongs to the shopper. This helps cut fake orders and parcels that come back (RTO).</p>
<h3>Where OTP works</h3>
<p>OTP phone verification works for Indian phone numbers (+91) only. In other countries, shoppers can still use the COD form without OTP.</p>
<h2>OTP is one layer of protection</h2>
<p>BRIX COD pairs OTP with other limits:</p>
<ul><li><strong>OTP limits</strong>, so codes cannot be requested again and again</li><li><strong>Per-phone limits</strong> on orders from the same number</li><li><strong>Per-IP limits</strong> on orders from the same connection</li></ul>
<p>Phone numbers are stored hashed, not as plain text.</p>',
        ],
        [
            'title' => 'COD Fee or Prepaid Discount? How to Use Both',
            'slug' => 'cod-fee-or-prepaid-discount',
            'category' => 'fees-shipping-discounts', 'days_ago' => 12,
            'tags' => ['COD fee', 'Prepaid discount'],
            'excerpt' => 'Two settings shape how shoppers pay: a fee on COD orders and a discount for paying online. BRIX COD lets you use either one, or both.',
            'content' => '<p>Two settings shape how shoppers choose to pay: a COD fee on Cash on Delivery orders, and a discount for paying online. BRIX COD lets you use either one, or both.</p>
<h2>Adding a COD fee</h2>
<p>You can add a fixed fee or a percentage of the order. The fee shows in the order review inside the COD popup, so the shopper sees the total before placing the order.</p>
<h3>Cart discounts and coupon codes</h3>
<p>Alongside the COD fee, you can set cart discounts, and coupon codes with a cap.</p>
<h2>Offering a prepaid discount</h2>
<p>A prepaid discount gives a percentage off for paying online, with a maximum cap. Shoppers who planned to choose COD see that paying now costs them less.</p>
<ul><li><strong>Shopify Function mode</strong> applies the discount through a Shopify Function.</li><li><strong>Show-only mode</strong> displays the discount without applying it.</li><li><strong>Shiprocket prepaid code</strong> support is included.</li></ul>
<h2>Pay Online or COD cards</h2>
<p>On the product page, BRIX COD can show two clear cards: Pay Online and Cash on Delivery. Your prepaid discount appears on the Pay Online card, so the two choices are easy to compare.</p>
<h2>Will this reduce returns?</h2>
<p>OTP and prepaid discounts can help. Results depend on your products, prices and shoppers, so keep an eye on your own COD dashboard after you change a setting.</p>',
        ],
        [
            'title' => 'Shipping Rules by Zone, PIN Code, Weight or Order Value',
            'slug' => 'cod-shipping-rules-zone-pin-code-weight-value',
            'category' => 'fees-shipping-discounts', 'days_ago' => 8,
            'tags' => ['Shipping', 'PIN code'],
            'excerpt' => 'Shipping costs are rarely the same for every order. Dynamic shipping in BRIX COD sets rates by zone, PIN code, weight or order value, with delivery dates and time slots.',
            'content' => '<p>Shipping costs are rarely the same for every order. Dynamic shipping in BRIX COD lets you set rates that match how you ship.</p>
<h2>Four ways to set a rate</h2>
<h3>By zone</h3>
<p>Give each shipping zone its own rate.</p>
<h3>By PIN code</h3>
<p>Set rules for PIN codes.</p>
<h3>By weight</h3>
<p>Charge by the weight of the order.</p>
<h3>By order value</h3>
<p>Set rates by the value of the order.</p>
<h2>Delivery dates and time slots</h2>
<p>Dynamic shipping also covers delivery dates and time slots, so shoppers know when to expect their parcel.</p>
<h2>Where shipping shows up</h2>
<p>The shipping charge appears in the order review step of the COD popup, next to the order total and any COD fee. Your COD dashboard also includes a shipping card.</p>',
        ],
        [
            'title' => 'Tracking COD Orders From Placed to Delivered or Returned',
            'slug' => 'tracking-cod-orders-placed-to-delivered',
            'category' => 'tracking-analytics', 'days_ago' => 4,
            'tags' => ['Order tracking', 'Dashboard', 'GA4', 'Meta Pixel'],
            'excerpt' => 'A COD order is not done when it is placed. See how BRIX COD tracks shipped, delivered, RTO, cancelled and refunded orders, and sends COD orders to GA4 and Meta.',
            'content' => '<p>A COD order is not finished when it is placed. It still has to ship, arrive and be paid for. BRIX COD tracks every COD order from placed to delivered or returned.</p>
<h2>Order statuses</h2>
<ul><li>Shipped</li><li>Delivered</li><li>RTO (return to origin)</li><li>Cancelled</li><li>Refunded</li></ul>
<p>Statuses are updated by webhook, so you do not have to change them by hand.</p>
<h2>The COD dashboard</h2>
<p>The dashboard shows your COD orders, a chart, a shipping card and a date filter in your shop\'s time zone.</p>
<h2>Sending COD orders to GA4 and Meta</h2>
<p>BRIX COD can send COD order events to GA4 and Meta Pixel, from the browser and the server, so COD orders show up in your analytics.</p>',
        ],
        [
            'title' => 'Where to Show Your COD Button',
            'slug' => 'where-to-show-your-cod-button',
            'category' => 'cod-basics', 'days_ago' => -7, 'status' => 'scheduled',
            'tags' => ['COD buttons', 'Shopify'],
            'excerpt' => 'Product pages, combo pages, the cart drawer or your theme\'s drawer: BRIX COD can put a COD button in each, and replace "Buy it now".',
            'content' => '<p>Shoppers decide to buy in different places: on a product page, on a combo page, or in the cart. BRIX COD lets you put a COD button in each of them.</p>
<h2>Placements</h2>
<ul><li>Product pages</li><li>Combo pages</li><li>The cart drawer</li><li>Your theme\'s drawer</li></ul>
<p>Each placement can have its own look.</p>
<h2>Replacing "Buy it now"</h2>
<p>You can also replace the "Buy it now" button with the COD button.</p>
<h2>Choosing which products show COD</h2>
<p>You choose which products show the COD option, and you can allow COD on Shopify Unlisted products too.</p>',
        ],
        [
            'title' => 'A Checklist for Setting Up BRIX COD',
            'slug' => 'brix-cod-setup-checklist',
            'category' => 'cod-basics', 'days_ago' => 0, 'status' => 'draft',
            'tags' => ['Setup'],
            'excerpt' => 'Use this checklist the first time you set up BRIX COD.',
            'content' => '<p>Use this checklist the first time you set up BRIX COD.</p>
<h2>Before you go live</h2>
<ol><li>Install BRIX COD on your Shopify store.</li><li>Pick where the COD button shows.</li><li>Add fees, discounts and shipping rules.</li><li>Turn on OTP for Indian orders.</li><li>Go live, and track every order in the dashboard.</li></ol>',
        ],
    ];

    foreach ($posts as $p) {
        if (DB::value('SELECT 1 FROM blogs WHERE slug = ?', [$p['slug']])) {
            continue;
        }
        $ts = strtotime(($p['days_ago'] >= 0 ? '-' : '+') . abs($p['days_ago']) . ' days 10:00');
        Blog::save([
            'title' => $p['title'], 'slug' => $p['slug'], 'excerpt' => $p['excerpt'], 'content' => $p['content'],
            'category_id' => $catId[$p['category']], 'author_name' => 'BRIX COD Team', 'author_role' => 'Product team',
            'status' => $p['status'] ?? 'published', 'published_at' => date('Y-m-d H:i:s', $ts),
            'is_featured' => !empty($p['featured']), 'tags' => $p['tags'],
            'seo_title' => '', 'meta_description' => $p['excerpt'],
        ]);
        $added['Blog posts']++;
    }

    /* ------------------------------------------- case study template */
    if (!DB::value("SELECT 1 FROM case_studies WHERE slug = 'case-study-template'")) {
        $guide = static fn (string $what) => '<p>[' . $what . ']</p>';
        CaseStudy::save([
            'brand_name' => '[Brand name]',
            'slug' => 'case-study-template',
            'title' => '[Headline: what changed for this brand with BRIX COD]',
            'industry' => '[Industry]',
            'location' => '[City, country]',
            'summary' => '[One or two sentences on the story. Only include results the customer has confirmed.]',
            'introduction' => $guide('Who the customer is, what they sell and who they sell to.'),
            'challenge' => $guide('The business challenge they faced with Cash on Delivery.'),
            'existing_problems' => $guide('What went wrong with their COD process before BRIX COD: fake orders, unreachable numbers, RTO, a long checkout.'),
            'solution' => $guide('Why they chose BRIX COD.'),
            'implementation' => $guide('Which BRIX COD features they set up and how: COD form placement, OTP, fees, shipping rules, prepaid discount.'),
            'results' => $guide('What changed. Use only figures the customer has confirmed, and tick "verified" on each metric before publishing.'),
            'features_used' => ['popup', 'otp', 'protection'],
            'testimonial_quote' => '[A quote the customer has approved for publication.]',
            'testimonial_author' => '[Name]',
            'testimonial_role' => '[Role, Brand]',
            'status' => 'draft',
            'metrics' => [
                ['label' => '[Metric name]', 'value' => 0, 'suffix' => '%', 'description' => '[What was measured and over what period]', 'is_verified' => 0],
                ['label' => '[Metric name]', 'value' => 0, 'suffix' => '', 'description' => '[What was measured and over what period]', 'is_verified' => 0],
            ],
        ]);
        $added['Case study templates']++;
    }

    return $added;
};
