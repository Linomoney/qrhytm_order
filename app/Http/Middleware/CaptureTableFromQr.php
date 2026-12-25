<?php

namespace App\Http\Middleware;

use App\Models\Table;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureTableFromQr
{
    /**
     * Memastikan nomor meja hanya bisa diatur lewat URL QR bertanda tangan (signed),
     * sehingga pelanggan tidak bisa iseng mengubah ?table=03 menjadi ?table=01 di address bar.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->filled('table')) {
            $raw = trim((string) $request->query('table'));
            $normalized = str_pad(preg_replace('/\D/', '', $raw) ?: $raw, 2, '0', STR_PAD_LEFT);
            $sig = $request->query('sig');

            $table = Table::where('is_active', true)
                ->where(function ($q) use ($raw, $normalized) {
                    $q->where('table_number', $normalized)
                      ->orWhere('table_number', $raw)
                      ->orWhere('qr_slug', $raw);
                })
                ->first();

            if ($table && $table->hasValidSignature($sig)) {
                $request->session()->put('table_id', $table->id);
                $request->session()->put('table_number', $table->table_number);
            } else {
                // Tolak manipulasi parameter ?table= tanpa signature yang sah
                $request->session()->flash('error', 'QR Meja tidak valid atau telah dimodifikasi. Silakan scan ulang QR resmi di meja Anda.');
            }
        }

        if (! $request->session()->has('table_id')) {
            $defaultTable = Table::where('is_active', true)->orderBy('table_number')->first();
            if ($defaultTable) {
                $request->session()->put('table_id', $defaultTable->id);
                $request->session()->put('table_number', $defaultTable->table_number);
            }
        }

        return $next($request);
    }
}
