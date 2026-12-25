<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreCashierOrderRequest;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Table;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CashierOrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly PaymentService $paymentService
    ) {
    }

    /**
     * Halaman Kasir / POS untuk input pesanan langsung oleh staf (pelanggan tanpa HP / kendala jaringan).
     */
    public function create(): View
    {
        $tables = Table::where('is_active', true)->orderBy('table_number')->get();
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $menus = Menu::with('category')
            ->available()
            ->whereNotNull('price')
            ->orderByDesc('is_best_seller')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('staff.pos.create', compact('tables', 'categories', 'menus'));
    }

    /**
     * Simpan pesanan dari kasir, tandai lunas, masukkan ke antrean bar, lalu tampilkan struk.
     */
    public function store(StoreCashierOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $table = Table::where('is_active', true)->findOrFail($data['table_id']);

        $menuIds = collect($data['items'])->pluck('menu_id')->unique();
        $menus = Menu::whereIn('id', $menuIds)
            ->available()
            ->whereNotNull('price')
            ->get()
            ->keyBy('id');

        $cartItems = collect();
        foreach ($data['items'] as $idx => $entry) {
            $menu = $menus->get((int) $entry['menu_id']);
            if (! $menu) {
                return back()
                    ->withInput()
                    ->withErrors(['items' => 'Salah satu menu yang dipilih sedang habis atau tidak tersedia.']);
            }

            $qty = max(1, (int) $entry['qty']);
            $notes = isset($entry['notes']) && trim($entry['notes']) !== '' ? trim($entry['notes']) : null;

            $cartItems->push([
                'key' => $menu->id . '_' . $idx,
                'menu' => $menu,
                'qty' => $qty,
                'notes' => $notes,
                'subtotal' => $menu->price * $qty,
            ]);
        }

        $customer = Customer::create([
            'name' => trim($data['customer_name']),
            'loyalty_points' => 0,
        ]);

        $order = $this->orderService->createFromCart(
            $customer,
            $table,
            $cartItems,
            $data['payment_method'],
            $data['notes'] ?? null
        );

        $this->paymentService->markPaid($order);

        return redirect()
            ->route('staff.pos.receipt', $order)
            ->with('success', 'Pesanan ' . $order->order_number . ' untuk ' . $customer->name . ' (MEJA ' . $table->table_number . ') berhasil dibuat dan masuk antrean.');
    }

    /**
     * Halaman Struk Pesanan (siap cetak) untuk pesanan kasir maupun pesanan QR.
     */
    public function receipt(Order $order): View
    {
        $order->load(['items', 'table', 'customer', 'payment']);

        return view('staff.pos.receipt', compact('order'));
    }
}

