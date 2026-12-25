@extends('layouts.staff')

@section('title', 'Struk ' . $order->order_number)

@section('content')
    <div class="max-w-md mx-auto">
        <div class="flex items-center justify-between gap-2 mb-4 print:hidden">
            <a href="{{ route('staff.pos.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold shadow-sm hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Pesanan Kasir Baru</span>
            </a>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary-container text-on-primary text-xs font-semibold shadow-sm hover:opacity-95">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak Struk</span>
            </button>
        </div>

        <!-- Struk Card -->
        <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-md text-on-surface">
            <div class="text-center border-b border-dashed border-outline-variant pb-4 mb-4">
                <img src="{{ asset('images/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh"
                     class="w-12 h-12 rounded-full object-cover mx-auto mb-2 border border-primary-container/20">
                <h1 class="font-heading text-lg font-bold text-primary">Warkop Rindang Teduh</h1>
                <p class="text-[11px] text-on-surface-variant">QRHYTM ORDER · Struk Pembayaran</p>
            </div>

            <div class="space-y-1.5 text-xs border-b border-dashed border-outline-variant pb-4 mb-4">
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">No. Pesanan</span>
                    <span class="font-bold text-primary">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">No. Antrean</span>
                    <span class="font-bold">#{{ $order->queue_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Nama Pelanggan</span>
                    <span class="font-semibold">{{ $order->customer->name ?: 'Pelanggan' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Meja</span>
                    <span class="font-bold">MEJA {{ $order->table->table_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Waktu</span>
                    <span>{{ $order->created_at->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>

            <div class="space-y-2 text-xs border-b border-dashed border-outline-variant pb-4 mb-4">
                @foreach ($order->items as $item)
                    <div>
                        <div class="flex justify-between font-medium">
                            <span>{{ $item->qty }}x {{ $item->menu_name }}</span>
                            <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($item->notes)
                            <p class="text-[11px] text-on-surface-variant pl-3">Catatan: {{ $item->notes }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($order->notes)
                <p class="text-xs text-on-surface-variant mb-3">Catatan Pesanan: <strong>{{ $order->notes }}</strong></p>
            @endif

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between text-xs text-on-surface-variant">
                    <span>Metode Bayar</span>
                    <span class="font-semibold uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                </div>
                <div class="flex justify-between font-heading font-bold text-base text-primary pt-1">
                    <span>Total (LUNAS)</span>
                    <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>

            <p class="mt-5 pt-4 border-t border-dashed border-outline-variant text-center text-[11px] text-on-surface-variant">
                Terima kasih telah berkunjung ke Warkop Rindang Teduh!
            </p>
        </div>

        <div class="mt-4 text-center print:hidden">
            <a href="{{ route('staff.order.index') }}" class="text-xs font-semibold text-primary hover:underline">
                Kembali ke Daftar Antrean Bar →
            </a>
        </div>
    </div>
@endsection

