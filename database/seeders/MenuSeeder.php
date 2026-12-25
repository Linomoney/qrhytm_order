<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Seeder menu Warkop Rindang Teduh — ditranskrip dari foto menu fisik.
     * Harga dalam Rupiah (format asli pakai "k" = ribu, sudah dikonversi ke angka penuh).
     */
    public function run(): void
    {
        $data = [

            // ================= COFFEE BEANS =================
            'Coffee Beans' => [
                // -- Latte --
                ['name' => 'Aren Latte',            'price' => 19000],
                ['name' => 'Dirty Matcha Latte',    'price' => 19000],
                ['name' => 'Cafe Latte',            'price' => 18000],
                ['name' => 'Spanish Latte',         'price' => 18000],
                ['name' => 'Cappucino',             'price' => 18000],
                // -- Black --
                ['name' => 'Americano',             'price' => 16000],
                ['name' => 'Espresso',              'price' => 12000],
                ['name' => 'Add Extra Shoot',       'price' => 6000],
            ],

            // ================= LAIN-LAIN (minuman saset/instan) =================
            'Lain-lain' => [
                ['name' => 'Nescafe / Liong / Kapal Api', 'price' => 7000],
                ['name' => 'Luwak White Coffee',          'price' => 8000],
                ['name' => 'Indocafe Coffeemix',          'price' => 8000],
                ['name' => 'ABC Mocca',                   'price' => 8000],
                ['name' => 'ABC Klepon',                  'price' => 8000],
                ['name' => 'Goodday Cappucino',           'price' => 8000],
                ['name' => 'Goodday Freeze',               'price' => 8000],
                ['name' => 'Chocolatos',                  'price' => 8000],
                ['name' => 'Chocolatos Matcha',           'price' => 8000],
                ['name' => 'Beng Beng Drink',             'price' => 8000],
                ['name' => 'Milo',                        'price' => 8000],
                ['name' => 'Ovaltine',                    'price' => 8000],
                ['name' => 'Dancow',                      'price' => 10000],
                ['name' => 'Nutrisari',                   'price' => 7000],
                ['name' => 'Jahe',                        'price' => 7000],
                ['name' => 'Air Mineral',                 'price' => 5000],
            ],

            // ================= SPECIAL DRINKS =================
            'Special Drinks' => [
                // -- Cheese Drink --
                ['name' => 'Blueberry Cheese Drink',  'price' => 11000],
                ['name' => 'Strawberry Cheese Drink', 'price' => 11000],
                ['name' => 'Chocolate Cheese Drink',  'price' => 11000],
                // -- Yogurt Drink --
                ['name' => 'Lychee Yogurt',           'price' => 10000],
                ['name' => 'Strawberry Yogurt',       'price' => 10000],
                ['name' => 'Mango Yogurt',             'price' => 10000],
            ],

            // ================= TEA =================
            'Tea' => [
                ['name' => 'Thai Tea',     'price' => 10000],
                ['name' => 'Teh Tarik',    'price' => 8000],
                ['name' => 'Lemon Tea',    'price' => 8000],
                ['name' => 'Lychee Tea',   'price' => 10000],
                ['name' => 'Teh Poci',     'price' => 8000],
                ['name' => 'Teh Manis',    'price' => 6000],
                ['name' => 'Teh Tawar',    'price' => 3000],
            ],

            // ================= SODA =================
            'Soda' => [
                ['name' => 'Soda Susu',     'price' => 13000],
                ['name' => 'Fanta Susu',    'price' => 13000],
                ['name' => 'Coffee Beer',   'price' => 15000],
                ['name' => 'Temulawak',     'price' => 10000],
                ['name' => 'Sarsaparilla',  'price' => 10000],
                ['name' => 'Banteng',       'price' => 10000],
                ['name' => 'Extra Joss',    'price' => 8000],
                ['name' => 'Kuku Bima',     'price' => 7000],
                ['name' => 'Extra Susu',    'price' => 2000],
            ],

            // ================= SNACKS =================
            // Harga dummy (belum tercantum di foto menu) — sesuaikan nanti lewat halaman Kelola Menu
            'Snacks' => [
                ['name' => 'French Fries',        'price' => 12000],
                ['name' => 'Otak-Otak',           'price' => 10000],
                ['name' => 'Cireng',               'price' => 8000],
                ['name' => 'Mixed Platter',        'price' => 20000],
                ['name' => 'Tahu Bakso',           'price' => 10000],
                ['name' => 'Dimsum Chili Oil',     'price' => 12000],
                ['name' => 'Dimsum Kuah Creamy',   'price' => 13000],
            ],

            // ================= PANCONG =================
            // Harga dummy
            'Pancong' => [
                ['name' => 'Pancong Ori',          'price' => 8000],
                ['name' => 'Pancong Coklat',       'price' => 9000],
                ['name' => 'Pancong Keju',         'price' => 9000],
                ['name' => 'Pancong Coklat Keju',  'price' => 10000],
            ],

            // ================= ROTI BAKAR =================
            // Harga dummy
            'Roti Bakar' => [
                ['name' => 'Roti Bakar Coklat',        'price' => 10000],
                ['name' => 'Roti Bakar Keju',          'price' => 10000],
                ['name' => 'Roti Bakar Coklat Keju',   'price' => 12000],
            ],

            // ================= PISANG BAKAR =================
            // Harga dummy
            'Pisang Bakar' => [
                ['name' => 'Pisang Bakar Coklat',       'price' => 10000],
                ['name' => 'Pisang Bakar Keju',         'price' => 10000],
                ['name' => 'Pisang Bakar Coklat Keju',  'price' => 12000],
            ],

            // ================= MIE INSTANT =================
            // Harga dummy
            'Mie Instant' => [
                ['name' => 'Mi Rebus / Goreng Polos',          'price' => 8000],
                ['name' => 'Mi Rebus / Goreng Telur',          'price' => 10000],
                ['name' => 'Mi Rebus / Goreng Telur Sosis',    'price' => 12000],
                ['name' => 'Mi Rebus / Goreng Telur Keju',     'price' => 12000],
                ['name' => 'Mi Rebus / Goreng Spesial',        'price' => 15000],
                ['name' => 'Mi Rebus / Goreng Double Polos',   'price' => 12000],
                ['name' => 'Mi Rebus / Goreng Double Telur',   'price' => 14000],
            ],

            // ================= NASI GORENG =================
            'Nasi Goreng' => [
                ['name' => 'Nasi Goreng Polos', 'price' => 11000],
                ['name' => 'Nasi Goreng Telur', 'price' => 13000],
                ['name' => 'Nasi Goreng Katsu', 'price' => 16000],
                ['name' => 'Nasi Goreng Combo', 'price' => 16000],
            ],

            // ================= KWETIAU =================
            'Kwetiau' => [
                ['name' => 'Kwetiau Polos', 'price' => 11000],
                ['name' => 'Kwetiau Katsu', 'price' => 15000],
            ],

            // ================= AYAM GEPREK =================
            'Ayam Geprek' => [
                ['name' => 'Ayam Geprek', 'price' => 16000],
            ],

            // ================= SPAGHETTI =================
            'Spaghetti' => [
                ['name' => 'Spaghetti Bolognaise Original', 'price' => 15000],
                ['name' => 'Spaghetti Bolognaise Katsu',    'price' => 17000], // TODO: cek harga, buram di foto (kemungkinan 17k)
                ['name' => 'Spaghetti Carbonara Original',  'price' => 15000], // TODO: cek harga, buram di foto (kemungkinan 15k)
                ['name' => 'Spaghetti Carbonara Katsu',     'price' => 15000],
            ],

            // ================= RICE BOWL =================
            'Rice Bowl' => [
                ['name' => 'Nasi Telur',        'price' => 10000],
                ['name' => 'Nasi Nugget Sosis', 'price' => 14000],
                ['name' => 'Nasi Combo',        'price' => 16000],
            ],
        ];

        $sortOrder = 1;
        foreach ($data as $categoryName => $menus) {
            $category = Category::updateOrCreate(
                ['name' => $categoryName],
                [
                    'slug' => Str::slug($categoryName),
                    'sort_order' => $sortOrder++,
                ]
            );

            foreach ($menus as $menu) {
                Menu::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name'        => $menu['name'],
                    ],
                    [
                        'price'       => $menu['price'], // null = harga belum tercantum, isi manual nanti
                        'status'      => $menu['price'] === null ? 'habis' : 'tersedia',
                        'description' => null,
                        'photo'       => null,
                    ]
                );
            }
        }
    }
}

