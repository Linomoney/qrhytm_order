<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    /**
     * Halaman Menu: search bar, chip kategori horizontal, daftar menu, floating cart bar.
     */
    public function index(Request $request): View
    {
        $tableNumber = session('table_number', '01');
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        $menus = Menu::with('category')
            ->whereNotNull('price')
            ->when($request->filled('category'), function ($q) use ($request) {
                $cat = trim((string) $request->query('category'));
                $q->whereHas('category', function ($cq) use ($cat) {
                    $cq->where('slug', $cat)->orWhere('id', $cat);
                });
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . trim((string) $request->query('search')) . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term)
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', $term));
                });
            })
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 ELSE 1 END")
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $cartCount = $this->cartService->totalQty();
        $cartTotal = $this->cartService->total();

        return view('customer.menu.index', compact(
            'tableNumber',
            'categories',
            'menus',
            'cartCount',
            'cartTotal'
        ));
    }

    /**
     * Halaman Detail Menu: foto besar, deskripsi, kontrol jumlah, catatan tambahan.
     */
    public function show(Menu $menu): View
    {
        $menu->load('category');
        $tableNumber = session('table_number', '01');
        $cartCount = $this->cartService->totalQty();

        return view('customer.menu.show', compact('menu', 'tableNumber', 'cartCount'));
    }
}

