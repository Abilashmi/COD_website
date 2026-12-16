<?php
/**
 * Marketing copy for BRIX COD. Product facts come word for word from the
 * original site (preview 1.html); section headlines the redesign brief asked
 * for are marked "brief". Nothing here claims results or integrations that
 * the original content does not state.
 */

return [

    'hero' => [
        'badge'    => 'Smart COD checkout for Shopify',                       // brief
        'title'    => 'Turn Cash on Delivery Into a Growth Channel.',          // brief
        'lead'     => 'Let shoppers order with Cash on Delivery in one quick popup. In India, check every phone number with an OTP before the order is placed, and stop fake orders with OTP and rate limits.',
        'fine'     => 'OTP phone check is available for Indian phone numbers only.',
    ],

    /* The only services BRIX COD connects to. Do not add one it does not support. */
    'works_with' => ['Shopify', 'GA4', 'Meta Pixel', 'Shiprocket prepaid codes'],

    /* One sample order, start to finish. Drives the moving scene at the top of the homepage. */
    'journey' => [
        ['title' => 'Shopper picks COD', 'body' => 'One quick popup on your product page. No long checkout.'],
        ['title' => 'OTP checks the number', 'body' => 'A one-time SMS code for Indian (+91) numbers.'],
        ['title' => 'Order is placed', 'body' => 'Created in Shopify as Cash on Delivery.'],
        ['title' => 'Parcel goes out', 'body' => 'The order status updates by webhook.'],
        ['title' => 'Cash is collected', 'body' => 'You see the delivered order in your dashboard.'],
    ],

    'what' => [
        'title' => 'What Is BRIX COD?',
        'body'  => 'BRIX COD is a Shopify app for Cash on Delivery orders. Shoppers fill one short form, check their order and place it. They do not have to go through the full checkout.',
        'list'  => [
            'Show a Cash on Delivery popup form',
            'Check phone numbers with an OTP (India only)',
            'Add a COD fee, or give a discount for paying online',
            'Set shipping rates by zone, PIN code, weight or order value',
            'Track every COD order from placed to delivered or returned',
            'Stop fake orders with OTP and rate limits',
        ],
    ],

    'why' => [
        'title' => 'COD brings orders. But does it bring profitable orders?', // brief
        'paras' => [
            'Many shoppers, especially in India, want to pay when the parcel arrives. If your store has no easy Cash on Delivery option, they leave.',
            'But COD also has risks. Fake numbers, wrong addresses and refused parcels (RTO) cost you shipping both ways.',
        ],
        'cards' => [
            ['title' => 'Make COD easy', 'body' => 'A short popup form, right on the product page or cart. No long checkout.', 'icon' => 'zap'],
            ['title' => 'Check the phone number first', 'body' => "In India, an OTP is sent to the shopper's phone. The order is placed only after they enter it.", 'icon' => 'shield'],
            ['title' => 'Nudge shoppers to pay online', 'body' => 'Show a prepaid discount, so more shoppers pay before delivery.', 'icon' => 'percent'],
        ],
    ],

    'problem' => [
        'traditional' => [
            ['title' => 'Fake orders', 'body' => 'Anyone can type any number and place an order you will pay to ship.'],
            ['title' => 'Unverified phone numbers', 'body' => 'Nobody checks the number is real, so the courier may never reach the shopper.'],
            ['title' => 'Incorrect addresses', 'body' => 'Wrong addresses only show up when the parcel cannot be delivered.'],
            ['title' => 'High RTO risk', 'body' => 'Refused parcels (RTO) cost you shipping both ways.'],
            ['title' => 'Complicated checkout', 'body' => 'Shoppers who just want to pay on delivery still face the full checkout.'],
        ],
        /* Same order as 'traditional': what BRIX COD does about each one. */
        'answers' => [
            ['title' => 'Order limits', 'body' => 'Per-phone and per-IP limits stop repeat orders.'],
            ['title' => 'OTP check', 'body' => 'In India, the order is placed only after the shopper enters the OTP.'],
            ['title' => 'Order review', 'body' => 'Shoppers check their address and order before they place it.'],
            ['title' => 'Prepaid discount', 'body' => 'Show a prepaid discount, so more shoppers pay before delivery.'],
            ['title' => 'One quick popup', 'body' => 'Phone, address and order review in one short form. No long checkout.'],
        ],
    ],

    /* How the homepage groups the 12 features: the order they matter in, for one COD order. */
    'feature_groups' => [
        'Take the order'    => ['popup', 'buttons', 'paycards', 'products'],
        'Check it is real'  => ['otp', 'protection'],
        'Price and ship it' => ['fees', 'prepaid', 'shipping'],
        'Track it'          => ['status', 'dashboard', 'analytics'],
    ],

    /* The 12 features, in the original order. `desc` is verbatim. */
    'features' => [
        'popup' => [
            'name' => 'COD Popup Form', 'icon' => 'cursor',
            'desc' => 'Phone, address and order review in one quick popup. The order is created in Shopify as Cash on Delivery.',
            'points' => ['Phone, address and order review in one popup', 'Order created in Shopify as Cash on Delivery', 'No long checkout for shoppers'],
        ],
        'otp' => [
            'name' => 'OTP Phone Verification', 'icon' => 'shield', 'chip' => 'India (+91) only',
            'desc' => 'A one-time SMS code confirms the number before the order is placed.',
            'points' => ['One-time code sent by SMS', 'Order placed only after the code is entered', 'Works for Indian phone numbers only'],
        ],
        'buttons' => [
            'name' => 'COD Buttons Everywhere', 'icon' => 'layers',
            'desc' => 'Product pages, combo pages, cart drawer and theme drawer. Each with its own look. Replace "Buy it now" if you like.',
            'points' => ['Product pages and combo pages', 'Cart drawer and theme drawer', 'Each placement with its own look', 'Optional "Buy it now" replacement'],
        ],
        'fees' => [
            'name' => 'COD Fee and Discounts', 'icon' => 'tag',
            'desc' => 'Fixed or percentage COD fee, cart discounts, and coupon codes with a cap.',
            'points' => ['Fixed or percentage COD fee', 'Cart discounts', 'Coupon codes with a cap'],
        ],
        'shipping' => [
            'name' => 'Dynamic Shipping', 'icon' => 'truck',
            'desc' => 'Zones, PIN code rules, weight or value rates, delivery dates and time slots.',
            'points' => ['Shipping zones', 'PIN code rules', 'Weight or order value rates', 'Delivery dates and time slots'],
        ],
        'products' => [
            'name' => 'Pick COD Products', 'icon' => 'package', 'alias' => 'Product-level COD controls',
            'desc' => 'Choose which products show COD. Allow COD on Shopify Unlisted products too.',
            'points' => ['Choose which products show COD', 'Hide COD on the rest', 'Allow COD on Shopify Unlisted products'],
        ],
        'paycards' => [
            'name' => 'Pay Online or COD Cards', 'icon' => 'card',
            'desc' => 'Two clear cards on the product page, with your prepaid discount on Pay Online.',
            'points' => ['Two clear cards on the product page', 'Your prepaid discount shown on Pay Online'],
        ],
        'prepaid' => [
            'name' => 'Prepaid Discount', 'icon' => 'percent',
            'desc' => 'Percentage off for paying online. Shopify Function or show-only mode. Shiprocket prepaid code support.',
            'points' => ['Percentage off for paying online, with a maximum cap', 'Shopify Function or show-only mode', 'Shiprocket prepaid code support'],
        ],
        'analytics' => [
            'name' => 'GA4 and Meta Tracking', 'icon' => 'activity',
            'desc' => 'Send COD orders to GA4 and Meta Pixel from the browser and the server.',
            'points' => ['COD order events to GA4', 'COD order events to Meta Pixel', 'Sent from the browser and the server'],
        ],
        'status' => [
            'name' => 'Order Status Tracking', 'icon' => 'route',
            'desc' => 'Shipped, delivered, RTO, cancelled and refunded, updated by webhook.',
            'points' => ['Shipped and delivered', 'RTO, cancelled and refunded', 'Updated by webhook'],
        ],
        'dashboard' => [
            'name' => 'COD Dashboard', 'icon' => 'chart',
            'desc' => "Orders, a chart, a shipping card and a date filter in your shop's time zone.",
            'points' => ['COD orders and a chart', 'A shipping card', "Date filter in your shop's time zone"],
        ],
        'protection' => [
            'name' => 'Fake Order Protection', 'icon' => 'lock',
            'desc' => 'OTP limits, per-phone and per-IP limits. Phone numbers stored hashed.',
            'points' => ['OTP limits', 'Per-phone and per-IP limits', 'Phone numbers stored hashed, not as plain text'],
        ],
    ],

    /* 'kit' lists what to switch on first. Every name must be in 'setup' below. */
    'who' => [
        ['title' => 'Indian D2C brands', 'body' => 'Fashion, beauty, food and home brands where most orders are COD. Use OTP to cut fake orders.', 'icon' => 'store', 'kit' => ['COD popup form', 'OTP phone check', 'Fake order protection', 'Prepaid discount']],
        ['title' => 'Stores selling outside India', 'body' => 'Offer a simple COD form with fees and shipping rules. OTP is not used outside India.', 'icon' => 'globe', 'kit' => ['COD popup form', 'COD fee', 'Shipping rules']],
        ['title' => 'Stores with combo pages', 'body' => "Add COD buttons on product pages, combo pages, the cart drawer and your theme's drawer.", 'icon' => 'layers', 'kit' => ['COD popup form', 'Button on product pages', 'Button on combo pages', 'Button in the cart drawer', 'Button in the theme drawer']],
    ],
    'setup' => [
        'COD form and checks' => ['COD popup form', 'OTP phone check', 'Fake order protection'],
        'Fees and shipping'   => ['COD fee', 'Prepaid discount', 'Shipping rules'],
        'COD buttons'         => ['Button on product pages', 'Button on combo pages', 'Button in the cart drawer', 'Button in the theme drawer'],
    ],

    'steps' => [
        ['title' => 'Install BRIX COD', 'body' => 'Add BRIX COD to your Shopify store.', 'icon' => 'store'],
        ['title' => 'Configure your COD form, OTP, fees and shipping', 'body' => 'Pick where the COD button shows, add fees, discounts and shipping rules. Turn on OTP for Indian orders.', 'icon' => 'sliders'],
        ['title' => 'Start receiving and tracking COD orders', 'body' => 'Shoppers order with COD. You track every order in the dashboard.', 'icon' => 'chart'],
    ],

    'faqs' => [
        ['q' => 'What is a COD app for Shopify?', 'a' => 'It is an app that lets shoppers place Cash on Delivery orders through a short form, instead of the full checkout.'],
        ['q' => 'Does OTP work in every country?', 'a' => 'No. OTP phone verification works for Indian phone numbers only. In other countries, shoppers can still use the COD form without OTP.'],
        ['q' => 'Why use OTP for COD orders?', 'a' => 'OTP checks that the phone number is real and belongs to the shopper. This helps cut fake orders and parcels that come back (RTO).'],
        ['q' => 'Can I charge a COD fee?', 'a' => 'Yes. You can add a fixed fee or a percentage of the order.'],
        ['q' => 'Can I give a discount for paying online?', 'a' => 'Yes. You can set a percentage prepaid discount, with a maximum cap.'],
        ['q' => 'Can I hide COD on some products?', 'a' => 'Yes. You choose which products show the COD option.'],
        ['q' => 'Where can the COD button show?', 'a' => 'On product pages, combo pages, the cart drawer and your theme\'s drawer. You can also replace the "Buy it now" button.'],
        ['q' => 'Can I set shipping by PIN code?', 'a' => 'Yes. You can set rules by zone, PIN code, weight or order value.'],
        ['q' => 'Will COD orders show in GA4 and Meta?', 'a' => 'Yes. BRIX COD can send COD order events to GA4 and Meta Pixel.'],
        ['q' => 'How do you stop fake orders?', 'a' => 'OTP for Indian numbers, plus limits per phone number and per IP address.'],
        ['q' => "Is my shoppers' data safe?", 'a' => 'Phone numbers are stored hashed, not as plain text.'],
        ['q' => 'Will COD reduce my returns?', 'a' => 'OTP and prepaid discounts can help. Results depend on your products, prices and shoppers.'],
    ],

    /* Pricing page questions. */
    'pricing_faqs' => [
        ['q' => 'Do paid plans have more features?', 'a' => 'No. Every plan includes every COD feature and unlimited COD orders. Plans differ by monthly price and transaction fee rate.'],
        ['q' => 'How does the transaction fee work?', 'a' => 'Each plan has a transaction fee rate shown on this page. The Free plan has the highest rate, and the Scale plan has no transaction fee.'],
        ['q' => 'Can I pay yearly?', 'a' => 'Yes. Paid plans can be billed monthly or yearly. The yearly price is shown on each plan.', 'needs' => 'annual'],
        ['q' => 'Is there a free plan?', 'a' => 'Yes. The Free plan includes every COD feature and unlimited COD orders.'],
    ],

    'cta' => [
        'title'  => 'Make Every COD Order Count.',                                                                    // brief
        'body'   => 'Give customers a simpler way to order while giving your business better control over COD.',      // brief
        'button' => 'Install BRIX COD Free',
    ],
];
