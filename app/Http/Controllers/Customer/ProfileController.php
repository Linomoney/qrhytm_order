<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    /**
     * Screen 14: Profil Pelanggan.
     */
    public function show(): View
    {
        $customer = Customer::findOrFail(session('customer_id'));
        $tableNumber = session('table_number', '01');
        $cartCount = $this->cartService->totalQty();

        return view('customer.profile.show', compact('customer', 'tableNumber', 'cartCount'));
    }

    /**
     * Perbarui nama panggilan pelanggan.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
        ]);

        $customer = Customer::findOrFail(session('customer_id'));
        $customer->update(['name' => trim($data['name'])]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}

