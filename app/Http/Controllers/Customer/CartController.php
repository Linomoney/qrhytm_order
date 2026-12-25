<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddToCartRequest;
use App\Models\Menu;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    /**
     * Halaman Keranjang Pelanggan.
     */
    public function index(): View
    {
        $tableNumber = session('table_number', '01');
        $items = $this->cartService->items();
        $subtotal = $this->cartService->subtotal();
        $serviceFee = $this->cartService->serviceFee();
        $total = $this->cartService->total();

        return view('customer.cart.index', compact(
            'tableNumber',
            'items',
            'subtotal',
            'serviceFee',
            'total'
        ));
    }

    /**
     * Tambah item ke keranjang.
     */
    public function add(AddToCartRequest $request): RedirectResponse
    {
        $menu = Menu::findOrFail($request->integer('menu_id'));

        if ($menu->status !== Menu::STATUS_TERSEDIA || $menu->price === null) {
            return back()->with('error', 'Menu "' . $menu->name . '" sedang tidak tersedia.');
        }

        $this->cartService->add(
            $menu,
            $request->integer('qty', 1),
            $request->validated('notes')
        );

        return back()->with('success', '"' . $menu->name . '" ditambahkan ke keranjang.');
    }

    /**
     * Ubah jumlah item di keranjang.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cartService->updateQty($data['key'], (int) $data['qty']);

        return back();
    }

    /**
     * Hapus item dari keranjang.
     */
    public function remove(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'key' => ['required', 'string'],
        ]);

        $this->cartService->remove($data['key']);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}

