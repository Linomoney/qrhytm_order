@extends('layouts.owner')

@section('title', 'QR Code Meja')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Kelola Meja &amp; QR Code</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">
                Setiap QR dilindungi tanda tangan digital (HMAC) agar URL meja tidak bisa dimanipulasi pelanggan.
            </p>
        </div>

        <a href="{{ route('owner.table.print') }}" target="_blank"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-xs sm:text-sm font-semibold shadow-md hover:opacity-95">
            <span class="material-symbols-outlined text-[18px]">print</span>
            <span>Cetak Semua QR Meja</span>
        </a>
    </div>

    <!-- Tambah Meja Baru -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-6">
        <form method="POST" action="{{ route('owner.table.store') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            <div class="flex-1">
                <input type="text" name="table_number" required placeholder="Nomor meja baru (contoh: 13)"
                       class="w-full px-4 py-2.5 rounded-full bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
            </div>
            <button type="submit"
                    class="px-6 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow-sm hover:opacity-95">
                + Tambah Meja
            </button>
        </form>
        @error('table_number')
            <p class="mt-2 text-xs text-error font-medium px-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Grid QR Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($tables as $table)
            <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm flex flex-col items-center text-center {{ $table->is_active ? '' : 'opacity-60' }}">
                <div class="w-full flex items-center justify-between mb-3">
                    <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary font-heading font-bold text-xs">
                        MEJA {{ $table->table_number }}
                    </span>

                    <form method="POST" action="{{ route('owner.table.toggle', $table) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $table->is_active ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-error-container text-on-error-container' }}">
                            {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>
                </div>

                <!-- QR SVG -->
                <div class="w-44 h-44 p-2 rounded-2xl bg-white border border-outline-variant/40 flex items-center justify-center [&>svg]:w-full [&>svg]:h-full">
                    {!! $table->qrSvg() !!}
                </div>

                <p class="mt-3 text-[11px] text-on-surface-variant break-all line-clamp-2" title="{{ $table->signedQrUrl() }}">
                    {{ $table->signedQrUrl() }}
                </p>

                <div class="mt-4 w-full grid grid-cols-2 gap-2">
                    <a href="{{ $table->signedQrUrl() }}" target="_blank"
                       class="py-2 px-3 rounded-full bg-surface-container-low text-primary text-xs font-semibold hover:bg-surface-container flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                        <span>Tes Scan</span>
                    </a>
                    <a href="{{ route('owner.table.print', ['table' => $table->table_number]) }}" target="_blank"
                       class="py-2 px-3 rounded-full bg-primary-fixed text-on-primary-fixed text-xs font-semibold hover:opacity-90 flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">print</span>
                        <span>Cetak</span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection

