<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NehaSweetsSeeder extends Seeder
{
    /**
     * Run the database seeds for Neha Sweets & Makhan Bhog (JP Chowk, Mirganj, Bihar).
     */
    public function run(): void
    {
        // 1. Create or update Neha Sweets & Makhan Bhog Canteen Entity
        $canteen = Canteen::updateOrCreate(
            ['slug' => 'neha-sweets-makhan-bhog'],
            [
                'name' => 'Neha Sweets & Makhan Bhog',
                'page_title' => 'Neha Sweets & Makhan Bhog | Sweets & Cake Shop - Mirganj, Bihar',
                'tagline' => 'Pure Desi Ghee Mithai, Makhan Bhog, Bengali Sweets & Fresh Celebration Cakes',
                'logo_url' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=300&q=80',
                'favicon_url' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=64&q=80',
                'primary_color' => '#9A3412', // Rich Saffron Burnt Amber
                'secondary_color' => '#7C2D12', // Deep Sweet House Maroon
                'accent_color' => '#F59E0B', // Golden Makhan Saffron
                'bg_color' => '#FFFDF7', // Pure Milk Cream
                'theme_preset' => 'amber',
                'currency_symbol' => '₹',
                'dietary_type' => 'pure_veg',
                'pure_veg_label' => '100% Pure Vegetarian Mithai & Eggless Bakery',
                'address' => 'Railway Station Road, JP Chowk, Mirganj, Bihar 841438',
                'location_landmark' => 'JP Chowk, Railway Station Road, Mirganj (4.7★)',
                'phone' => '+91 91621 32243',
                'whatsapp' => '+91 91621 32243',
                'opening_hours' => '06:00 AM – 10:00 PM (Everyday)',
                'hero_heading' => 'Neha Sweets & Makhan Bhog',
                'hero_subheading' => 'Serving Railway Station Road, JP Chowk, Mirganj (Bihar) since morning 6 AM to 10 PM! Famous for fresh Makhan Bhog, hot Rasgulla & Gulab Jamun, Desi Ghee Laddoo, Bengali Mithai, Snacks & Custom Eggless Cakes.',
                'hero_badge' => '4.7★ Rated • JP Chowk, Mirganj',
                'hero_trio' => [
                    [
                        'name' => 'Makhan Bhog Special',
                        'price' => '₹360',
                        'searchTerm' => 'Makhan',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Hot Gulab Jamun & Rasgulla',
                        'price' => '₹240',
                        'searchTerm' => 'Gulab',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => true,
                    ],
                    [
                        'name' => 'Fresh Eggless Cakes',
                        'price' => '₹260',
                        'searchTerm' => 'Cake',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                ],
                'announcement_enabled' => true,
                'announcement_text' => 'Open Daily 6:00 AM – 10:00 PM at JP Chowk, Railway Station Road, Mirganj (Bihar). Fresh Makhan Bhog, Desi Sweets, Snacks & Birthday Cakes available. WhatsApp Order: +91 91621 32243!',
                'discount_badge_enabled' => true,
                'discount_badge_title' => 'Festive & Wedding Orders',
                'discount_badge_text' => 'Fresh Mithai gift boxes, Makhan Bhog bhaji boxes & custom birthday cakes ready on order. Call/WhatsApp: 91621 32243.',
                'qr_target_url' => 'http://localhost:5173/menu?canteen=neha-sweets-makhan-bhog',
                'billing_enabled' => true,
                'digital_ebill_enabled' => true,
                'whatsapp_billing_enabled' => true,
                'whatsapp_auto_send_enabled' => false,
                'is_active' => true,
                'is_default' => false,
            ]
        );

        // 2. Create or update Manager Account for Neha Sweets & Makhan Bhog
        User::updateOrCreate(
            ['email' => 'nehasweets@gmail.com'],
            [
                'name' => 'Neha Sweets Manager',
                'password' => 'Password@123',
                'role' => 'manager',
                'canteen_id' => $canteen->id,
                'email_verified_at' => now(),
            ]
        );

        // 3. Sweets, Makhan Bhog, Snacks & Cakes Catalog
        $menuData = [
            // ---------------------------------------------------------
            // 1. माखन भोग एवं देसी घी स्पेशल (Signature Makhan Bhog & Milk Sweets)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'माखन भोग एवं खोया स्पेशल (Makhan Bhog & Khoya Sweets)',
                    'slug' => 'makhan-bhog-neha-sweets',
                    'description' => 'Signature creamy Makhan Bhog, fresh khoya pedas, kalakand and traditional Bihar & Banarasi mithai.',
                    'sort_order' => 1,
                ],
                'items' => [
                    [
                        'name' => 'स्पेशल माखन भोग (Special Makhan Bhog)',
                        'description' => 'House signature melt-in-the-mouth creamy milk mithai delicately flavoured with green cardamom and saffron.',
                        'price' => 180.00,
                        'price_max' => 360.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹180 | 1 Kg ₹360',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'मिल्क केक / कलाकंद (Fresh Kalakand / Milk Cake)',
                        'description' => 'Slow-caramelized grainy milk fudge rich in pure milk solids and cardamom aroma.',
                        'price' => 220.00,
                        'price_max' => 420.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹220 | 1 Kg ₹420',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'मलाई पेड़ा / केसर पेड़ा (Malai & Kesar Peda)',
                        'description' => 'Rich creamy mawa pedas infused with Kashmiri saffron strands and pistachio slivers.',
                        'price' => 200.00,
                        'price_max' => 380.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹200 | 1 Kg ₹380',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'खोया बर्फी (Plain & Kaju Khoya Barfi)',
                        'description' => 'Smooth velvety milk fudge topped with silver varq and chopped dry fruits.',
                        'price' => 200.00,
                        'price_max' => 400.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹200 | 1 Kg ₹400',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'काजू कतली (Royal Kaju Katli)',
                        'description' => 'Classic diamond-cut cashew fudge made from premium whole Goa cashews and fine sugar.',
                        'price' => 420.00,
                        'price_max' => 820.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹420 | 1 Kg ₹820',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 2. छैना एवं बंगाली मिठाई (Chhena, Rasgulla & Bengali Sweets)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'रसगुल्ला, गुलाब जामुन एवं बंगाली मिठाई (Syrup & Bengali Sweets)',
                    'slug' => 'bengali-syrup-sweets-neha-sweets',
                    'description' => 'Spongy chhena rasgulla, warm gulab jamun, creamy rasmalai and assorted Bengali cham-cham displayed fresh at counter.',
                    'sort_order' => 2,
                ],
                'items' => [
                    [
                        'name' => 'स्पंज रसगुल्ला (White Sponge Rasgulla)',
                        'description' => 'Soft, juicy fresh cottage cheese dumplings poached in light crystal sugar syrup.',
                        'price' => 130.00,
                        'price_max' => 240.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹130 | 1 Kg ₹240 (₹15/Pc)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'गरमा-गरम गुलाब जामुन (Hot Gulab Jamun)',
                        'description' => 'Golden-brown khoya dumplings deep fried in pure ghee and soaked in warm cardamom rose syrup.',
                        'price' => 140.00,
                        'price_max' => 260.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹140 | 1 Kg ₹260 (₹15/Pc)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'काला जामुन (Khoya Kala Jamun)',
                        'description' => 'Rich caramelized dark khoya jamun stuffed with dry fruits and green cardamom.',
                        'price' => 150.00,
                        'price_max' => 280.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹150 | 1 Kg ₹280',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'केसर रसमलाई (Kesar Rasmalai)',
                        'description' => 'Chilled flattened chhena patties soaked in thick saffron-pistachio rabri milk.',
                        'price' => 45.00,
                        'price_max' => 85.00,
                        'price_type' => 'range',
                        'serving_info' => '1 Pc ₹45 | 2 Pcs Plate ₹85',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'बंगाली चमचम एवं मलाई चाप (Bengali Cham-Cham & Malai Chap)',
                        'description' => 'Cream-stuffed colourful Bengali chhena treats rolled in coconut powder and mawa.',
                        'price' => 180.00,
                        'price_max' => 340.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹180 | 1 Kg ₹340',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 3. लड्डू एवं पारंपरिक मिठाई (Laddoo & Traditional Mithai)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'लड्डू एवं पारंपरिक मिठाई (Laddoo & Festive Mithai)',
                    'slug' => 'laddoo-festive-neha-sweets',
                    'description' => 'Motichoor, Besan, Gond Laddoo, Soan Papdi & Deshi Ghee festive sweets.',
                    'sort_order' => 3,
                ],
                'items' => [
                    [
                        'name' => 'मोतीचूर लड्डू (Motichoor Laddoo)',
                        'description' => 'Fine saffron-infused boondi pearls studded with melon seeds, ideal for puja & celebrations.',
                        'price' => 140.00,
                        'price_max' => 260.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹140 | 1 Kg ₹260',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'बेसन लड्डू (Desi Ghee Besan Laddoo)',
                        'description' => 'Slow-roasted chickpea flour laddoos bound in pure desi ghee with crushed almonds and cardamom.',
                        'price' => 180.00,
                        'price_max' => 340.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹180 | 1 Kg ₹340',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'मखाना एवं गोंद लड्डू (Dry Fruit Gond Laddoo)',
                        'description' => 'Wholesome roasted edible gum, makhana, cashew and almond winter laddoos.',
                        'price' => 260.00,
                        'price_max' => 500.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹260 | 1 Kg ₹500',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'लच्छा सोन पापड़ी (Flaky Soan Papdi)',
                        'description' => 'Crisp, airy melt-in-the-mouth golden flaky sweet topped with pistachios.',
                        'price' => 150.00,
                        'price_max' => 280.00,
                        'price_type' => 'range',
                        'serving_info' => '500g ₹150 | 1 Kg ₹280',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 4. फ्रेश एगलेस केक एवं पेस्ट्री (Cakes & Pastries as shown in showcase)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'ताज़ा केक एवं पेस्ट्री (Celebration Cakes & Pastries)',
                    'slug' => 'cakes-pastries-neha-sweets',
                    'description' => 'Freshly frosted eggless birthday, anniversary & drip cakes displayed in our chilled bakery counter.',
                    'sort_order' => 4,
                ],
                'items' => [
                    [
                        'name' => 'पाइनएप्पल केक (Golden Pineapple Cream Cake)',
                        'description' => 'Bright yellow-glazed pineapple cream sponge cake with cherry topping as featured in our counter showcase.',
                        'price' => 260.00,
                        'price_max' => 490.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹260 | 1 Kg ₹490',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'चॉकलेट ड्रिप ट्रफल केक (Dark Choco Drip Cake)',
                        'description' => 'Velvety chocolate cream cake finished with glossy chocolate ganache drips & green/choco rosettes.',
                        'price' => 300.00,
                        'price_max' => 560.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹300 | 1 Kg ₹560',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'बटरस्कॉच कैरामेल ड्रिप केक (Butterscotch Caramel Cake)',
                        'description' => 'White cream cake drizzled with golden butterscotch caramel ribbons and crisp praline nuts.',
                        'price' => 280.00,
                        'price_max' => 520.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹280 | 1 Kg ₹520',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1542826438-bd32f43d626f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'ब्लैक फॉरेस्ट केक (Black Forest Cream Cake)',
                        'description' => 'Chocolate & whipped cream layered cake topped with juicy cherries and grated dark chocolate.',
                        'price' => 280.00,
                        'price_max' => 520.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹280 | 1 Kg ₹520',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'वनीला फ्रूट स्प्रिंकल केक (Vanilla Celebration Cake)',
                        'description' => 'Light vanilla cream birthday cake topped with colourful sugar sprinkles and cherry decor.',
                        'price' => 250.00,
                        'price_max' => 460.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹250 | 1 Kg ₹460',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'असॉर्टेड फ्रेश पेस्ट्री (Assorted Fresh Cream Pastry)',
                        'description' => 'Single-serve fresh cake slice in Pineapple, Chocolate Truffle, Black Forest or Butterscotch.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 5. सुबह का नाश्ता, चाट एवं स्नैक्स (Hot Snacks & Morning Nashta)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'गरमा-गरम स्नैक्स एवं सुबह का नाश्ता (Morning Nashta & Snacks)',
                    'slug' => 'snacks-nashta-neha-sweets',
                    'description' => 'Freshly fried crispy snacks & breakfast delights starting from 6:00 AM daily.',
                    'sort_order' => 5,
                ],
                'items' => [
                    [
                        'name' => 'खस्ता समोसा (Crispy Aloo Samosa)',
                        'description' => 'Hot flaky golden samosas filled with spiced potatoes, green peas & roasted coriander seeds, served with chutney.',
                        'price' => 15.00,
                        'price_max' => 30.00,
                        'price_type' => 'range',
                        'serving_info' => '1 Pc ₹15 | 2 Pcs Plate ₹30',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'दाल कचौड़ी एवं सब्जी (Khasta Kachori Sabji)',
                        'description' => 'Flaky lentil-stuffed kachoris served with hot spiced aloo curry and tamarind chutney.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '2 Pcs Plate',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'समोसा छोले चाट (Samosa Chole Chaat)',
                        'description' => 'Crushed hot samosas topped with spicy chickpea chole, cool dahi, tamarind-mint chutneys and crunchy sev.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Full Plate',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'पनीर पकौड़ा / ब्रेड पकौड़ा (Paneer Bread Pakoda)',
                        'description' => 'Crispy gram-flour battered stuffed paneer sandwich pakoda served piping hot with green chutney.',
                        'price' => 25.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'देसी घी जलेबी (Crispy Desi Ghee Jalebi)',
                        'description' => 'Hot morning saffron-syrup soaked crisp jalebis served from 6:00 AM.',
                        'price' => 60.00,
                        'price_max' => 220.00,
                        'price_type' => 'range',
                        'serving_info' => '250g ₹60 | 1 Kg ₹220',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1605197161470-5b012a460417?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],
        ];

        // 4. Safely seed categories & items without deleting existing data
        foreach ($menuData as $data) {
            $catInfo = $data['category'];
            $catSlug = Str::slug($catInfo['slug']);

            $category = Category::updateOrCreate(
                [
                    'canteen_id' => $canteen->id,
                    'slug' => $catSlug,
                ],
                [
                    'name' => $catInfo['name'],
                    'description' => $catInfo['description'],
                    'sort_order' => $catInfo['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($data['items'] as $itemIdx => $itemInfo) {
                $itemSlug = Str::slug($canteen->slug . '-' . $category->slug . '-' . $itemInfo['name']);

                MenuItem::updateOrCreate(
                    [
                        'canteen_id' => $canteen->id,
                        'slug' => $itemSlug,
                    ],
                    [
                        'category_id' => $category->id,
                        'name' => $itemInfo['name'],
                        'description' => $itemInfo['description'],
                        'price_type' => $itemInfo['price_type'] ?? 'fixed',
                        'price' => $itemInfo['price'],
                        'price_max' => $itemInfo['price_max'] ?? null,
                        'pricing_note' => $itemInfo['pricing_note'] ?? null,
                        'serving_info' => $itemInfo['serving_info'] ?? null,
                        'is_available' => true,
                        'is_featured' => $itemInfo['is_featured'] ?? false,
                        'image_path' => $itemInfo['image_path'] ?? null,
                        'sort_order' => $itemIdx + 1,
                    ]
                );
            }
        }
    }
}
