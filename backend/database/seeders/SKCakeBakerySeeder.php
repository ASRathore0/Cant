<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SKCakeBakerySeeder extends Seeder
{
    /**
     * Run the database seeds for S.K. Cake & Bakery House (Mirganj, Siwan Road).
     */
    public function run(): void
    {
        // 1. Create or update S.K. Cake & Bakery House Canteen Entity
        $canteen = Canteen::updateOrCreate(
            ['slug' => 'sk-cake-bakery'],
            [
                'name' => 'S.K. Cake & Bakery House',
                'page_title' => 'S.K. Cake & Bakery House | Wholesale & Retail Eggless Bakery - Mirganj',
                'tagline' => 'हमारे यहाँ सभी फ्लेवर का केक, पेस्टी, डोनट, ग्लास केक, कप केक बनता है | Wholesale & Retail',
                'logo_url' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=300&q=80',
                'favicon_url' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=64&q=80',
                'primary_color' => '#991B1B', // Deep Crimson Red from shop banner
                'secondary_color' => '#7F1D1D', // Rich Maroon
                'accent_color' => '#FBBF24', // Golden Bakery Accent
                'bg_color' => '#FFFDF9', // Warm Vanilla Cream
                'theme_preset' => 'spice_royale',
                'currency_symbol' => '₹',
                'dietary_type' => 'pure_veg',
                'pure_veg_label' => '100% Pure Veg Eggless Bakery',
                'address' => 'विश्वकर्मा आई.टी.आई के बगल में, सिवान रोड, मीरगंज (Beside Vishwakarma ITI, Siwan Road, Mirganj)',
                'location_landmark' => 'Prop. Rohit Yadav • Beside Vishwakarma ITI, Mirganj',
                'phone' => '+91 77599 57165',
                'whatsapp' => '+91 77599 57165',
                'opening_hours' => '08:00 AM – 10:00 PM (Daily)',
                'hero_heading' => 'S.K. केक एवं बैकरी हाउस',
                'hero_subheading' => 'प्रो. रोहित यादव • हमारे यहाँ सभी फ्लेवर का केक, पेस्टी, डोनट, ग्लास केक, कप केक बनता है। होलसेल एवं खुदरा (Wholesale & Retail) ऑर्डर के लिए संपर्क करें।',
                'hero_badge' => 'Prop. Rohit Yadav • Wholesale & Retail',
                'hero_trio' => [
                    [
                        'name' => 'Chocolate Truffle Cake',
                        'price' => '₹300',
                        'searchTerm' => 'Chocolate',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Strawberry Drip Cake',
                        'price' => '₹280',
                        'searchTerm' => 'Strawberry',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Choco Glazed Donuts',
                        'price' => '₹40',
                        'searchTerm' => 'Donut',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                ],
                'announcement_enabled' => true,
                'announcement_text' => 'नोट: होलसेल एण्ड खुदरा (Wholesale & Retail) सभी फ्लेवर के ताज़ा एगलेस केक, पेस्टी, डोनट, ग्लास केक और कप केक उपलब्ध हैं! ऑर्डर: +91 7759957165 (प्रो. रोहित यादव)',
                'discount_badge_enabled' => true,
                'discount_badge_title' => 'Wholesale & Retail Special',
                'discount_badge_text' => 'Special wholesale rates available for Birthday Parties, Weddings & Retail Shops. Custom theme cakes prepared fresh on order!',
                'qr_target_url' => 'http://localhost:5173/menu?canteen=sk-cake-bakery',
                'billing_enabled' => true,
                'digital_ebill_enabled' => true,
                'whatsapp_billing_enabled' => true,
                'whatsapp_auto_send_enabled' => false,
                'is_active' => true,
                'is_default' => false,
            ]
        );

        // 2. Create or update Manager Account for S.K. Cake & Bakery House
        User::updateOrCreate(
            ['email' => 'skbakery@gmail.com'],
            [
                'name' => 'Rohit Yadav (Manager)',
                'password' => 'Password@123',
                'role' => 'manager',
                'canteen_id' => $canteen->id,
                'email_verified_at' => now(),
            ]
        );

        // 3. Complete Bakery Catalog covering all items featured on the banner
        $menuData = [
            // ---------------------------------------------------------
            // 1. सभी फ्लेवर के केक (Celebration & Flavour Cakes)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'ताज़ा केक - सभी फ्लेवर (Fresh Eggless Cakes)',
                    'slug' => 'fresh-cakes-sk-bakery',
                    'description' => '100% pure veg eggless sponge cakes baked fresh daily in all classic & premium flavours (Half Kg & 1 Kg).',
                    'sort_order' => 1,
                ],
                'items' => [
                    [
                        'name' => 'ब्लैक फॉरेस्ट केक (Black Forest Cake)',
                        'description' => 'Classic layered chocolate sponge filled with whipped vanilla cream, cherry compote, dark chocolate shavings and glazed cherries.',
                        'price' => 280.00,
                        'price_max' => 520.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹280 | 1 Kg ₹520',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'स्ट्रॉबेरी ड्रिप केक (Strawberry Drip Cake)',
                        'description' => 'Soft vanilla sponge frosted with fresh strawberry whipped cream, glossy pink strawberry drip & juicy berry topping.',
                        'price' => 280.00,
                        'price_max' => 520.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹280 | 1 Kg ₹520',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'चॉकलेट ट्रफल केक (Chocolate Truffle Cake)',
                        'description' => 'Rich moist chocolate sponge layered with silky dark chocolate ganache drip and chocolate swirls.',
                        'price' => 300.00,
                        'price_max' => 560.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹300 | 1 Kg ₹560',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'पाइनएप्पल केक (Fresh Pineapple Cake)',
                        'description' => 'Light & fluffy vanilla sponge layered with tangy sweet pineapple crush and smooth fresh cream.',
                        'price' => 250.00,
                        'price_max' => 480.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹250 | 1 Kg ₹480',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1588195538326-c5b1e9f80a1b?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'बटरस्कॉच क्रंच केक (Butterscotch Crunch Cake)',
                        'description' => 'Creamy caramel butterscotch frosted cake loaded with golden praline crunch and caramel drizzle.',
                        'price' => 270.00,
                        'price_max' => 500.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹270 | 1 Kg ₹500',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1542826438-bd32f43d626f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'व्हाइट फॉरेस्ट केक (White Forest Cake)',
                        'description' => 'Delicate vanilla sponge layered with sweet cherries, fresh cream & snow-white chocolate curls.',
                        'price' => 290.00,
                        'price_max' => 540.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹290 | 1 Kg ₹540',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'रेड वेलवेट केक (Red Velvet Cake)',
                        'description' => 'Velvety crimson sponge frosted with smooth cream cheese style whipped icing and red velvet crumbs.',
                        'price' => 350.00,
                        'price_max' => 650.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹350 | 1 Kg ₹650',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1586788680434-30d324b2d46f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'वनीला क्लासिक केक (Classic Vanilla Cake)',
                        'description' => 'Soft, airy traditional vanilla cream cake decorated with colourful birthday sprinkles.',
                        'price' => 240.00,
                        'price_max' => 450.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹240 | 1 Kg ₹450',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'ओरियो चोको क्रंच केक (Oreo Choco Cake)',
                        'description' => 'Cookies-and-cream whipped frosting packed with crushed Oreo biscuits and chocolate ganache.',
                        'price' => 320.00,
                        'price_max' => 600.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹320 | 1 Kg ₹600',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'मैंगो फ्रूट केक (Mango Cream Cake)',
                        'description' => 'Sweet tropical Alphonso mango glaze and whipped cream cake.',
                        'price' => 270.00,
                        'price_max' => 500.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹270 | 1 Kg ₹500',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1627834377411-8da5f4f09de8?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 2. डिज़ाइनर, थीम एवं वेडिंग केक (Designer & Theme Cakes)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'डिज़ाइनर एवं थीम केक (Custom, Kids & Tier Cakes)',
                    'slug' => 'designer-cakes-sk-bakery',
                    'description' => 'Special birthday cartoon cakes, fondant/photo cakes, and grand multi-tier wedding cakes made to order.',
                    'sort_order' => 2,
                ],
                'items' => [
                    [
                        'name' => 'किड्स कार्टून थीम केक (Kids Cartoon / Pony Theme Cake)',
                        'description' => 'Colourful kids birthday theme cake decorated with vibrant rainbow frosting and playful toppers as shown on counter.',
                        'price' => 450.00,
                        'price_max' => 850.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹450 | 1 Kg ₹850',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1558301211-0d8c8ddee6ec?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'डबल टियर / वेडिंग केक (Multi-Tier Wedding & Anniversary Cake)',
                        'description' => 'Elegant multi-tier floral celebration cake for weddings, engagements & grand anniversaries (available in 2 Kg+ custom sizes).',
                        'price' => 1100.00,
                        'price_max' => 2200.00,
                        'price_type' => 'range',
                        'serving_info' => '2 Kg ₹1100 | 3 Kg ₹2200',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1535254973040-607b474cb50d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'कस्टम फोटो प्रिंट केक (Edible Photo Print Cake)',
                        'description' => 'Personalized edible photo print cake customized with your favourite family or birthday photo.',
                        'price' => 450.00,
                        'price_max' => 800.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹450 | 1 Kg ₹800',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1562440499-64c9a111f713?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'फ्लोरल ड्रीम केक (Floral & Anniversary Heart Cake)',
                        'description' => 'Heart-shaped romantic red/pink rosette cake specially crafted for anniversaries and engagements.',
                        'price' => 350.00,
                        'price_max' => 650.00,
                        'price_type' => 'range',
                        'serving_info' => 'Half Kg ₹350 | 1 Kg ₹650',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1519340333755-56e9c1d04579?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 3. पेस्ट्री (Fresh Cream Pastries)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'ताज़ा पेस्ट्री (Fresh Pastries)',
                    'slug' => 'pastries-sk-bakery',
                    'description' => 'Soft single-serve eggless cream pastry slices across all popular bakery flavours.',
                    'sort_order' => 3,
                ],
                'items' => [
                    [
                        'name' => 'ब्लैक फॉरेस्ट पेस्ट्री (Black Forest Pastry)',
                        'description' => 'Rich chocolate sponge slice layered with cherry filling, whipped cream and dark chocolate curls.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'चॉकलेट ट्रफल पेस्ट्री (Chocolate Truffle Pastry)',
                        'description' => 'Dense chocolate cake slice glazed with thick melted dark chocolate ganache.',
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'पाइनएप्पल पेस्ट्री (Pineapple Pastry)',
                        'description' => 'Light vanilla sponge slice topped with sweet pineapple tidbits and fresh cream.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'बटरस्कॉच पेस्ट्री (Butterscotch Pastry)',
                        'description' => 'Crunchy caramel praline and butterscotch cream pastry slice.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'स्ट्रॉबेरी पेस्ट्री (Strawberry Pastry)',
                        'description' => 'Fruity pink strawberry cream layered pastry slice.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'रेड वेलवेट पेस्ट्री (Red Velvet Pastry)',
                        'description' => 'Rich red velvet slice layered with smooth cream frosting.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1616541823729-00fe0aacd32c?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 4. ग्लास केक (Glass Cakes & Jar Cakes)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'ग्लास केक (Glass Cakes / Jar Cakes)',
                    'slug' => 'glass-cakes-sk-bakery',
                    'description' => 'Trendy layered sponge, cream & chocolate mousse served chilled in transparent glasses.',
                    'sort_order' => 4,
                ],
                'items' => [
                    [
                        'name' => 'चॉकलेट फज ग्लास केक (Chocolate Fudge Glass Cake)',
                        'description' => 'Gooey chocolate sponge layered with warm fudge ganache, whipped cream and choco chips in a glass.',
                        'price' => 60.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'रेड वेलवेट ग्लास केक (Red Velvet Glass Cake)',
                        'description' => 'Layered crimson velvet cake crumbs and cream frosting served chilled in a clear dessert glass.',
                        'price' => 70.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1586788680434-30d324b2d46f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'ओरियो क्रीम ग्लास केक (Oreo Choco Glass Cake)',
                        'description' => 'Crunchy Oreo layers alternating with velvety cream mousse and dark cocoa.',
                        'price' => 65.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'स्ट्रॉबेरी डिलाइट ग्लास केक (Strawberry Delight Glass Cake)',
                        'description' => 'Fresh strawberry compote swirled with vanilla cake and light cream.',
                        'price' => 60.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 5. कप केक (Cup Cakes)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'कप केक (Cup Cakes)',
                    'slug' => 'cup-cakes-sk-bakery',
                    'description' => 'Cute frosted cupcakes topped with whipped cream swirls, sprinkles & chocolate drops.',
                    'sort_order' => 5,
                ],
                'items' => [
                    [
                        'name' => 'चोको चिप कप केक (Choco Chip Cupcake)',
                        'description' => 'Soft chocolate muffin crowned with rich chocolate swirl frosting and choco chips.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'वनीला स्प्रिंकल्स कप केक (Vanilla Rainbow Cupcake)',
                        'description' => 'Butter vanilla cupcake topped with fluffy cream swirl and rainbow sugar sprinkles.',
                        'price' => 25.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1587668178277-295251f900ce?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'स्ट्रॉबेरी स्वर्ल कप केक (Strawberry Cream Cupcake)',
                        'description' => 'Pink strawberry frosted cupcake perfect for kids and parties.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'रेड वेलवेट कप केक (Red Velvet Cupcake)',
                        'description' => 'Classic crimson velvet mini cake crowned with pure white cream frosting.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1614707267537-b85aaf00c4b7?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'असॉर्टेड कप केक बॉक्स (Assorted Cupcakes Gift Box)',
                        'description' => 'Box of 6 mixed flavour freshly frosted cupcakes (Chocolate, Vanilla, Strawberry & Red Velvet).',
                        'price' => 160.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Box of 6 Pcs',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 6. डोनट्स (Fresh Donuts)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'डोनट्स (Fresh Glazed & Frosted Donuts)',
                    'slug' => 'donuts-sk-bakery',
                    'description' => 'Soft, pillowy freshly glazed eggless donuts dipped in dark chocolate, strawberry and sprinklers.',
                    'sort_order' => 6,
                ],
                'items' => [
                    [
                        'name' => 'डार्क चॉकलेट डोनट (Dark Chocolate Glazed Donut)',
                        'description' => 'Soft ring donut dipped in glossy Belgian dark chocolate glaze with choco sprinkles.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'स्ट्रॉबेरी स्प्रिंकल डोनट (Strawberry Frosting Donut)',
                        'description' => 'Pink strawberry frosted ring donut topped with colourful confetti sprinkles.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1527515545081-5db817172677?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'व्हाइट चॉकलेट डोनट (White Choco Cream Donut)',
                        'description' => 'Sweet creamy white chocolate glaze finished with dark cocoa drizzle.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1514517220017-8ce97a34a7b6?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'चोको फिल्ड बॉम्बे डोनट (Choco Filled Donut)',
                        'description' => 'Rich pillowy donut stuffed inside with velvety melted chocolate hazelnut cream.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Piece',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1626094309830-abbb0c99da4a?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'डोनट्स पार्टी बॉक्स (Assorted Donuts Box of 4)',
                        'description' => '4 assorted glazed and sprinkled donuts packed fresh for gifting & retail.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Box of 4 Pcs',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 7. होलसेल एवं पार्टी कॉम्बो (Wholesale & Party Specials)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'होलसेल एवं पार्टी पैक्स (Wholesale & Party Packs)',
                    'slug' => 'wholesale-party-sk-bakery',
                    'description' => 'Bulk wholesale packs for retail shops, birthday events, school functions & celebrations.',
                    'sort_order' => 7,
                ],
                'items' => [
                    [
                        'name' => 'होलसेल पेस्ट्री बॉक्स (Wholesale Pastry Pack - 12 Pcs)',
                        'description' => 'Bulk box of 12 assorted fresh pastries (Pineapple, Black Forest, Chocolate, Butterscotch) at special wholesale rate.',
                        'price' => 320.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Wholesale Tray (12 Pcs)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'होलसेल डोनट व कप केक पैक (Party Donuts & Cupcakes Combo)',
                        'description' => '6 fresh glazed donuts + 6 assorted cupcakes tray for birthday parties and shop supply.',
                        'price' => 350.00,
                        'price_type' => 'fixed',
                        'serving_info' => '12 Pcs Party Tray',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1519869325930-281384150729?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'पार्टी पॉपर, मोमबत्ती व बर्थडे कॉम्बो (Birthday Candles & Celebration Kit)',
                        'description' => 'Sparkle candle, Happy Birthday cake topper, party knife & snow spray accessory pack.',
                        'price' => 100.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Complete Party Kit',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=600&q=80',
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
