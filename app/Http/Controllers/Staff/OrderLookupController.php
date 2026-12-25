<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderLookupController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    /**
     * Halaman Cek Pesanan / Antisipasi Komplain di Kasir:
     * Cari berdasarkan nama pelanggan, nomor pesanan, nomor antrean, atau nomor meja.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $filter = $request->string('filter', 'all')->toString();
        $range = $request->string('range', 'today')->toString();

        $orders = Order::with(['items', 'table', 'customer', 'payment'])
            ->when($range === 'today', fn ($query) => $query->whereDate('created_at', now()->toDateString()))
            ->when($range === '7days', fn ($query) => $query->where('created_at', '>=', now()->subDays(6)->startOfDay()))
            ->when($q !== '', function ($query) use ($q) {
                $like = '%' . $q . '%';
                $digits = preg_replace('/\D/', '', $q);

                $query->where(function ($sub) use ($like, $digits) {
                    $sub->where('order_number', 'like', $like)
                        ->orWhereHas('customer', fn ($cq) => $cq->where('name', 'like', $like))
                        ->orWhereHas('table', fn ($tq) => $tq->where('table_number', 'like', $like));

                    if ($digits !== '') {
                        $sub->orWhere('queue_number', (int) $digits);
                    }
                });
            })
            ->when($filter === 'paid', fn ($query) => $query->where('payment_status', Order::PAYMENT_PAID))
            ->when($filter === 'unpaid', fn ($query) => $query->whereIn('payment_status', [Order::PAYMENT_PENDING, Order::PAYMENT_FAILED]))
            ->when($filter === 'selesai', fn ($query) => $query->where('order_status', Order::STATUS_SELESAI))
            ->when($filter === 'dibatalkan', fn ($query) => $query->where('order_status', Order::STATUS_DIBATALKAN))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('staff.lookup.index', compact('orders', 'q', 'filter', 'range'));
    }

    /**
     * Konfirmasi pembayaran di kasir jika pembayaran QR pelanggan sebelumnya pending/gagal.
     */
    public function markPaid(Order $order): RedirectResponse
    {
        if ($order->payment_status === Order::PAYMENT_PAID) {
            return back()->with('success', 'Pesanan ' . $order->order_number . ' sudah berstatus Lunas.');
        }

        $this->paymentService->markPaid($order);

        return back()->with('success', 'Pesanan ' . $order->order_number . ' ditandai Lunas dan masuk ke antrean bar.');
    }

    /**
     * Batalkan pesanan jika terjadi komplain atau pembatalan di kasir.
     */
    public function cancel(Order $order): RedirectResponse
    {
        $order->update(['order_status' => Order::STATUS_DIBATALKAN]);

        return back()->with('success', 'Pesanan ' . $order->order_number . ' telah dibatalkan.');
    }
}

