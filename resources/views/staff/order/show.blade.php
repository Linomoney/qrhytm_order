@extends('layouts.staff')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.order.index') }}"
                   class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </a>
                <div>
                    <h1 class="font-heading text-xl font-bold text-on-surface">{{ $order->order_number }}</h1>
                    <p class="text-xs text-on-surface-variant">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('staff.pos.receipt', $order) }}"
                   class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold shadow-sm hover:bg-surface-container">
                    <span class="material-symbols-outlined text-[15px]">print</span>
                    <span>Struk</span>
                </a>
                <span class="px-4 py-1.5 rounded-full bg-primary-container text-on-primary font-heading font-bold text-sm">
                    Antrean #{{ $order->queue_number }}
                </span>
            </div>
        </div>

        <!-- Customer & Table Card -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[22px]">table_restaurant</span>
                </div>
                <div>
                    <p class="font-heading text-base font-bold text-on-surface">MEJA {{ $order->table->table_number }}</p>
                    <p class="text-xs text-on-surface-variant">
                        Pemesan: {{ $order->customer->name ?: 'Pelanggan' }}
                    </p>
                </div>
            </div>

            <span class="px-3 py-1 rounded-full bg-secondary-container/60 text-on-secondary-container text-xs font-bold">
                {{ strtoupper($order->payment_method) }} · LUNAS
            </span>
        </div>

        <!-- Order Items -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-4">
            <h2 class="font-heading text-base font-bold text-on-surface mb-3">Daftar Pesanan ({{ $order->items->sum('qty') }} Item)</h2>

            <div class="divide-y divide-surface-container">
                @foreach ($order->items as $item)
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-on-surface">
                                <span class="text-primary font-bold">{{ $item->qty }}x</span> {{ $item->menu_name }}
                            </p>
                            @if ($item->notes)
                                <p class="text-xs text-error font-medium mt-0.5">Catatan: {{ $item->notes }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-on-surface">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-t border-surface-container flex justify-between font-heading font-bold text-base text-primary">
                <span>Total Pembayaran</span>
                <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Update Status Panel -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <h2 class="font-heading text-base font-bold text-on-surface mb-3">Perbarui Status Pesanan</h2>

            <form method="POST" action="{{ route('staff.order.update-status', $order) }}" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                @csrf
                @method('PATCH')
                @php
                    $statuses = [
                        'diterima' => 'Diterima',
                        'diproses' => 'Diproses',
                        'siap_diambil' => 'Siap Diambil',
                        'selesai' => 'Selesai',
                    ];
                @endphp

                @foreach ($statuses as $val => $label)
                    <button type="submit" name="order_status" value="{{ $val }}"
                            class="py-3 px-3 rounded-full text-xs font-semibold transition-all {{ $order->order_status === $val ? 'bg-primary-container text-on-primary shadow-md' : 'bg-surface-container-low text-on-surface hover:bg-surface-container' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </form>
        </div>
    </div>
@endsection

