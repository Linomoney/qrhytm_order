<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableController extends Controller
{
    /**
     * Daftar seluruh meja beserta QR Code bertanda tangan (signed) yang siap cetak.
     */
    public function index(): View
    {
        $tables = Table::orderBy('table_number')->get();

        return view('owner.table.index', compact('tables'));
    }

    /**
     * Tambah meja baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'table_number' => ['required', 'string', 'max:10', 'unique:table,table_number'],
        ], [
            'table_number.required' => 'Nomor meja wajib diisi.',
            'table_number.unique' => 'Nomor meja sudah terdaftar.',
        ]);

        $num = str_pad(trim($data['table_number']), 2, '0', STR_PAD_LEFT);

        Table::create([
            'table_number' => $num,
            'qr_slug' => 'meja-' . strtolower($num),
            'is_active' => true,
        ]);

        return back()->with('success', 'Meja ' . $num . ' beserta QR Code-nya berhasil dibuat.');
    }

    /**
     * Aktifkan / nonaktifkan meja.
     */
    public function toggle(Table $table): RedirectResponse
    {
        $table->update(['is_active' => ! $table->is_active]);

        return back()->with('success', 'Status Meja ' . $table->table_number . ' diperbarui.');
    }

    /**
     * Halaman cetak QR Code Meja (semua meja aktif atau 1 meja spesifik).
     */
    public function print(Request $request): View
    {
        $tables = Table::where('is_active', true)
            ->when($request->filled('table'), fn ($q) => $q->where('table_number', $request->string('table')))
            ->orderBy('table_number')
            ->get();

        return view('owner.table.print', compact('tables'));
    }
}

