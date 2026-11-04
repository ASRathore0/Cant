<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ThreeBeansSeeder extends Seeder
{
    /**
     * Run the database seeds for Three Beans Café & Coffee House.
     */
    public function run(): void
    {
        // 1. Create or update Three Beans Canteen Entity
        $canteen = Canteen::updateOrCreate(
            ['slug' => 'three-beans'],
            [
                'name' => 'Three Beans Café & Coffee House',
                'page_title' => 'Three Beans Café & Coffee House | Specialty Cold Brews, Matcha, Shakes & Bites',
                'tagline' => 'Good Drinks = Better Vibes | Rich Flavours, Better Days ♡',
                'logo_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=300&q=80',
                'favicon_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=64&q=80',
                'primary_color' => '#38220F', // Rich Dark Roasted Espresso Brown
                'secondary_color' => '#543310', // Warm Mocha
                'accent_color' => '#D4A373', // Caramel Crema Amber
                'bg_color' => '#FDFBF7', // Artisan Cream Parchment
                'theme_preset' => 'amber',
                'dietary_type' => 'pure_veg',
                'pure_veg_label' => '100% Pure Vegetarian Café',
                'address' => 'Three Beans Café • Coffee House (Est. 2021) | Specialty Coffee Bar & Bites',
                'location_landmark' => 'Near Central Promenade • Est. 2021',
                'phone' => '+91 98765 43210',
                'whatsapp' => '+91 98765 43210',
                'opening_hours' => '10:00 AM – 11:00 PM (Daily)',
                'hero_heading' => 'Three Beans Café • Coffee House',
                'hero_subheading' => 'Chilled Coffee, Happier You ♡ Specialty Handcrafted Cold Coffees, Silky Iced Lattes, Ceremonial Japanese Matcha, Thick Velvet Shakes, Zesty Mojitos & Hot Steamed Momos. Give your coffee the superpower ... one sip at a time ♡',
                'hero_badge' => 'Est. 2021 • Craft Brews',
                'hero_trio' => [
                    [
                        'name' => 'Biscoff Cold Coffee',
                        'price' => '₹100',
                        'searchTerm' => 'cold coffee',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Ceremonial Matcha',
                        'price' => '₹150',
                        'searchTerm' => 'matcha latte',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Oreo Velvet Shake',
                        'price' => '₹120',
                        'searchTerm' => 'chocolate shake',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                ],
                'announcement_enabled' => true,
                'announcement_text' => 'Welcome to Three Beans Café! Good Drinks = Better Vibes ♡ Handcrafted Cold Brews, Matcha, Shakes & Momos. Dine-in & Takeaway open everyday!',
                'discount_badge_enabled' => true,
                'discount_badge_title' => 'Cafe Special Vibes',
                'discount_badge_text' => 'Pair your favorite Cold Coffee or Shake with hot Steamed Momos for the ultimate cafe combo!',
                'qr_target_url' => 'http://localhost:5173/menu?canteen=three-beans',
                'billing_enabled' => true,
                'digital_ebill_enabled' => true,
                'whatsapp_billing_enabled' => true,
                'whatsapp_auto_send_enabled' => false,
                'is_active' => true,
                'is_default' => false,
            ]
        );

        // 2. Create or update Manager Account for Three Beans
        User::updateOrCreate(
            ['email' => 'threebeans@gmail.com'],
            [
                'name' => 'Three Beans Manager',
                'password' => 'Password@123',
                'role' => 'manager',
                'canteen_id' => $canteen->id,
                'email_verified_at' => now(),
            ]
        );

        // 3. Complete Categories and Items from both physical menu boards
        $menuData = [
            // ---------------------------------------------------------
            // 1. COFFEE (Chilled Coffee, Happier You ♡)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Coffee & Cold Brews (Chilled Coffee)',
                    'slug' => 'coffee-three-beans',
                    'description' => 'Rich espresso blended fresh with creamy milk, slow brewed beans, and gourmet swirls.',
                    'sort_order' => 1,
                ],
                'items' => [
                    [
                        'name' => 'Classic Cold Coffee',
                        'description' => 'Creamy, rich espresso blended smooth with chilled milk and ice cream. The quintessential everyday pick-me-up.',
                        'price' => 80.00,
                        'price_max' => 110.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹80) | L (₹110)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Hazelnut Cold Coffee',
                        'description' => 'Signature chilled espresso infused with roasted hazelnut syrup, cocoa swirl, and creamy whipped milk.',
                        'price' => 90.00,
                        'price_max' => 120.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹90) | L (₹120)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Caramel Cold Coffee',
                        'description' => 'Chilled brewed espresso swirled with rich butterscotch-salted caramel drizzle and velvet milk foam.',
                        'price' => 90.00,
                        'price_max' => 120.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹90) | L (₹120)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Tiramisu Cold Coffee',
                        'description' => 'Decadent Italian dessert-inspired cold coffee with notes of mascarpone, dark cocoa dust, and sponge biscuit essence.',
                        'price' => 100.00,
                        'price_max' => 130.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹100) | L (₹130)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Biscoff Cold Coffee',
                        'description' => 'Creamy iced coffee layered with Lotus Biscoff speculoos spread, crushed spiced cookie crumbles, and caramel finish.',
                        'price' => 100.00,
                        'price_max' => 130.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹100) | L (₹130)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1587080413959-06b859fb107d?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 2. LATTES (Smooth Sips, Big Smiles ♡)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Handcrafted Lattes (Hot & Iced)',
                    'slug' => 'lattes-three-beans',
                    'description' => 'Silky smooth espresso and micro-foamed milk infused with gourmet natural fruit reductions and syrups.',
                    'sort_order' => 2,
                ],
                'items' => [
                    [
                        'name' => 'Classic Latte',
                        'description' => 'Balanced espresso shot poured gently over silky steamed or iced micro-foamed milk.',
                        'price' => 80.00,
                        'price_max' => 100.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹80) | L (₹100)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Hazelnut Latte',
                        'description' => 'Warm or chilled espresso infused with aromatic roasted hazelnuts and velvety milk.',
                        'price' => 90.00,
                        'price_max' => 110.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹90) | L (₹110)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Caramel Latte',
                        'description' => 'Golden buttery caramel drizzle folded into rich espresso and creamy froth.',
                        'price' => 90.00,
                        'price_max' => 110.00,
                        'price_type' => 'range',
                        'serving_info' => 'M (₹90) | L (₹110)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Biscoff Latte',
                        'description' => 'Comforting warm latte infused with spiced Lotus Biscoff speculoos cream and cookie dust.',
                        'price' => 100.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Standard Cup',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Mango Latte',
                        'description' => 'Vibrant tropical Alphonso mango reduction marbled with chilled silky milk and gentle espresso.',
                        'price' => 110.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled Tall Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Strawberry Latte',
                        'description' => 'Sweet red strawberry compote layered with cold whole milk and a mellow espresso crown.',
                        'price' => 110.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled Tall Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Blueberry Latte',
                        'description' => 'Lush wild blueberry coulis crowned with creamy iced milk and a smooth espresso float.',
                        'price' => 110.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled Tall Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1558857563-b37cf5a4cbcf?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 3. MATCHA (Pure • Fresh • Good Energy ♡)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Ceremonial Japanese Matcha',
                    'slug' => 'matcha-three-beans',
                    'description' => 'Premium stone-ground Japanese green tea whisked with silky milk for clean, antioxidant-rich focus and calm.',
                    'sort_order' => 3,
                ],
                'items' => [
                    [
                        'name' => 'Classic Matcha',
                        'description' => 'Authentic stone-ground Uji matcha whisked traditional style with chilled fresh milk and subtle sweetness.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Chilled Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Matcha Latte',
                        'description' => 'Smooth, comforting iced matcha latte sweetened lightly with pure vanilla and crowned with cold foam.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Large Cup',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Mango Matcha',
                        'description' => 'Golden Alphonso mango pulp crowned with vibrant emerald green whisked matcha milk.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Chilled Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Strawberry Matcha',
                        'description' => 'Instagram-famous dual layer: real crushed sweet strawberries paired with earthy whisked matcha.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Chilled Glass',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Blueberry Matcha',
                        'description' => 'Deep antioxidant power: wild blueberry reduction swirled into vibrant chilled green tea milk.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Chilled Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 4. SHAKES (Thick Sips, Happier Days ♡)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Thick Velvet Shakes',
                    'slug' => 'shakes-three-beans',
                    'description' => 'Ultra-thick milkshakes churned with rich dairy ice cream, cookies, and gourmet confectioneries.',
                    'sort_order' => 4,
                ],
                'items' => [
                    [
                        'name' => 'Oreo Velvet Shake',
                        'description' => 'Crunchy Oreo cookies crushed and blitzed with Belgian chocolate sauce, vanilla cream, and whole milk.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Tall Glass (Large)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Blueberry Cheesecake Shake',
                        'description' => 'Rich Philadelphia-style cheesecake cream, Graham cracker crumbles, and wild blueberry glaze.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Large Cup',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Blueberry Shake',
                        'description' => 'Luscious wild berry puree churned with rich cream and topped with airy whipped foam.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Tall Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Strawberry Shake',
                        'description' => 'All-time favorite strawberry milkshake made with real fruit coulis, strawberry ice cream, and whipped topping.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Tall Glass (Large)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Biscoff Shake',
                        'description' => 'Gourmet Lotus Biscoff milkshake loaded with spiced speculoos spread, crushed biscuits, and caramel crunch.',
                        'price' => 130.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Tall Glass (Large)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1587080413959-06b859fb107d?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 5. MOJITOS (Cool • Fresh • Refreshing Vibes ♡)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Refreshing Fruit Mojitos',
                    'slug' => 'mojitos-three-beans',
                    'description' => 'Crushed fresh spearmint, lime wedges, cane sugar, and sparkling soda served ice cold.',
                    'sort_order' => 5,
                ],
                'items' => [
                    [
                        'name' => 'Virgin Mojito',
                        'description' => 'Muddled garden-fresh mint leaves, zesty lemon chunks, crushed ice, and effervescent sparkling soda.',
                        'price' => 80.00,
                        'price_max' => 100.00,
                        'price_type' => 'range',
                        'serving_info' => 'Regular (₹80) | Large (₹100)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Watermelon Mojito',
                        'description' => 'Hydrating sweet watermelon nectar muddled with cooling mint leaves and sparkling soda.',
                        'price' => 80.00,
                        'price_max' => 100.00,
                        'price_type' => 'range',
                        'serving_info' => 'Regular (₹80) | Large (₹100)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1560512823-829485b8bf24?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Strawberry Mojito',
                        'description' => 'Bright red strawberry compote shaken with fresh lime juice, mint leaves, and crisp soda.',
                        'price' => 80.00,
                        'price_max' => 100.00,
                        'price_type' => 'range',
                        'serving_info' => 'Regular (₹80) | Large (₹100)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Mango Mojito',
                        'description' => 'Golden Alphonso mango pulp blended with garden mint, fresh lime, and bubbly soda.',
                        'price' => 80.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1534353436294-0dbd4bdac845?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Blueberry Mojito',
                        'description' => 'Wild blueberry crush shaken with lime chunks, crushed spearmint, and sparkling water.',
                        'price' => 100.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Large Cup',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 6. STEAMED MOMOS (Broski Brew Bites)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Hot Steamed Momos & Bites',
                    'slug' => 'momos-three-beans',
                    'description' => 'Delicate, thin-skinned dumplings stuffed with savory spiced fillings, served with fiery red chutney.',
                    'sort_order' => 6,
                ],
                'items' => [
                    [
                        'name' => 'Veg Steamed Momos',
                        'description' => 'Thin-wrapper dumplings packed with finely minced seasoned cabbage, carrots, onion, and herbs, served with spicy red chilli sauce.',
                        'price' => 100.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Platter (Large Box)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Paneer Steamed Momos',
                        'description' => 'Juicy, soft cottage cheese dumplings spiced with black pepper, fresh ginger, garlic, and herbs. Served with fiery dip.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Platter (Large Box)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Soya Steamed Momos',
                        'description' => 'High-protein soya granulate dumplings tossed in oriental spices and aromatic herbs, served steaming hot with chutney.',
                        'price' => 120.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Platter (Large Box)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 7. EXTRAS & BEVERAGES
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Extras & Beverages',
                    'slug' => 'extras-three-beans',
                    'description' => 'Chilled soft drinks and packaged drinking water.',
                    'sort_order' => 7,
                ],
                'items' => [
                    [
                        'name' => 'Coca-Cola (Glass)',
                        'description' => 'Chilled fizzy classic Coca-Cola served in glass with ice cubes.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '1 Glass',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Packaged Drinking Water',
                        'description' => 'Sealed chilled mineral water bottle.',
                        'price' => 20.00,
                        'price_type' => 'mrp',
                        'serving_info' => 'Sold on MRP (1 Litre)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1548839140-29a749e1bc4e?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],
        ];

        // 4. Safely seed categories & dishes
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

