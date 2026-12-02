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

    'ticker' => [
        'COD popup form', 'OTP for +91 numbers', 'COD fee or discount', 'PIN code shipping rules',
        'Prepaid discount', 'Pay Online or COD cards', 'GA4 and Meta Pixel events', 'Order status by webhook',
        'Per-phone and per-IP limits', 'Phone numbers stored hashed', 'Delivery dates and time slots', 'Buy it now replacement',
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
        'brix' => [
            ['title' => 'OTP verification', 'body' => 'In India, the order is placed only after the shopper enters the OTP.', 'icon' => 'shield'],
            ['title' => 'Simple checkout', 'body' => 'Phone, address and order review in one quick popup.', 'icon' => 'zap'],
            ['title' => 'Shipping rules', 'body' => 'Rates by zone, PIN code, weight or order value.', 'icon' => 'truck'],
            ['title' => 'Prepaid incentives', 'body' => 'Show a prepaid discount, so more shoppers pay before delivery.', 'icon' => 'percent'],
            ['title' => 'Order tracking', 'body' => 'Track every COD order from placed to delivered or returned.', 'icon' => 'route'],
        ],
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

    'who' => [
        ['title' => 'Indian D2C brands', 'body' => 'Fashion, beauty, food and home brands where most orders are COD. Use OTP to cut fake orders.', 'icon' => 'store', 'tag' => 'OTP on'],
        ['title' => 'Stores selling outside India', 'body' => 'Offer a simple COD form with fees and shipping rules. OTP is not used outside India.', 'icon' => 'globe', 'tag' => 'No OTP'],
        ['title' => 'Stores with combo pages', 'body' => "Add COD buttons on product pages, combo pages, the cart drawer and your theme's drawer.", 'icon' => 'layers', 'tag' => 'Every placement'],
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

    /* Pricing questions, from the BRIX COD app's plan page. */
    'pricing_faqs' => [
        ['q' => 'Do paid plans have more features?', 'a' => 'No. Every plan has every COD feature. Plans differ only in how many COD orders a month they include.'],
        ['q' => 'What happens if I go past my plan\'s limit?', 'a' => 'The COD button pauses on your storefront until the 1st of next month, or until you pick a bigger plan.'],
        ['q' => 'Can I pay yearly?', 'a' => 'Yes. Paid plans can be billed monthly or yearly. The yearly price is shown on each plan.', 'needs' => 'annual'],
        ['q' => 'Is there a free plan?', 'a' => 'Yes. The Free plan has every COD feature and includes up to {free_limit} COD orders a month.', 'needs' => 'free'],
    ],

    'cta' => [
        'title'  => 'Make Every COD Order Count.',                                                                    // brief
        'body'   => 'Give customers a simpler way to order while giving your business better control over COD.',      // brief
        'button' => 'Install BRIX COD Free',
    ],
];
