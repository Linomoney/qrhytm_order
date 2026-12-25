<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderQueueController extends Controller
{
    /**
     * Screen 16: Dashboard Pesanan Masuk (hanya yang sudah paid, urut nomor antrean).
     */
    public function index(Request $request): View
    {
        $tab = $request->string('status', 'aktif')->toString();
        $today = now()->toDateString();

        $basePaidToday = Order::where('payment_status', Order::PAYMENT_PAID)
            ->whereDate('created_at', $today);

        $counts = [
            'diterima' => (clone $basePaidToday)->where('order_status', Order::STATUS_DITERIMA)->count(),
            'diproses' => (clone $basePaidToday)->where('order_status', Order::STATUS_DIPROSES)->count(),
            'siap_diambil' => (clone $basePaidToday)->where('order_status', Order::STATUS_SIAP_DIAMBIL)->count(),
            'selesai' => (clone $basePaidToday)->where('order_status', Order::STATUS_SELESAI)->count(),
        ];

        $orders = Order::with(['items', 'table', 'customer'])
            ->where('payment_status', Order::PAYMENT_PAID)
            ->when($tab === 'aktif', fn ($q) => $q->whereIn('order_status', [
                Order::STATUS_DITERIMA,
                Order::STATUS_DIPROSES,
                Order::STATUS_SIAP_DIAMBIL,
            ]))
            ->when(in_array($tab, [
                Order::STATUS_DITERIMA,
                Order::STATUS_DIPROSES,
                Order::STATUS_SIAP_DIAMBIL,
                Order::STATUS_SELESAI,
            ], true), function ($q) use ($tab, $today) {
                $q->where('order_status', $tab);
                if ($tab === Order::STATUS_SELESAI) {
                    $q->whereDate('created_at', $today);
                }
            })
            ->orderBy('queue_number')
            ->orderBy('created_at')
            ->get();

        return view('staff.order.index', compact('orders', 'counts', 'tab'));
    }

    /**
     * Endpoint polling JSON untuk cek apakah ada pesanan baru atau perubahan antrean.
     */
    public function poll(): JsonResponse
    {
        $today = now()->toDateString();
        $activeCount = Order::where('payment_status', Order::PAYMENT_PAID)
            ->whereDate('created_at', $today)
            ->whereIn('order_status', [
                Order::STATUS_DITERIMA,
                Order::STATUS_DIPROSES,
                Order::STATUS_SIAP_DIAMBIL,
            ])
            ->count();

        $latestUpdated = Order::where('payment_status', Order::PAYMENT_PAID)
            ->max('updated_at');

        return response()->json([
            'active_count' => $activeCount,
            'latest_updated' => (string) $latestUpdated,
        ]);
    }

    /**
     * Screen 17: Detail Pesanan Masuk untuk Staf Bar.
     */
    public function show(Order $order): View
    {
        abort_unless($order->payment_status === Order::PAYMENT_PAID, 404);
        $order->load(['items', 'table', 'customer', 'payment']);

        return view('staff.order.show', compact('order'));
    }

    /**
     * Perbarui status pesanan (diterima -> diproses -> siap_diambil -> selesai).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->payment_status === Order::PAYMENT_PAID, 404);

        $data = $request->validate([
            'order_status' => ['required', Rule::in([
                Order::STATUS_DITERIMA,
                Order::STATUS_DIPROSES,
                Order::STATUS_SIAP_DIAMBIL,
                Order::STATUS_SELESAI,
            ])],
        ]);

        $order->update(['order_status' => $data['order_status']]);

        $labels = [
            Order::STATUS_DITERIMA => 'Pesanan Diterima',
            Order::STATUS_DIPROSES => 'Sedang Diproses',
            Order::STATUS_SIAP_DIAMBIL => 'Siap Diambil',
            Order::STATUS_SELESAI => 'Selesai',
        ];

        return back()->with('success', 'Status ' . $order->order_number . ' diperbarui menjadi "' . $labels[$data['order_status']] . '".');
    }
}

