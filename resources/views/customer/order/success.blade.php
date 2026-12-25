@extends('layouts.customer')

@section('title', 'Struk & Pembayaran Berhasil')
@section('container_class', 'max-w-md mx-auto px-4 py-8')

@section('content')
    <div class="rounded-3xl bg-surface-container-lowest p-6 sm:p-7 shadow-md text-center">
        <!-- Animated Success Check -->
        <div class="w-20 h-20 mx-auto rounded-full bg-secondary-container/60 text-on-secondary-container flex items-center justify-center mb-4 animate-bounce">
            <span class="material-symbols-outlined text-[44px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-secondary-container/50 text-on-secondary-container text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-secondary"></span>
            LUNAS · {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
        </span>

        <h1 class="mt-3 font-heading text-2xl font-bold text-on-surface">Pembayaran Berhasil!</h1>
        <p class="text-sm text-on-surface-variant mt-1">
            Terima kasih <strong>{{ $order->customer->name ?: 'Pelanggan' }}</strong>, pesananmu sudah masuk antrean bar.
        </p>

        <!-- Struk / Receipt Card -->
        <div class="mt-5 p-4 rounded-2xl bg-surface-container-low text-left space-y-2.5">
            <div class="flex items-center justify-between">
                <span class="text-xs text-on-surface-variant">Nomor Pesanan</span>
                <div class="flex items-center gap-1.5">
                    <span id="order-number-text" class="font-heading font-bold text-sm text-primary">{{ $order->order_number }}</span>
                    <button type="button" id="copy-order-btn" title="Salin nomor pesanan"
                            class="w-7 h-7 rounded-full bg-surface-container-lowest text-primary shadow-sm flex items-center justify-center hover:bg-primary-fixed">
                        <span class="material-symbols-outlined text-[15px]">content_copy</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs text-on-surface-variant">Nomor Antrean</span>
                <span class="px-3 py-0.5 rounded-full bg-primary-container text-on-primary font-heading font-bold text-sm">
                    #{{ $order->queue_number }}
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs text-on-surface-variant">Nomor Meja</span>
                <span class="font-semibold text-sm text-on-surface">MEJA {{ $order->table->table_number }}</span>
            </div>

            <div class="pt-2 border-t border-surface-container space-y-1">
                <p class="text-[11px] font-semibold text-on-surface-variant uppercase">Rincian Struk</p>
                @foreach ($order->items as $item)
                    <div class="flex justify-between text-xs text-on-surface">
                        <span>{{ $item->qty }}x {{ $item->menu_name }}</span>
                        <span class="font-semibold">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-2.5 border-t border-surface-container flex items-center justify-between">
                <span class="text-xs font-semibold text-on-surface-variant">Total Dibayar</span>
                <span class="font-heading font-bold text-base text-primary">
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-2.5">
            <a href="{{ route('customer.order.track', $order) }}"
               class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                <span>Lihat Status Pesanan</span>
            </a>

            <a href="{{ route('customer.home') }}"
               class="w-full h-11 rounded-full bg-surface-container-low text-primary font-semibold text-sm flex items-center justify-center hover:bg-surface-container transition-colors">
                <span>Pesan Lagi / Kembali ke Beranda</span>
            </a>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('copy-order-btn');
            const text = document.getElementById('order-number-text').textContent.trim();
            btn.addEventListener('click', () => {
                navigator.clipboard?.writeText(text);
                btn.innerHTML = '<span class="material-symbols-outlined text-[15px] text-secondary">check</span>';
                setTimeout(() => {
                    btn.innerHTML = '<span class="material-symbols-outlined text-[15px]">content_copy</span>';
                }, 1500);
            });
        })();
    </script>
@endsection
