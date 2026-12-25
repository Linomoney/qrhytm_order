<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    /**
     * Halaman Pembayaran: langsung arahkan ke halaman QRIS / instruksi pembayaran sesuai metode yang dipilih di Checkout.
     */
    public function show(Order $order): RedirectResponse
    {
        $this->authorizeCustomerOrder($order);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('customer.order.success', $order);
        }

        return redirect()->route('customer.payment.proceed', $order);
    }

    /**
     * Proses pilihan metode dan tampilkan halaman QRIS / Instruksi Pembayaran Dummy.
     */
    public function proceed(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorizeCustomerOrder($order);

        if ($order->payment_status === Order::PAYMENT_PAID) {
            return redirect()->route('customer.order.success', $order);
        }

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'payment_method' => ['required', Rule::in(['qris', 'transfer_bank', 'e-wallet', 'tunai'])],
            ]);
            $order = $this->paymentService->updateMethod($order, $data['payment_method']);
        }

        $order->load(['items', 'table', 'payment']);

        return view('customer.payment.qris', compact('order'));
    }

    /**
     * Endpoint dev-only untuk simulasi pembayaran Berhasil atau Gagal.
     */
    public function simulate(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeCustomerOrder($order);

        $data = $request->validate([
            'outcome' => ['required', Rule::in(['success', 'failed'])],
        ]);

        if ($data['outcome'] === 'success') {
            $this->paymentService->markPaid($order);

            return redirect()->route('customer.order.success', $order);
        }

        $this->paymentService->markFailed($order);

        return redirect()
            ->route('customer.payment.proceed', $order)
            ->with('error', 'Simulasi pembayaran gagal. Silakan coba lagi.');
    }

    /**
     * Screen 11: Halaman Order Success setelah pembayaran lunas.
     */
    public function success(Order $order): View|RedirectResponse
    {
        $this->authorizeCustomerOrder($order);

        if ($order->payment_status !== Order::PAYMENT_PAID) {
            return redirect()->route('customer.payment.show', $order);
        }

        $order->load(['items', 'table', 'payment']);
        $earnedPoints = (int) floor($order->total / 1000);

        return view('customer.order.success', compact('order', 'earnedPoints'));
    }

    private function authorizeCustomerOrder(Order $order): void
    {
        abort_unless($order->customer_id === (int) session('customer_id'), 403);
    }
}

