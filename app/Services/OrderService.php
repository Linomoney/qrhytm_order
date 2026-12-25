<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Buat pesanan baru beserta snapshot item & record pembayaran pending dalam satu transaksi.
     *
     * @param Collection<int, array{key: string, menu: \App\Models\Menu, qty: int, notes: ?string, subtotal: int}> $cartItems
     */
    public function createFromCart(
        Customer $customer,
        Table $table,
        Collection $cartItems,
        string $paymentMethod = 'qris',
        ?string $orderNotes = null
    ): Order {
        return DB::transaction(function () use ($customer, $table, $cartItems, $paymentMethod, $orderNotes) {
            $today = now()->toDateString();

            // Kunci baris hari ini agar nomor antrean & kode pesanan unik meski bersamaan
            $lastQueue = Order::whereDate('created_at', $today)
                ->lockForUpdate()
                ->max('queue_number') ?? 0;

            $queueNumber = $lastQueue + 1;
            $orderNumber = '#QRH-' . now()->format('Ymd') . '-' . str_pad((string) $queueNumber, 3, '0', STR_PAD_LEFT);

            $subtotal = $cartItems->sum('subtotal');
            $serviceFee = 0;
            $total = $subtotal + $serviceFee;

            $order = Order::create([
                'customer_id' => $customer->id,
                'table_id' => $table->id,
                'queue_number' => $queueNumber,
                'order_number' => $orderNumber,
                'subtotal' => $subtotal,
                'service_fee' => $serviceFee,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_status' => Order::PAYMENT_PENDING,
                'order_status' => Order::STATUS_DITERIMA,
                'notes' => $orderNotes,
                'estimated_minutes' => 15,
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'menu_id' => $item['menu']->id,
                    'menu_name' => $item['menu']->name,
                    'unit_price' => $item['menu']->price,
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'amount' => $total,
                'status' => Order::PAYMENT_PENDING,
            ]);

            return $order;
        });
    }
}

