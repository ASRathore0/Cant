<?php

namespace Database\Seeders;

use App\Models\Canteen;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OneLifeCafeSeeder extends Seeder
{
    /**
     * Run the database seeds for One Life Kitchen & Café (Dubai Design District - d3).
     */
    public function run(): void
    {
        // 1. Create or update One Life Kitchen & Café Canteen Entity
        $canteen = Canteen::updateOrCreate(
            ['slug' => 'one-life-d3'],
            [
                'name' => 'One Life Kitchen and Café (d3)',
                'page_title' => 'One Life Kitchen & Café (d3) | Feed Your Soul • Dubai Design District',
                'tagline' => 'Feed Your Soul • Estd 2015 | Dubai Design District (d3)',
                'logo_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=300&q=80',
                'favicon_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=64&q=80',
                'primary_color' => '#8C1D19', // Deep Crimson Terracotta from menu
                'secondary_color' => '#A82420', // One Life Signature Red
                'accent_color' => '#D4A373', // Warm Golden Sand
                'bg_color' => '#FAF6EE', // Warm Cream Linen
                'theme_preset' => 'spice_royale',
                'currency_symbol' => 'AED ',
                'dietary_type' => 'veg_nonveg',
                'pure_veg_label' => 'Veg (V), Vegan (VE) & Fresh Kitchen',
                'address' => "Building 5 - Zaa'beel Second - Dubai Design District - Dubai - United Arab Emirates",
                'location_landmark' => 'Building 5, Dubai Design District (d3) • onelifedxb.com',
                'phone' => '+97145134727',
                'whatsapp' => '+97145134727',
                'opening_hours' => '10:00 AM – 11:00 PM (Daily)',
                'hero_heading' => 'ONE LIFE KITCHEN & CAFE',
                'hero_subheading' => 'Feed Your Soul (Estd 2015) — Specialty single-origin coffee roasted in-house, weekday & all-day weekend breakfast, freshly baked nightly croissants, artisanal sandwiches, tacos, mains, craft cocktails & fine wines in d3. Prices in AED inclusive of 5% VAT & 7% Municipality Tax.',
                'hero_badge' => 'Estd 2015 • Dubai d3 • 4.5★',
                'hero_trio' => [
                    [
                        'name' => 'Eggs on Avo on Toast',
                        'price' => 'AED 48',
                        'searchTerm' => 'Eggs on Avo',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Burnt Basque Cheesecake',
                        'price' => 'AED 35',
                        'searchTerm' => 'Cheesecake',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => false,
                    ],
                    [
                        'name' => 'Spanish Latte',
                        'price' => 'AED 28',
                        'searchTerm' => 'Spanish Latte',
                        'stickerUrl' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=400&q=80',
                        'showSteam' => true,
                    ],
                ],
                'announcement_enabled' => true,
                'announcement_text' => 'PRICES ARE IN AED & INCLUSIVE OF 5% VAT & 7% MUNICIPALITY TAX • Breakfast served till noon on weekdays & all-day on weekends • Bar Bites from 3PM onwards • onelifedxb.com',
                'discount_badge_enabled' => true,
                'discount_badge_title' => 'Mix & Match Salads AED 50',
                'discount_badge_text' => 'Check the counter daily for fresh salads — mix more than one in a plate for AED 50! Dairy-free Almond/Soy/Coconut/Oat milk +AED 6.',
                'qr_target_url' => 'http://localhost:5173/menu?canteen=one-life-d3',
                'billing_enabled' => true,
                'digital_ebill_enabled' => true,
                'whatsapp_billing_enabled' => true,
                'whatsapp_auto_send_enabled' => false,
                'is_active' => true,
                'is_default' => false,
            ]
        );

        // 2. Create or update Manager Account for One Life Kitchen & Café
        User::updateOrCreate(
            ['email' => 'onelife@gmail.com'],
            [
                'name' => 'One Life Manager (d3)',
                'password' => 'Password@123',
                'role' => 'manager',
                'canteen_id' => $canteen->id,
                'email_verified_at' => now(),
            ]
        );

        // 3. Complete 6-page menu catalog extracted directly from the menu PDF
        $menuData = [
            // ---------------------------------------------------------
            // 1. BREAKFAST
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Breakfast',
                    'slug' => 'breakfast-one-life-d3',
                    'description' => 'Served till noon on weekdays & all-day on weekends.',
                    'sort_order' => 1,
                ],
                'items' => [
                    [
                        'name' => 'Eggs on Avo on Toast',
                        'description' => "Served poached, scrambled, omelette or fried over smashed avo on sourdough with cherry tomatoes, sliced radish, za'atar & house dukkah.",
                        'price' => 48.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (G) (N) (SE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Shakshoumi',
                        'description' => 'Two eggs cooked in a tomato & red pepper sauce with pan-fried halloumi, topped with house pesto.',
                        'price' => 60.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1590412200988-a436970781fa?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Masala Omelette',
                        'description' => 'Potatoes, cumin seeds & green chillies, served with paratha, tomato chutney, chilli oil & whipped labneh.',
                        'price' => 54.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1510693206972-df098062cb71?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'An Englishman In New York',
                        'description' => 'English breakfast served inside a New York bagel with baked beans & a hash brown on the side.',
                        'price' => 70.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (SE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Pulled Beef Benedict',
                        'description' => 'A sinful bed of pulled beef & grilled mushrooms, topped with two poached eggs for pillows & hollandaise sauce.',
                        'price' => 68.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Turkish Eggs',
                        'description' => "Two poached eggs on za'atar & garlic yoghurt, served with veal sausages & topped with toasted pine nuts, dried mint, chilli flakes & chilli oil.",
                        'price' => 56.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (N)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Portobello Toast',
                        'description' => 'Sliced grilled Portobello mushroom, smashed avo on toast, sauteéd leeks & cherry tomatoes topped with alfalfa sprouts & chilli flakes.',
                        'price' => 54.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1541519227354-08fa5d50c44d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'French Toast',
                        'description' => 'Egg soaked house brioche, filled with our own chocolate & hazelnut spread served with a grilled banana, macadamia praline & citrus anglaise.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1484723091739-30a097e8f929?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Almost Famous, Fluffy Pancakes',
                        'description' => "Choose a flavour: Banana & Leche (V)(D)(G), Fresh Berries & Citrus Anglaise (V)(D)(G), Almond Brittle & Vanilla Ice Cream (V)(D)(G)(N), or Lotus Lava & Macadamia Praline (V)(D)(G)(N). Stack 'em up with additional pancakes for 15 Dhs each.",
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'pricing_note' => 'Extra pancake +AED 15',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 2. FRESHLY BAKED CROISSANTS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Freshly Baked Croissants',
                    'slug' => 'croissants-one-life-d3',
                    'description' => 'Made in-house, nightly. Flaky buttery pastries & savory stuffed croissants.',
                    'sort_order' => 2,
                ],
                'items' => [
                    [
                        'name' => 'Plain Croissant',
                        'description' => 'Traditional French butter croissant made in-house, nightly.',
                        'price' => 15.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Cheese Croissant',
                        'description' => 'Freshly baked nightly croissant layered with savory melted cheese.',
                        'price' => 16.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Pain Au Chocolat',
                        'description' => 'Flaky golden laminated pastry filled with dark chocolate batons.',
                        'price' => 16.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1623334044303-241021148842?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Almond Croissant',
                        'description' => 'Rich almond frangipane baked inside a flaky croissant and topped with toasted almond flakes.',
                        'price' => 20.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1587241321921-91a834d6d191?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'The Morning After',
                        'description' => 'Plain croissant stuffed with veal sausages, charred red peppers, feta & a fried egg.',
                        'price' => 58.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G) (D)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1600335895229-6e75511892c8?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Babak is Back',
                        'description' => 'Plain croissant stuffed with grilled halloumi, sliced tomato & a fried egg.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1550507992-eb63ffee0847?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 3. SALADS & APPETIZERS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Salads & Appetizers',
                    'slug' => 'salads-appetizers-one-life-d3',
                    'description' => 'Check the counter for a variety of salads every day. Mix more than one in a plate for AED 50 with optional protein add-ons.',
                    'sort_order' => 3,
                ],
                'items' => [
                    [
                        'name' => 'Mix & Match Counter Salad Plate',
                        'description' => 'Check the counter for a variety of fresh salads every day. Mix more than one in a plate for AED 50.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Daily Counter Mix',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Guacamole',
                        'description' => "Made with Mexico's finest avocados, served with corn tortilla chips.",
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Burrata on Toast',
                        'description' => "With marinated tomatoes, peaches, crispy bresaola, basil, avocado pesto, balsamic reduction with a slice of za'atar brushed sourdough.",
                        'price' => 58.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (N) (SE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1608897013039-887f21d8c804?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'My Big Fat Greek Salad',
                        'description' => 'Cucumbers, peppers, tomatoes, kalamata olives, feta, red onions & fresh oregano with lemon olive oil dressing.',
                        'price' => 55.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Kale & Cranberry Salad',
                        'description' => 'Kale, baby spinach, fresh basil & oregano, dried cranberry, pecans, grilled zucchini, grilled asparagus, red onion, tossed in lemon mustard & maple dressing.',
                        'price' => 58.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(N) (VE)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Salad Add-On: Char-Grilled Chicken',
                        'description' => 'Char-grilled chicken breast add-on option for your salad plate.',
                        'price' => 16.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Tenderloin Steak (100g)',
                        'description' => 'Grilled 100g tenderloin steak add-on option for your salad plate.',
                        'price' => 65.00,
                        'price_type' => 'fixed',
                        'serving_info' => '100g Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Chilli Prawns',
                        'description' => 'Spiced chilli prawns add-on option for your salad plate.',
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Köfte',
                        'description' => 'Charred Turkish beef köfte add-on option for your salad plate.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G) Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Glazed Salmon (Served Cold)',
                        'description' => 'Cold glazed salmon fillet add-on option for your salad plate.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Served Cold • Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Baked Feta',
                        'description' => 'Baked feta cheese add-on option for your salad plate.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Falafel',
                        'description' => 'Crispy spiced falafel add-on option for your salad plate.',
                        'price' => 15.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(SE) Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Grilled Halloumi',
                        'description' => 'Pan-grilled halloumi cheese add-on option for your salad plate.',
                        'price' => 16.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Sirloin Steak (200g)',
                        'description' => 'Grilled 200g sirloin steak add-on option for your salad plate.',
                        'price' => 90.00,
                        'price_type' => 'fixed',
                        'serving_info' => '200g Add-On',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Salad Add-On: Sesame Garlic Tofu',
                        'description' => 'Crispy sesame garlic tofu add-on option for your salad plate.',
                        'price' => 16.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G) (SE) Add-On',
                        'is_featured' => false,
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 4. BURGERS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Burgers',
                    'slug' => 'burgers-one-life-d3',
                    'description' => 'Served in a Japanese milk bun with hand-cut fries on the side.',
                    'sort_order' => 4,
                ],
                'items' => [
                    [
                        'name' => 'Double Cheeseburger',
                        'description' => "Two 100g patties smashed on a hot grill, topped with cheddar cheese, pickles & house burger sauce. If you want onions, lettuce, tomatoes, ask nicely & we'll do it.",
                        'price' => 68.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (SE) • With Fries',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Sriracha Chicken Burger',
                        'description' => 'Fried chicken, romaine lettuce, mayo & pickles in a Japanese milk bun with hand-cut fries.',
                        'price' => 65.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (SE) • With Fries',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1615557960916-5f4791effe9d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Schrute Farm Burger',
                        'description' => 'Beetroot patty with cheddar, avocado, grilled onions, lettuce, vegan aioli, mayo & house ketchup.',
                        'price' => 60.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (SE) • With Fries',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Braised Brisket Bun',
                        'description' => 'Slow-cooked brisket with apple slaw, dill pickles & mustard.',
                        'price' => 74.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (SE) • With Fries',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1553979459-d2229ba7433b?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 5. SANDWICHES
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Sandwiches',
                    'slug' => 'sandwiches-one-life-d3',
                    'description' => 'Artisanal sourdough, baguettes, wraps & brioche. Add hand-cut fries / tiny salad from the counter for AED 20.',
                    'sort_order' => 5,
                ],
                'items' => [
                    [
                        'name' => 'Grilled Chicken & Avo Baguette',
                        'description' => 'Char-grilled chicken fillet, sliced avocado, tomatoes, baby gem lettuce & herb mayo.',
                        'price' => 52.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G) (SE)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Alfalfa Romeo',
                        'description' => 'Balsamic roasted butternut, zucchini, red peppers, avocado, turmeric carrots, kale pesto, beetroot hummus & alfalfa sprouts on sourdough.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) (G) (N) (SE)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1540713434306-58505cf1b6fc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Braised Brisket on Sourdough',
                        'description' => 'With caramelized onions, Irish cheddar, sun-dried tomatoes, fresh rocket, dijonnaise & mustard.',
                        'price' => 84.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Filthy Falafel Wrap',
                        'description' => 'Arabic bread stuffed with curried falafels, pickled turnips, parsley tomato salad, onions, sumac, vegan garlic aioli, lemon tahini & chilli paste.',
                        'price' => 48.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) (G) (SE)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Killer Prawn',
                        'description' => 'Poached prawns, sliced avocado, capers & dill mayo, served in house-made baguette.',
                        'price' => 63.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G) (SE)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1554433607-66b5efe9d304?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Tuna Brioche',
                        'description' => 'With fresh rocket, sliced onions, chives & tartar sauce on toasted brioche.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'pricing_note' => '+ Fries or Tiny Salad for AED 20',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1559054663-e8d23213f55c?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Grilled Cheese Sandwich',
                        'description' => 'Served with tomato soup on the side. Add turkey bacon for AED 14.',
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'pricing_note' => 'Add Turkey Bacon +AED 14',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1528736235302-52922df5c122?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 6. MAINS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Mains',
                    'slug' => 'mains-one-life-d3',
                    'description' => 'Hearty signature plates, steaks, poke bowls, kofte & coconut miso laksa.',
                    'sort_order' => 6,
                ],
                'items' => [
                    [
                        'name' => 'Fillet Steak (200g)',
                        'description' => 'Flame-grilled Australian tenderloin topped with chimichurri & served with crispy potato fondant, charred asparagus stems & mustard aioli.',
                        'price' => 150.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) • 200g',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1546964124-0cce460f38ef?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Poke Me Up Before You Mango',
                        'description' => 'Sticky white rice with salmon cubes cooked in a tamari sauce with mango, pickled ginger, beetroot cubes, edamame, chilli cucumbers, avocado, crispy shallots, black sesame, spring onions, toasted garlic & chilli mayo. Vegan option with crispy tofu & vegan aioli (AED 62).',
                        'price' => 62.00,
                        'price_max' => 82.00,
                        'price_type' => 'range',
                        'serving_info' => 'Vegan Tofu AED 62 | Salmon AED 82',
                        'pricing_note' => '(SE) / Vegan (G)(SE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1546069901-eacef0df6022?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Imparator Köfte',
                        'description' => "Charred Turkish beefcakes, irresistibly juicy on the inside, served with hand-cut fries, tomato parsley salad, za'atar & garlic strained yoghurt.",
                        'price' => 78.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1529042410759-befb1204b468?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Laksa, or Something Like it',
                        'description' => 'Egg noodles tossed in a spicy coconut miso sauce, grilled chicken, bok choy, red onion, coriander topped with chili oil, spring onion & crispy noodles. Vegetarian option with crispy tofu (AED 62).',
                        'price' => 62.00,
                        'price_max' => 78.00,
                        'price_type' => 'range',
                        'serving_info' => 'Veg Tofu AED 62 | Chicken AED 78',
                        'pricing_note' => '(D) (G) (SE)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Summer Body',
                        'description' => 'From our not-so-secret-menu. Grilled chicken skewers, oven roasted vegetables, avocado & spicy mayo.',
                        'price' => 69.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 7. TACOS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Tacos',
                    'slug' => 'tacos-one-life-d3',
                    'description' => 'Made with hand-pressed corn tortillas.',
                    'sort_order' => 7,
                ],
                'items' => [
                    [
                        'name' => 'Pulled Brisket Tacos',
                        'description' => 'Slow-cooked pulled brisket with sour cream & cilantro on hand-pressed corn tortillas.',
                        'price' => 64.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Tempura Sea Bass Tacos',
                        'description' => 'Crispy tempura sea bass with cabbage slaw, avo & spicy mayo.',
                        'price' => 62.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Chilli Prawns Tacos',
                        'description' => 'Chilli prawns with fried kale, guacamole & sriracha mayo.',
                        'price' => 75.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1613514785940-daed07799d9b?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Fried Chicken Tacos',
                        'description' => 'Crispy fried chicken with sriracha, celery & sour cream.',
                        'price' => 55.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1599974579688-8dbdd335c77f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Avocado Tempura Tacos',
                        'description' => 'Golden avocado tempura with cabbage slaw, sriracha & vegan aioli.',
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 8. DESSERTS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Desserts',
                    'slug' => 'desserts-one-life-d3',
                    'description' => 'Indulgent house-baked cheesecakes, tarts, brownies & pavlova.',
                    'sort_order' => 8,
                ],
                'items' => [
                    [
                        'name' => 'Burnt Basque Cheesecake',
                        'description' => 'Dark crusted, soft centered, what more could a girl ask for?',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Lotus Cheesecake',
                        'description' => 'Lotus mousse on a biscuit base sprinkled with lotus crumble.',
                        'price' => 44.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Carrot Cake',
                        'description' => 'Spiced carrot cake with walnuts & cream cheese frosting.',
                        'price' => 32.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Decadent Brownie',
                        'description' => 'Dark Belgian chocolate baked with cashews & walnuts, served with vanilla ice cream & chocolate sauce.',
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N)',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Berry Pavlova',
                        'description' => 'Passion fruit, blueberries, strawberries, raspberries, citrus anglaise, mascarpone cream.',
                        'price' => 65.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Taramisu',
                        'description' => 'Like tiramisu but better.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Pecan Tart',
                        'description' => 'Pecan cream in a shortbread tart with caramelized pecans on top & mascarpone on the side.',
                        'price' => 40.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G) (N)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1519915028121-7d3463d20b13?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Olive Oil Cake',
                        'description' => 'Soft apple sponge served with kumquat reduction & whipped labneh.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (G)',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 9. COFFEE (SINGLE ORIGIN ROASTED IN-HOUSE)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Specialty Coffee & Pour-Overs',
                    'slug' => 'coffee-one-life-d3',
                    'description' => 'Single origin, specialty grade coffee roasted in-house. House Almond / Soy / Coconut / Oat milk (+AED 6).',
                    'sort_order' => 9,
                ],
                'items' => [
                    [
                        'name' => 'Espresso',
                        'description' => 'Single origin specialty grade espresso roasted in-house.',
                        'price' => 15.00,
                        'price_max' => 16.00,
                        'price_type' => 'range',
                        'serving_info' => 'Single AED 15 | Double AED 16',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Americano',
                        'description' => 'Espresso topped with hot water for a smooth, aromatic black coffee.',
                        'price' => 19.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Hot / Iced',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551030173-122aabc4489c?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Cortado',
                        'description' => 'Equal parts espresso and warm silky steamed milk.',
                        'price' => 20.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'House Roast',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Spanish Latte',
                        'description' => 'Signature creamy sweetened condensed milk espresso latte.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Hot / Iced • Alt Milk +AED 6',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Mocha',
                        'description' => 'Rich chocolate blended with house espresso and velvety steamed milk.',
                        'price' => 26.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Alt Milk +AED 6',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Freddo Espresso',
                        'description' => 'Double shot espresso whipped over ice for a frothy chilled finish.',
                        'price' => 20.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Flat White',
                        'description' => 'Velvety micro-foam poured over double ristretto espresso.',
                        'price' => 21.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Alt Milk +AED 6',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Latte',
                        'description' => 'Classic smooth espresso and steamed milk.',
                        'price' => 22.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Alt Milk +AED 6',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Cappuccino',
                        'description' => 'Rich espresso balanced with steamed milk and thick velvety foam.',
                        'price' => 21.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Alt Milk +AED 6',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Macchiato',
                        'description' => 'Bold espresso marked with a dollop of velvety milk foam.',
                        'price' => 17.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'House Roast',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Long Black',
                        'description' => 'Double shot espresso poured over hot water preserving the crema.',
                        'price' => 19.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'House Roast',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Jaffa Honey',
                        'description' => 'House specialty honey-infused espresso coffee.',
                        'price' => 22.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'House Special',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Chemex',
                        'description' => 'Clean, light, subtle pour-over filter brew prepared via Chemex.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Pour-Over Filter Brew',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'V60',
                        'description' => 'Hand-poured V60 filter coffee highlighting single origin floral notes.',
                        'price' => 26.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Pour-Over Filter Brew',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'French Press',
                        'description' => 'Full-bodied slow-steeped French Press filter coffee.',
                        'price' => 24.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Filter Coffee',
                        'is_featured' => false,
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 10. TEA, MATCHA & FRESH JUICES
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Tea, Matcha & Fresh Juices',
                    'slug' => 'tea-matcha-juices-one-life-d3',
                    'description' => 'Organic whole leaf teas, ceremonial matcha creations & freshly pressed juices.',
                    'sort_order' => 10,
                ],
                'items' => [
                    [
                        'name' => 'Organic Whole Leaf Tea',
                        'description' => 'Choice of: English Breakfast, Jasmine Blossom, Rooibos Vanilla, Earl Grey, Sweet Chamomile, Moroccan Mint, or Green Sencha.',
                        'price' => 22.00,
                        'price_type' => 'fixed',
                        'serving_info' => '7 Organic Blends',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Jay Got the Juice',
                        'description' => 'Iced organic matcha, fresh coconut water, honey.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Iced Matcha Cooler',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Organic Matcha Latte',
                        'description' => 'Ceremonial organic matcha whisked with milk. Dairy-free milk alternatives (+ AED 6).',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Dairy-free +AED 6',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Orange Juice',
                        'description' => 'Freshly squeezed sweet oranges.',
                        'price' => 22.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Fresh Juice',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Pomegranate Juice',
                        'description' => 'Freshly pressed antioxidant-rich pomegranate juice.',
                        'price' => 35.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Fresh Juice',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Fresh Coconut Water',
                        'description' => 'Pure chilled fresh coconut water.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 11. SMOOTHIES & COOLERS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Smoothies & Coolers',
                    'slug' => 'smoothies-coolers-one-life-d3',
                    'description' => 'Refreshing iced teas, lemonades, nutrient-dense smoothies & passion coolers.',
                    'sort_order' => 11,
                ],
                'items' => [
                    [
                        'name' => 'House Lemon Ice Tea',
                        'description' => 'With fresh mint, lemon juice, sugar syrup.',
                        'price' => 20.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Chilled Cooler',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Hibiscus Ice Tea',
                        'description' => 'Hibiscus tea, orange juice, vanilla, fresh mint, honey.',
                        'price' => 24.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Floral Cooler',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Mint Lemonade',
                        'description' => 'Fresh mint, lemon juice, sugar syrup.',
                        'price' => 20.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Classic',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1560512823-829485b8bf24?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Super-Kale-A-Fragilistic',
                        'description' => 'Kale, banana, cashew, date, almond milk.',
                        'price' => 38.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(N) • Green Smoothie',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1610970881699-44a5587cabec?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'It Takes Two To Mango',
                        'description' => 'Mango, passion fruit, banana, orange.',
                        'price' => 32.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Tropical Smoothie',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => "Dod's Peanut Butter Smoothie",
                        'description' => 'Peanut butter, banana, dates, milk, sea salt.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) (N) • Protein Shake',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Passion Forward',
                        'description' => 'Passion fruit, soda water, mint, sugar.',
                        'price' => 28.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Sparkling Cooler',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1534353436294-0dbd4bdac845?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => "Don't Chia Wish Your Girl Was Cold Like Me?",
                        'description' => 'Strawberries, blueberries, Greek yoghurt, chia seeds, honey.',
                        'price' => 38.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) • Berry Chia Smoothie',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1579954115545-a95591f28bfc?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 12. BAR BITES (AVAILABLE FROM 3PM ONWARDS)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Bar Bites (From 3PM)',
                    'slug' => 'bar-bites-one-life-d3',
                    'description' => 'Available from 3PM onwards. Flame grilled skewers, grazing cheese boards, guacamole & double-cooked fries.',
                    'sort_order' => 12,
                ],
                'items' => [
                    [
                        'name' => 'Flame Grilled Skewers: Tenderloin Steak',
                        'description' => 'Charred flame grilled tenderloin steak skewers.',
                        'price' => 65.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'From 3PM Onwards',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Flame Grilled Skewers: Chilli Prawns',
                        'description' => 'Flame grilled spiced chilli prawn skewers.',
                        'price' => 60.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'From 3PM Onwards',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Flame Grilled Skewers: Garlic Yoghurt Chicken Breast',
                        'description' => 'Garlic yoghurt marinated chicken breast grilled over open flame.',
                        'price' => 45.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(D) • From 3PM Onwards',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Flame Grilled Skewers: Lemongrass Tamari Salmon Cubes',
                        'description' => 'Glazed lemongrass tamari salmon cubes grilled to perfection.',
                        'price' => 55.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(SE) • From 3PM Onwards',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Bar Guacamole',
                        'description' => "Made with Mexico's finest avocados, served with corn tortilla chips.",
                        'price' => 50.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) • From 3PM',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Burrata Bruschetta',
                        'description' => "With marinated tomatoes, basil, avocado pesto, balsamic reduction with a slice of za'atar brushed sourdough.",
                        'price' => 58.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N) (SE)',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Grazing Cheese Board',
                        'description' => 'Baked feta, parmesan, brie, bocconcini & cherry tomato skewers, marinated olives, bresaola, smoked chicken, fresh figs, cashews, melba toast.',
                        'price' => 175.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(V) (D) (G) (N) (SE) • Sharing Board',
                        'is_featured' => true,
                        'image_path' => 'https://images.unsplash.com/photo-1452195100486-9cc805987862?auto=format&fit=crop&w=600&q=80',
                    ],
                    [
                        'name' => 'Pico de Gallo aka Salsa',
                        'description' => 'Fresh chopped tomato salsa served with corn tortilla chips.',
                        'price' => 30.00,
                        'price_type' => 'fixed',
                        'serving_info' => '(VE) • With Chips',
                        'is_featured' => false,
                    ],
                    [
                        'name' => 'Double-cooked Fries',
                        'description' => 'Hand cut, baked, then fried until golden & crispy.',
                        'price' => 25.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Hand Cut',
                        'is_featured' => false,
                        'image_path' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=600&q=80',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 13. BEER & BUBBLES
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Beer & Bubbles',
                    'slug' => 'beer-bubbles-one-life-d3',
                    'description' => 'Draught beers, chilled bottles, Prosecco & Champagne.',
                    'sort_order' => 13,
                ],
                'items' => [
                    ['name' => 'Asahi (Draught)', 'description' => 'Crisp Japanese draught lager.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Draught'],
                    ['name' => 'Paulaner (Draught)', 'description' => 'Traditional German wheat beer on tap.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Draught'],
                    ['name' => 'Stella (Draught)', 'description' => 'Classic European pilsner on tap.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Draught'],
                    ['name' => 'Heineken (Draught)', 'description' => 'Crisp refreshing Dutch lager on tap.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Draught'],
                    ['name' => 'Guinness Surger (Draught)', 'description' => 'Velvety rich Irish dry stout.', 'price' => 55.00, 'price_type' => 'fixed', 'serving_info' => 'Draught'],
                    ['name' => 'Sol (Bottle)', 'description' => 'Light refreshing Mexican lager bottle.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle'],
                    ['name' => 'Peroni (Bottle)', 'description' => 'Italian style premium lager bottle.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle'],
                    ['name' => 'Almaza (Bottle)', 'description' => 'Classic Lebanese pilsner bottle.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle'],
                    ['name' => 'Savanna Dry (Bottle)', 'description' => 'Crisp dry South African cider.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle'],
                    ['name' => 'Magners Original (Bottle)', 'description' => 'Original Irish apple cider.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle'],
                    [
                        'name' => 'Bisol Jeio Prosecco (Italy)',
                        'description' => 'Fine Italian Prosecco from Valdobbiadene.',
                        'price' => 65.00,
                        'price_max' => 300.00,
                        'price_type' => 'range',
                        'serving_info' => 'Glass AED 65 | Bottle AED 300',
                        'is_featured' => true,
                    ],
                    [
                        'name' => 'Moët & Chandon (France)',
                        'description' => 'Iconic French Imperial Champagne bottle.',
                        'price' => 575.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Champagne Bottle',
                    ],
                    [
                        'name' => 'Veuve Clicquot (France)',
                        'description' => 'Classic Yellow Label Brut French Champagne bottle.',
                        'price' => 625.00,
                        'price_type' => 'fixed',
                        'serving_info' => 'Champagne Bottle',
                    ],
                ],
            ],

            // ---------------------------------------------------------
            // 14. WINE (WHITE, RED & ROSÉ)
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Wine List (White, Red & Rosé)',
                    'slug' => 'wine-one-life-d3',
                    'description' => 'Curated international wines served by the glass or bottle.',
                    'sort_order' => 14,
                ],
                'items' => [
                    ['name' => 'Pinot Grigio, Zonin Ventiterre (White)', 'description' => 'Delle Venezie, Italy — crisp white wine.', 'price' => 45.00, 'price_max' => 200.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 45 | Bottle AED 200'],
                    ['name' => 'Chardonnay, Oxford Landing (White)', 'description' => 'South Australia — fruit-driven balanced Chardonnay.', 'price' => 45.00, 'price_max' => 200.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 45 | Bottle AED 200'],
                    ['name' => 'Sauvignon Blanc, Babydoll (White)', 'description' => 'Marlborough, New Zealand — vibrant citrus & passionfruit.', 'price' => 55.00, 'price_max' => 250.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 55 | Bottle AED 250', 'is_featured' => true],
                    ['name' => 'Vermentino, Tenuta Guado Al Tasso (White)', 'description' => 'Bolgheri, Italy — mineral & coastal aromatic white.', 'price' => 400.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle Only'],
                    ['name' => 'Pinot Grigio, St. Michael-Eppan (White)', 'description' => 'Trentino-Alto Adige DOC, Italy — refined alpine white.', 'price' => 375.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle Only'],
                    ['name' => 'Pinot Noir, Le Fou (Red)', 'description' => 'France — light-bodied cherry & berry notes.', 'price' => 45.00, 'price_max' => 200.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 45 | Bottle AED 200'],
                    ['name' => 'Malbec, Zuccardi (Red)', 'description' => 'Uco Valley, Argentina — velvety dark fruit & spice.', 'price' => 55.00, 'price_max' => 250.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 55 | Bottle AED 250', 'is_featured' => true],
                    ['name' => 'Cabernet Sauvignon, Errazuriz (Red)', 'description' => 'Chile — structured dark berries & oak.', 'price' => 250.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle Only'],
                    ['name' => 'Merlot, Baron Philippe De Rothschild (Red)', 'description' => "Pays D'Oc IGP, France — smooth plum & cocoa notes.", 'price' => 250.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle Only'],
                    ['name' => 'Chianti, Castello di Albola (Red)', 'description' => 'Tuscany DOCG, Italy — classic Sangiovese red.', 'price' => 325.00, 'price_type' => 'fixed', 'serving_info' => 'Bottle Only'],
                    ['name' => 'Nederburg Rosé', 'description' => 'South Africa — crisp berry-kissed dry rosé.', 'price' => 45.00, 'price_max' => 200.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 45 | Bottle AED 200'],
                    ['name' => 'Minuty M Rosé', 'description' => 'Côtes de Provence, France — signature pale Provençal rosé.', 'price' => 70.00, 'price_max' => 300.00, 'price_type' => 'range', 'serving_info' => 'Glass AED 70 | Bottle AED 300', 'is_featured' => true],
                ],
            ],

            // ---------------------------------------------------------
            // 15. COCKTAILS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Cocktails',
                    'slug' => 'cocktails-one-life-d3',
                    'description' => 'Handcrafted classic & signature bar cocktails.',
                    'sort_order' => 15,
                ],
                'items' => [
                    ['name' => 'Aperol Spritz', 'description' => 'Aperol, Prosecco, soda water.', 'price' => 60.00, 'price_type' => 'fixed', 'is_featured' => true, 'image_path' => 'https://images.unsplash.com/photo-1560512823-829485b8bf24?auto=format&fit=crop&w=600&q=80'],
                    ['name' => 'Margarita', 'description' => 'Cointreau, tequila, lime, salted rim.', 'price' => 45.00, 'price_type' => 'fixed'],
                    ['name' => 'Adult Filmstar Martini', 'description' => 'Vodka, passion fruit, lime, vanilla.', 'price' => 45.00, 'price_type' => 'fixed', 'is_featured' => true],
                    ['name' => 'Mojito', 'description' => 'White rum, lime, sugar, mint, soda water.', 'price' => 45.00, 'price_type' => 'fixed'],
                    ['name' => 'Long Island Ice Tea', 'description' => 'Vodka, tequila, rum, triple sec, gin.', 'price' => 55.00, 'price_type' => 'fixed'],
                    ['name' => 'Sol Sunset', 'description' => 'Tequila, grenadine, orange juice, Sol.', 'price' => 55.00, 'price_type' => 'fixed'],
                    ['name' => 'Negroni', 'description' => 'Campari, gin, sweet red vermouth.', 'price' => 60.00, 'price_type' => 'fixed'],
                    ['name' => 'Moscow Mule', 'description' => 'Vodka, lime, ginger beer.', 'price' => 55.00, 'price_type' => 'fixed'],
                    ['name' => 'Old Fashioned', 'description' => 'Bourbon, Angostura bitters, sugar.', 'price' => 60.00, 'price_type' => 'fixed', 'is_featured' => true],
                    ['name' => 'Machete Martini', 'description' => 'Vodka, Kahlua, sugar, house roast espresso shot.', 'price' => 60.00, 'price_type' => 'fixed', 'is_featured' => true],
                    ['name' => 'Caprinha', 'description' => 'Cachaca, brown sugar, lime.', 'price' => 40.00, 'price_type' => 'fixed'],
                    ['name' => 'Bloody Mary', 'description' => 'Vodka, lemon, tomato juice, salt & pepper.', 'price' => 40.00, 'price_type' => 'fixed'],
                ],
            ],

            // ---------------------------------------------------------
            // 16. SPIRITS
            // ---------------------------------------------------------
            [
                'category' => [
                    'name' => 'Spirits (Gin, Vodka, Tequila, Whiskey, Rum)',
                    'slug' => 'spirits-one-life-d3',
                    'description' => 'Premium pours of Gin, Vodka, Tequila, Whiskey, Brandy & Rum.',
                    'sort_order' => 16,
                ],
                'items' => [
                    ['name' => 'Bombay Sapphire', 'description' => 'London Dry Gin.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Gin'],
                    ['name' => 'Gin Mare', 'description' => 'Mediterranean Craft Gin.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Gin'],
                    ['name' => 'Hendricks', 'description' => 'Cucumber & rose infused Scottish Gin.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Gin'],
                    ['name' => 'Monkey 47', 'description' => 'Schwarzwald Dry Gin with 47 botanicals.', 'price' => 70.00, 'price_type' => 'fixed', 'serving_info' => 'Gin'],
                    ['name' => 'Ketel One', 'description' => 'Dutch copper-pot distilled Vodka.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Vodka'],
                    ['name' => 'Belvedere', 'description' => 'Polish rye luxury Vodka.', 'price' => 65.00, 'price_type' => 'fixed', 'serving_info' => 'Vodka'],
                    ['name' => 'Grey Goose', 'description' => 'French wheat Vodka.', 'price' => 65.00, 'price_type' => 'fixed', 'serving_info' => 'Vodka'],
                    ['name' => 'Ciroc', 'description' => 'French snap-frost grape Vodka.', 'price' => 65.00, 'price_type' => 'fixed', 'serving_info' => 'Vodka'],
                    ['name' => 'Jose Cuervo Silver', 'description' => 'Crisp silver Tequila.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Tequila'],
                    ['name' => 'El Jimador Reposado', 'description' => 'Oak-aged Reposado Tequila.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Tequila'],
                    ['name' => 'Patron Silver', 'description' => '100% Weber Blue Agave Silver Tequila.', 'price' => 55.00, 'price_type' => 'fixed', 'serving_info' => 'Tequila'],
                    ['name' => 'Don Julio Anejo', 'description' => 'Small-batch barrel-aged Añejo Tequila.', 'price' => 80.00, 'price_type' => 'fixed', 'serving_info' => 'Tequila'],
                    ['name' => 'Komos Anejo', 'description' => 'Ultra-premium crystal oak Añejo Tequila.', 'price' => 120.00, 'price_type' => 'fixed', 'serving_info' => 'Tequila'],
                    ['name' => 'Famous Grouse', 'description' => 'Blended Scotch Whisky.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Jack Daniels', 'description' => 'Old No. 7 Tennessee Whiskey.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Johnnie Walker Black', 'description' => '12 Year Old Blended Scotch Whisky.', 'price' => 50.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Woodford Reserve', 'description' => 'Kentucky Straight Bourbon Whiskey.', 'price' => 55.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Chivas 12 Years', 'description' => 'Smooth 12 Year Blended Scotch.', 'price' => 55.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Macallan 15 Years', 'description' => 'Single Malt Highland Scotch Whisky.', 'price' => 120.00, 'price_type' => 'fixed', 'serving_info' => 'Whiskey'],
                    ['name' => 'Torres 10', 'description' => 'Solera Reserva Spanish Brandy.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Brandy'],
                    ['name' => 'Hennesy Vsop Cognac', 'description' => 'Hennessy Very Superior Old Pale Cognac.', 'price' => 65.00, 'price_type' => 'fixed', 'serving_info' => 'Brandy'],
                    ['name' => 'Bacardi Carta Blanca', 'description' => 'Classic white Rum.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                    ['name' => 'Malibu', 'description' => 'Caribbean coconut Rum.', 'price' => 30.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                    ['name' => 'Bacardi Carta Negra', 'description' => 'Rich dark Rum.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                    ['name' => 'Takamaka', 'description' => 'Seychelles island Rum.', 'price' => 35.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                    ['name' => 'Sailor Jerry Spiced', 'description' => 'Caribbean spiced Rum.', 'price' => 40.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                    ['name' => 'Ron Zacapa 23', 'description' => 'Guatemalan Solera Centenario 23 Rum.', 'price' => 65.00, 'price_type' => 'fixed', 'serving_info' => 'Rum'],
                ],
            ],
        ];

        // 4. Safely seed categories & dishes without deleting existing data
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
