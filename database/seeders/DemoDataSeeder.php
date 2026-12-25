<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Table;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Seeder data dummy pelanggan, badge populer, dan transaksi contoh
     * (mengacu pada skenario prototype QRHYTM ORDER dengan menu Warkop Rindang Teduh).
     */
    public function run(): void
    {
        // 1. Tandai beberapa menu populer & tambahkan deskripsi singkat (tanpa mengubah nama/harga menu)
        $highlights = [
            'Aren Latte' => ['badge' => 'Best Seller', 'desc' => 'Perpaduan espresso house blend, susu segar creamy, dan manisnya gula aren asli.'],
            'Dirty Matcha Latte' => ['badge' => 'Favorit', 'desc' => 'Matcha Jepang autentik dengan susu segar dan shot espresso nikmat.'],
            'Nasi Goreng Katsu' => ['badge' => 'Favorit', 'desc' => 'Nasi goreng gurih khas Rindang Teduh dengan topping chicken katsu renyah.'],
            'Ayam Geprek' => ['badge' => 'Best Seller', 'desc' => 'Ayam renyah dengan sambal bawang pedas segar dan nasi hangat.'],
            'Thai Tea' => ['badge' => 'Favorit', 'desc' => 'Teh susu ala Thailand yang creamy dan menyegarkan.'],
            'Americano' => ['badge' => null, 'desc' => 'Double shot espresso house blend dengan air mineral dingin yang menyegarkan.'],
            'Blueberry Cheese Drink' => ['badge' => 'Favorit', 'desc' => 'Kesegaran selai blueberry manis asam berpadu dengan cheese cream lembut.'],
        ];

        foreach ($highlights as $name => $meta) {
            Menu::where('name', $name)->update([
                'is_best_seller' => true,
                'badge' => $meta['badge'],
                'description' => $meta['desc'],
            ]);
        }

        // 2. Pelanggan dummy dari prototype
        $budi = Customer::updateOrCreate(
            ['name' => 'Budi Santoso'],
            ['loyalty_points' => 120]
        );
        $siti = Customer::updateOrCreate(
            ['name' => 'Siti Rahmawati'],
            ['loyalty_points' => 85]
        );
        $andi = Customer::updateOrCreate(
            ['name' => 'Andi Wijaya'],
            ['loyalty_points' => 60]
        );
        $dewi = Customer::updateOrCreate(
            ['name' => 'Dewi Lestari'],
            ['loyalty_points' => 45]
        );

        $table02 = Table::where('table_number', '02')->first() ?? Table::first();
        $table03 = Table::where('table_number', '03')->first() ?? Table::first();
        $table05 = Table::where('table_number', '05')->first() ?? Table::first();
        $table07 = Table::where('table_number', '07')->first() ?? Table::first();

        if (! $table05) {
            return;
        }

        $todayStr = now()->format('Ymd');

        // 3. Transaksi contoh (hari ini & beberapa hari terakhir untuk grafik/laporan)
        $sampleOrders = [
            [
                'order_number' => "#QRH-{$todayStr}-001",
                'queue_number' => 1,
                'customer' => $budi,
                'table' => $table05,
                'payment_method' => 'qris',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_DITERIMA,
                'created_at' => now()->subMinutes(12),
                'items' => [
                    ['name' => 'Nasi Goreng Katsu', 'qty' => 1, 'notes' => 'Pedas Sedang'],
                    ['name' => 'Aren Latte', 'qty' => 2, 'notes' => 'Less Sugar'],
                ],
            ],
            [
                'order_number' => "#QRH-{$todayStr}-002",
                'queue_number' => 2,
                'customer' => $siti,
                'table' => $table02,
                'payment_method' => 'qris',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_DITERIMA,
                'created_at' => now()->subMinutes(8),
                'items' => [
                    ['name' => 'Dirty Matcha Latte', 'qty' => 1, 'notes' => 'Less Sugar'],
                    ['name' => 'Roti Bakar Coklat Keju', 'qty' => 1, 'notes' => null],
                ],
            ],
            [
                'order_number' => "#QRH-{$todayStr}-003",
                'queue_number' => 3,
                'customer' => $andi,
                'table' => $table03,
                'payment_method' => 'e-wallet',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_DIPROSES,
                'created_at' => now()->subMinutes(22),
                'items' => [
                    ['name' => 'Ayam Geprek', 'qty' => 2, 'notes' => 'Sambal pisah'],
                    ['name' => 'Lychee Tea', 'qty' => 2, 'notes' => 'Es normal'],
                ],
            ],
            [
                'order_number' => "#QRH-{$todayStr}-004",
                'queue_number' => 4,
                'customer' => $dewi,
                'table' => $table07,
                'payment_method' => 'tunai',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_SIAP_DIAMBIL,
                'created_at' => now()->subMinutes(35),
                'items' => [
                    ['name' => 'Thai Tea', 'qty' => 2, 'notes' => null],
                    ['name' => 'French Fries', 'qty' => 1, 'notes' => 'Saos sambal'],
                ],
            ],
            [
                'order_number' => "#QRH-{$todayStr}-005",
                'queue_number' => 5,
                'customer' => $budi,
                'table' => $table05,
                'payment_method' => 'qris',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_SELESAI,
                'created_at' => now()->subHours(2),
                'items' => [
                    ['name' => 'Aren Latte', 'qty' => 1, 'notes' => null],
                    ['name' => 'Pancong Coklat Keju', 'qty' => 1, 'notes' => null],
                ],
            ],
            // Transaksi kemarin & beberapa hari lalu (untuk grafik 7 hari & riwayat)
            [
                'order_number' => '#QRH-' . now()->subDay()->format('Ymd') . '-001',
                'queue_number' => 1,
                'customer' => $budi,
                'table' => $table05,
                'payment_method' => 'qris',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_SELESAI,
                'created_at' => now()->subDay()->setTime(14, 15),
                'items' => [
                    ['name' => 'Aren Latte', 'qty' => 2, 'notes' => 'Normal Ice'],
                    ['name' => 'Mixed Platter', 'qty' => 1, 'notes' => null],
                ],
            ],
            [
                'order_number' => '#QRH-' . now()->subDays(2)->format('Ymd') . '-001',
                'queue_number' => 1,
                'customer' => $siti,
                'table' => $table02,
                'payment_method' => 'transfer_bank',
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_SELESAI,
                'created_at' => now()->subDays(2)->setTime(16, 40),
                'items' => [
                    ['name' => 'Spaghetti Bolognaise Original', 'qty' => 2, 'notes' => null],
                    ['name' => 'Blueberry Cheese Drink', 'qty' => 2, 'notes' => null],
                ],
            ],
            [
                'order_number' => '#QRH-' . now()->subDays(3)->format('Ymd') . '-001',
                'queue_number' => 1,
                'customer' => $budi,
                'table' => $table05,
                'payment_method' => 'qris',
                'payment_status' => Order::PAYMENT_FAILED,
                'order_status' => Order::STATUS_DIBATALKAN,
                'created_at' => now()->subDays(3)->setTime(13, 5),
                'items' => [
                    ['name' => 'Americano', 'qty' => 1, 'notes' => 'Less Ice'],
                ],
            ],
        ];

        foreach ($sampleOrders as $entry) {
            if (Order::where('order_number', $entry['order_number'])->exists()) {
                continue;
            }

            $subtotal = 0;
            $resolvedItems = [];
            foreach ($entry['items'] as $itemData) {
                $menu = Menu::where('name', $itemData['name'])->first();
                if (! $menu || $menu->price === null) {
                    continue;
                }
                $lineSubtotal = $menu->price * $itemData['qty'];
                $subtotal += $lineSubtotal;
                $resolvedItems[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => $menu->price,
                    'qty' => $itemData['qty'],
                    'subtotal' => $lineSubtotal,
                    'notes' => $itemData['notes'],
                ];
            }

            if (empty($resolvedItems)) {
                continue;
            }

            $order = Order::create([
                'customer_id' => $entry['customer']->id,
                'table_id' => $entry['table']->id,
                'queue_number' => $entry['queue_number'],
                'order_number' => $entry['order_number'],
                'subtotal' => $subtotal,
                'service_fee' => 0,
                'total' => $subtotal,
                'payment_method' => $entry['payment_method'],
                'payment_status' => $entry['payment_status'],
                'order_status' => $entry['order_status'],
                'estimated_minutes' => 15,
                'created_at' => $entry['created_at'],
                'updated_at' => $entry['created_at'],
            ]);

            foreach ($resolvedItems as $ri) {
                $order->items()->create($ri);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $entry['payment_method'],
                'amount' => $subtotal,
                'status' => $entry['payment_status'],
                'paid_at' => $entry['payment_status'] === Order::PAYMENT_PAID ? $entry['created_at'] : null,
                'dummy_reference_number' => $entry['payment_status'] === Order::PAYMENT_PAID ? 'QRH-DEMO-' . $order->id : null,
            ]);
        }
    }
}

