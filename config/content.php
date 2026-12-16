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
            ['title' => 'Make COD easy', 'body' => 'A short popup form, right on the product page or cart. No long checkout.', 'icon' => 'zap', 'sprite' => 'popup'],
            ['title' => 'Check the phone number first', 'body' => "In India, an OTP is sent to the shopper's phone. The order is placed only after they enter it.", 'icon' => 'shield', 'sprite' => 'otp'],
            ['title' => 'Nudge shoppers to pay online', 'body' => 'Show a prepaid discount, so more shoppers pay before delivery.', 'icon' => 'percent', 'sprite' => 'coin'],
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
        /* The battle. Same order as 'traditional': character, powers that beat it (the first is the main one), hint. */
        'foes'   => [
            ['sprite' => 'ghost', 'beats' => [0, 1], 'hint' => 'Something has to spot repeat orders.'],
            ['sprite' => 'phone', 'beats' => [1], 'hint' => 'The number needs a check before the order is placed.'],
            ['sprite' => 'pin', 'beats' => [2, 4], 'hint' => 'The shopper should look over the address before ordering.'],
            ['sprite' => 'returned', 'beats' => [3, 1], 'hint' => 'Give shoppers a reason to pay before delivery.'],
            ['sprite' => 'paperwork', 'beats' => [4], 'hint' => 'The form needs to be a lot shorter.'],
        ],
        'powers' => [
            ['title' => 'Order limits', 'body' => 'Per-phone and per-IP limits stop repeat orders.', 'sprite' => 'shield'],
            ['title' => 'OTP check', 'body' => 'In India, the order is placed only after the shopper enters the OTP.', 'sprite' => 'otp'],
            ['title' => 'Order review', 'body' => 'Shoppers check their address and order before they place it.', 'sprite' => 'house'],
            ['title' => 'Prepaid discount', 'body' => 'Show a prepaid discount, so more shoppers pay before delivery.', 'sprite' => 'coin'],
            ['title' => 'One quick popup', 'body' => 'Phone, address and order review in one short form. No long checkout.', 'sprite' => 'popup'],
        ],
    ],

    /* The 12 features, in the original order. `desc` is verbatim. */
    'features' => [
        'popup' => [
            'sprite' => 'popup', 'name' => 'COD Popup Form', 'icon' => 'cursor',
            'desc' => 'Phone, address and order review in one quick popup. The order is created in Shopify as Cash on Delivery.',
            'points' => ['Phone, address and order review in one popup', 'Order created in Shopify as Cash on Delivery', 'No long checkout for shoppers'],
        ],
        'otp' => [
            'sprite' => 'otp', 'name' => 'OTP Phone Verification', 'icon' => 'shield', 'chip' => 'India (+91) only',
            'desc' => 'A one-time SMS code confirms the number before the order is placed.',
            'points' => ['One-time code sent by SMS', 'Order placed only after the code is entered', 'Works for Indian phone numbers only'],
        ],
        'buttons' => [
            'sprite' => 'press', 'name' => 'COD Buttons Everywhere', 'icon' => 'layers',
            'desc' => 'Product pages, combo pages, cart drawer and theme drawer. Each with its own look. Replace "Buy it now" if you like.',
            'points' => ['Product pages and combo pages', 'Cart drawer and theme drawer', 'Each placement with its own look', 'Optional "Buy it now" replacement'],
        ],
        'fees' => [
            'sprite' => 'tag', 'name' => 'COD Fee and Discounts', 'icon' => 'tag',
            'desc' => 'Fixed or percentage COD fee, cart discounts, and coupon codes with a cap.',
            'points' => ['Fixed or percentage COD fee', 'Cart discounts', 'Coupon codes with a cap'],
        ],
        'shipping' => [
            'sprite' => 'courier', 'name' => 'Dynamic Shipping', 'icon' => 'truck',
            'desc' => 'Zones, PIN code rules, weight or value rates, delivery dates and time slots.',
            'points' => ['Shipping zones', 'PIN code rules', 'Weight or order value rates', 'Delivery dates and time slots'],
        ],
        'products' => [
            'sprite' => 'shirt', 'name' => 'Pick COD Products', 'icon' => 'package', 'alias' => 'Product-level COD controls',
            'desc' => 'Choose which products show COD. Allow COD on Shopify Unlisted products too.',
            'points' => ['Choose which products show COD', 'Hide COD on the rest', 'Allow COD on Shopify Unlisted products'],
        ],
        'paycards' => [
            'sprite' => 'card', 'name' => 'Pay Online or COD Cards', 'icon' => 'card',
            'desc' => 'Two clear cards on the product page, with your prepaid discount on Pay Online.',
            'points' => ['Two clear cards on the product page', 'Your prepaid discount shown on Pay Online'],
        ],
        'prepaid' => [
            'sprite' => 'coin', 'name' => 'Prepaid Discount', 'icon' => 'percent',
            'desc' => 'Percentage off for paying online. Shopify Function or show-only mode. Shiprocket prepaid code support.',
            'points' => ['Percentage off for paying online, with a maximum cap', 'Shopify Function or show-only mode', 'Shiprocket prepaid code support'],
        ],
        'analytics' => [
            'sprite' => 'signal', 'name' => 'GA4 and Meta Tracking', 'icon' => 'activity',
            'desc' => 'Send COD orders to GA4 and Meta Pixel from the browser and the server.',
            'points' => ['COD order events to GA4', 'COD order events to Meta Pixel', 'Sent from the browser and the server'],
        ],
        'status' => [
            'sprite' => 'parcel', 'name' => 'Order Status Tracking', 'icon' => 'route',
            'desc' => 'Shipped, delivered, RTO, cancelled and refunded, updated by webhook.',
            'points' => ['Shipped and delivered', 'RTO, cancelled and refunded', 'Updated by webhook'],
        ],
        'dashboard' => [
            'sprite' => 'chart', 'name' => 'COD Dashboard', 'icon' => 'chart',
            'desc' => "Orders, a chart, a shipping card and a date filter in your shop's time zone.",
            'points' => ['COD orders and a chart', 'A shipping card', "Date filter in your shop's time zone"],
        ],
        'protection' => [
            'sprite' => 'shield', 'name' => 'Fake Order Protection', 'icon' => 'lock',
            'desc' => 'OTP limits, per-phone and per-IP limits. Phone numbers stored hashed.',
            'points' => ['OTP limits', 'Per-phone and per-IP limits', 'Phone numbers stored hashed, not as plain text'],
        ],
    ],

    'who' => [
        ['title' => 'Indian D2C brands', 'body' => 'Fashion, beauty, food and home brands where most orders are COD. Use OTP to cut fake orders.', 'icon' => 'store', 'tag' => 'OTP on', 'sprite' => 'shirt', 'kit' => ['OTP phone check', 'Fake order protection', 'Prepaid discount']],
        ['title' => 'Stores selling outside India', 'body' => 'Offer a simple COD form with fees and shipping rules. OTP is not used outside India.', 'icon' => 'globe', 'tag' => 'No OTP', 'sprite' => 'globe', 'kit' => ['COD popup form', 'COD fee', 'Shipping rules']],
        ['title' => 'Stores with combo pages', 'body' => "Add COD buttons on product pages, combo pages, the cart drawer and your theme's drawer.", 'icon' => 'layers', 'tag' => 'Every placement', 'sprite' => 'stack', 'kit' => ['Product pages', 'Combo pages', 'Cart drawer', 'Theme drawer']],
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

    /* Site-wide game: levels and quests. Progress lives in the visitor's browser only. */
    'quest' => [
        'levels' => [['COD Beginner', 0], ['Order Protector', 150], ['Conversion Optimizer', 400], ['COD Growth Master', 750]],
        // [id, label, link, how many, XP each, or the most you can earn]
        'list' => [
            ['wave', 'Clear a wave of fake orders', '/#play', 1, 60],
            ['foe', 'Beat the five COD problems', '/#problem', 5, 20],
            ['item', 'Collect all 12 features', '/#product', 12, 10],
            ['mission', 'Finish the five missions', '/#challenge', 5, 123],
            ['stop', 'Drive to all three stops', '/#how', 3, 20],
            ['calc', 'Run your own numbers', '/#calculator', 1, 40],
            ['read', 'Read a guide to the end', '/blog', 1, 40],
        ],
    ],

    'cta' => [
        'title'  => 'Make Every COD Order Count.',                                                                    // brief
        'body'   => 'Give customers a simpler way to order while giving your business better control over COD.',      // brief
        'button' => 'Install BRIX COD Free',
    ],
];
