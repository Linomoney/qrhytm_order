<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    /**
     * Halaman "Pesanan" dari bottom nav: hanya menampilkan pesanan dari sesi HP/browser ini,
     * bukan pesanan pelanggan lain di meja yang sama.
     */
    public function active(): View|RedirectResponse
    {
        $orderIds = session('customer_order_ids', []);
        $customerId = (int) session('customer_id', 0);

        $sessionOrdersQuery = Order::where(function ($q) use ($orderIds, $customerId) {
            if (! empty($orderIds)) {
                $q->whereIn('id', $orderIds);
            } elseif ($customerId > 0) {
                $q->where('customer_id', $customerId);
            } else {
                $q->whereRaw('1 = 0');
            }
        });

        $activeOrder = (clone $sessionOrdersQuery)
            ->where('payment_status', Order::PAYMENT_PAID)
            ->whereIn('order_status', [
                Order::STATUS_DITERIMA,
                Order::STATUS_DIPROSES,
                Order::STATUS_SIAP_DIAMBIL,
            ])
            ->latest()
            ->first();

        if ($activeOrder) {
            return redirect()->route('customer.order.track', $activeOrder);
        }

        $pendingOrder = (clone $sessionOrdersQuery)
            ->where('payment_status', Order::PAYMENT_PENDING)
            ->latest()
            ->first();

        $cartCount = $this->cartService->totalQty();

        return view('customer.order.empty', compact('pendingOrder', 'cartCount'));
    }

    /**
     * Screen 12: Halaman Tracking Status Pesanan Real-time (polling AJAX).
     */
    public function track(Order $order): View|RedirectResponse
    {
        abort_unless($order->customer_id === (int) session('customer_id'), 403);

        if ($order->payment_status !== Order::PAYMENT_PAID) {
            return redirect()->route('customer.payment.show', $order);
        }

        $order->load(['items', 'table']);
        $cartCount = $this->cartService->totalQty();

        return view('customer.order.track', compact('order', 'cartCount'));
    }

    /**
     * Endpoint JSON untuk polling status pesanan tiap beberapa detik.
     */
    public function statusJson(Order $order): JsonResponse
    {
        abort_unless($order->customer_id === (int) session('customer_id'), 403);

        return response()->json([
            'order_status' => $order->order_status,
            'payment_status' => $order->payment_status,
            'queue_number' => $order->queue_number,
            'estimated_minutes' => $order->estimated_minutes,
            'updated_at' => $order->updated_at?->format('H:i'),
        ]);
    }

    /**
     * Pesan Lagi: masukkan ulang item dari pesanan lama yang masih tersedia ke keranjang.
     */
    public function reorder(Order $order): RedirectResponse
    {
        abort_unless($order->customer_id === (int) session('customer_id'), 403);

        $order->load('items.menu');
        $added = 0;

        foreach ($order->items as $item) {
            $menu = $item->menu;
            if ($menu && $menu->status === Menu::STATUS_TERSEDIA && $menu->price !== null) {
                $this->cartService->add($menu, $item->qty, $item->notes);
                $added++;
            }
        }

        if ($added === 0) {
            return back()->with('error', 'Maaf, seluruh item pada pesanan ini sedang tidak tersedia.');
        }

        return redirect()->route('customer.cart.index')
            ->with('success', $added . ' menu dari pesanan sebelumnya ditambahkan ke keranjang.');
    }
}

