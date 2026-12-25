<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Table;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    /**
     * Endpoint resmi hasil scan QR Code meja: memvalidasi signature HMAC
     * agar nomor meja tidak bisa dipalsukan lewat edit URL manual.
     */
    public function scan(Request $request, Table $table): RedirectResponse
    {
        abort_unless($table->is_active, 404, 'Meja tidak aktif.');
        abort_unless(
            $table->hasValidSignature($request->query('sig')),
            403,
            'QR Code meja tidak valid atau telah dimodifikasi. Silakan scan ulang QR resmi di meja Anda.'
        );

        $request->session()->put('table_id', $table->id);
        $request->session()->put('table_number', $table->table_number);

        return redirect()->route('customer.home');
    }

    /**
     * Beranda Pelanggan: sapaan, badge meja terkunci, kategori pill (filter langsung), menu populer, rekomendasi.
     */
    public function index(Request $request): View
    {
        $customer = session('customer_id') ? Customer::find(session('customer_id')) : null;
        $tableNumber = session('table_number', '01');
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $selectedCategorySlug = trim((string) $request->query('category', ''));

        $activeCategory = $selectedCategorySlug !== ''
            ? $categories->first(fn ($c) => $c->slug === $selectedCategorySlug || (string) $c->id === $selectedCategorySlug)
            : null;

        $popularMenus = Menu::with('category')
            ->available()
            ->whereNotNull('price')
            ->where(function ($q) {
                $q->where('is_best_seller', true)
                  ->orWhereNotNull('badge');
            })
            ->take(8)
            ->get();

        if ($popularMenus->isEmpty()) {
            $popularMenus = Menu::with('category')
                ->available()
                ->whereNotNull('price')
                ->take(6)
                ->get();
        }

        if ($activeCategory) {
            $recommendedMenus = Menu::with('category')
                ->available()
                ->whereNotNull('price')
                ->where('category_id', $activeCategory->id)
                ->orderBy('name')
                ->get();
        } else {
            $recommendedMenus = Menu::with('category')
                ->available()
                ->whereNotNull('price')
                ->inRandomOrder()
                ->take(6)
                ->get();
        }

        $cartCount = $this->cartService->totalQty();
        $cartTotal = $this->cartService->total();

        return view('customer.home', compact(
            'customer',
            'tableNumber',
            'categories',
            'activeCategory',
            'popularMenus',
            'recommendedMenus',
            'cartCount',
            'cartTotal'
        ));
    }
}

