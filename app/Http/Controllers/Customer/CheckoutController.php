<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Table;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly OrderService $orderService
    ) {
    }

    /**
     * Halaman Checkout: ringkasan pesanan, poin loyalitas, pilihan metode pembayaran.
     */
    public function index(): View|RedirectResponse
    {
        $items = $this->cartService->items();
        if ($items->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('info', 'Keranjang masih kosong.');
        }

        $customer = session('customer_id') ? Customer::find(session('customer_id')) : null;
        $tableNumber = session('table_number', '01');
        $subtotal = $this->cartService->subtotal();
        $serviceFee = $this->cartService->serviceFee();
        $total = $this->cartService->total();
        $estimatedPoints = (int) floor($total / 1000);

        return view('customer.checkout.index', compact(
            'customer',
            'tableNumber',
            'items',
            'subtotal',
            'serviceFee',
            'total',
            'estimatedPoints'
        ));
    }

    /**
     * Proses Checkout -> buat Order & Payment pending -> arahkan ke halaman Payment.
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $items = $this->cartService->items();
        if ($items->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang kosong, tidak bisa checkout.');
        }

        $customerName = trim($request->validated('customer_name'));
        $customer = session('customer_id') ? Customer::find(session('customer_id')) : null;

        if (! $customer || strcasecmp((string) $customer->name, $customerName) !== 0) {
            $customer = Customer::create([
                'name' => $customerName,
                'loyalty_points' => 0,
            ]);
        }

        session([
            'customer_id' => $customer->id,
            'customer_name' => $customer->name,
        ]);

        $table = Table::find(session('table_id'))
            ?? Table::where('is_active', true)->orderBy('table_number')->firstOrFail();

        $order = $this->orderService->createFromCart(
            $customer,
            $table,
            $items,
            $request->validated('payment_method'),
            $request->validated('notes')
        );

        $this->cartService->clear();
        $request->session()->push('customer_order_ids', $order->id);

        return redirect()->route('customer.payment.proceed', $order);
    }

    /**
     * Halaman Preview Pembayaran (akan dilengkapi penuh di Modul 3: Payment Dummy & QRIS).
     */
    public function paymentPreview(Order $order): View
    {
        abort_unless($order->customer_id === (int) session('customer_id'), 403);
        $order->load(['items', 'table']);

        return view('customer.payment.preview', compact('order'));
    }
}

