<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAuthenticated
{
    /**
     * Memastikan pelanggan sudah login via OTP (tersimpan di session).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $customerId = $request->session()->get('customer_id');

        if (! $customerId || ! Customer::whereKey($customerId)->exists()) {
            $request->session()->forget('customer_id');

            return redirect()->route('customer.login')
                ->with('info', 'Silakan masuk menggunakan nomor telepon terlebih dahulu.');
        }

        return $next($request);
    }
}

