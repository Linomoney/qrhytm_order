@extends('layouts.customer')

@section('title', 'Pembayaran')
@section('container_class', 'max-w-md mx-auto px-4 py-6')

@section('content')
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('customer.home') }}"
           class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Pembayaran</h1>
            <p class="text-xs text-on-surface-variant">Pilih metode pembayaran untuk menyelesaikan pesanan</p>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="rounded-3xl bg-primary-container text-on-primary p-5 shadow-md mb-5">
        <div class="flex items-center justify-between text-xs text-primary-fixed mb-2">
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]">receipt_long</span>
                <span>No. Pesanan</span>
            </span>
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-on-primary/15 font-semibold">
                <span class="material-symbols-outlined text-[13px] text-tertiary-fixed-dim">lock</span>
                MEJA {{ $order->table->table_number }}
            </span>
        </div>

        <p class="font-heading text-base font-bold tracking-wide">{{ $order->order_number }}</p>

        <div class="mt-4 pt-4 border-t border-on-primary/15 flex items-end justify-between">
            <div>
                <p class="text-[11px] text-primary-fixed/80">Total Pembayaran</p>
                <p class="font-heading text-2xl font-bold text-tertiary-fixed-dim">
                    Rp{{ number_format($order->total, 0, ',', '.') }}
                </p>
            </div>
            <span class="px-3 py-1 rounded-full bg-on-primary/10 text-xs font-medium">
                {{ $order->items->sum('qty') }} Item
            </span>
        </div>
    </div>

    <!-- Payment Method Selection -->
    <form method="POST" action="{{ route('customer.payment.proceed', $order) }}" class="flex flex-col gap-5">
        @csrf
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="font-heading text-base font-bold text-on-surface">Pilih Metode Pembayaran</h2>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-secondary">
                    <span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                    Aman &amp; Instan
                </span>
            </div>

            @php
                $methods = [
                    ['value' => 'qris', 'label' => 'QRIS', 'desc' => 'Scan instan via GoPay, OVO, Dana & M-Banking', 'icon' => 'qr_code_scanner', 'badge' => 'Populer'],
                    ['value' => 'transfer_bank', 'label' => 'Transfer Bank', 'desc' => 'BCA, Mandiri, BNI, BRI (Virtual Account)', 'icon' => 'account_balance', 'badge' => null],
                    ['value' => 'e-wallet', 'label' => 'E-Wallet', 'desc' => 'ShopeePay, LinkAja, Dana', 'icon' => 'account_balance_wallet', 'badge' => null],
                    ['value' => 'tunai', 'label' => 'Tunai di Kasir', 'desc' => 'Bayar langsung di kasir Warkop', 'icon' => 'payments', 'badge' => null],
                ];
            @endphp

            <div class="flex flex-col gap-2.5">
                @foreach ($methods as $m)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="{{ $m['value'] }}"
                               @checked($order->payment_method === $m['value'])
                               class="peer sr-only">
                        <div class="p-3.5 rounded-2xl bg-surface-container-low peer-checked:bg-primary-fixed/40 peer-checked:ring-2 peer-checked:ring-primary-container transition-all flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-lowest text-primary flex items-center justify-center shrink-0 shadow-sm">
                                <span class="material-symbols-outlined text-[22px]">{{ $m['icon'] }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-sm text-on-surface">{{ $m['label'] }}</span>
                                    @if ($m['badge'])
                                        <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-semibold">{{ $m['badge'] }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-on-surface-variant mt-0.5">{{ $m['desc'] }}</p>
                            </div>
                            <span class="material-symbols-outlined text-[20px] text-primary-container opacity-0 peer-checked:opacity-100">check_circle</span>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit"
                class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
            <span>Bayar Sekarang</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>
@endsection

