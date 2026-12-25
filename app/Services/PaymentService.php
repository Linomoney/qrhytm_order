<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Simulasikan pembayaran berhasil: ubah status ke paid, catat referensi dummy,
     * dan tambahkan poin loyalitas pelanggan secara idempoten.
     */
    public function markPaid(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->payment_status === Order::PAYMENT_PAID) {
                return $lockedOrder;
            }

            $lockedOrder->update([
                'payment_status' => Order::PAYMENT_PAID,
                'order_status' => Order::STATUS_DITERIMA,
            ]);

            $lockedOrder->payment()->updateOrCreate(
                ['order_id' => $lockedOrder->id],
                [
                    'method' => $lockedOrder->payment_method,
                    'amount' => $lockedOrder->total,
                    'status' => Order::PAYMENT_PAID,
                    'paid_at' => now(),
                    'dummy_reference_number' => 'QRH-SIM-' . strtoupper(Str::random(8)),
                ]
            );

            $points = (int) floor($lockedOrder->total / 1000);
            if ($points > 0) {
                $lockedOrder->customer()->increment('loyalty_points', $points);
            }

            return $lockedOrder->fresh(['items', 'table', 'payment', 'customer']);
        });
    }

    /**
     * Simulasikan pembayaran gagal.
     */
    public function markFailed(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order->update(['payment_status' => Order::PAYMENT_FAILED]);

            $order->payment()->updateOrCreate(
                ['order_id' => $order->id],
                [
                    'method' => $order->payment_method,
                    'amount' => $order->total,
                    'status' => Order::PAYMENT_FAILED,
                ]
            );

            return $order->fresh(['payment']);
        });
    }

    /**
     * Ganti metode pembayaran dan reset status ke pending untuk percobaan ulang.
     */
    public function updateMethod(Order $order, string $method): Order
    {
        $order->update([
            'payment_method' => $method,
            'payment_status' => Order::PAYMENT_PENDING,
        ]);

        $order->payment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'method' => $method,
                'amount' => $order->total,
                'status' => Order::PAYMENT_PENDING,
            ]
        );

        return $order->fresh();
    }
}

