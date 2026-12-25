@extends('layouts.customer')

@section('title', 'Checkout')
@section('container_class', 'max-w-2xl mx-auto px-4 pb-10 pt-4')

@section('content')
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('customer.cart.index') }}"
           class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Checkout</h1>
            <p class="text-xs text-on-surface-variant">Periksa pesanan sebelum melanjutkan ke pembayaran</p>
        </div>
    </div>

    <!-- Info Meja -->
    <div class="mb-5 flex items-center justify-between px-4 py-3.5 rounded-2xl bg-primary-container text-on-primary shadow-sm">
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-tertiary-fixed-dim text-[22px]">table_restaurant</span>
            <div>
                <p class="text-[11px] text-primary-fixed">Anda Memesan Dari</p>
                <p class="font-heading text-sm font-bold">MEJA {{ $tableNumber }} • Warkop Rindang Teduh</p>
            </div>
        </div>
        <span class="material-symbols-outlined text-[18px] text-primary-fixed">lock</span>
    </div>

    <form method="POST" action="{{ route('customer.checkout.store') }}" class="flex flex-col gap-5">
        @csrf

        @if ($errors->any())
            <div class="px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Nama Pemesan (Wajib diisi tanpa perlu login) -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <label for="customer_name" class="block text-sm font-semibold text-on-surface mb-1.5">
                Nama Pemesan <span class="text-error">*</span>
            </label>
            <input id="customer_name" name="customer_name" type="text" required
                   value="{{ old('customer_name', $customer?->name ?? session('customer_name')) }}"
                   placeholder="Masukkan nama kamu (misal: Budi)"
                   class="w-full px-4 py-2.5 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
            <p class="text-[11px] text-on-surface-variant mt-1.5">Tidak perlu login — cukup masukkan namamu untuk struk &amp; panggilan pesanan.</p>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-heading text-base font-bold text-on-surface">Ringkasan Pesanan</h2>
                <span class="px-2.5 py-1 rounded-full bg-surface-container text-xs font-semibold text-on-surface-variant">
                    {{ $items->sum('qty') }} Item
                </span>
            </div>

            <div class="divide-y divide-surface-container">
                @foreach ($items as $item)
                    <div class="py-3 flex items-start justify-between gap-3 text-sm">
                        <div>
                            <p class="font-semibold text-on-surface">{{ $item['qty'] }}x {{ $item['menu']->name }}</p>
                            @if ($item['notes'])
                                <p class="text-xs text-on-surface-variant mt-0.5">{{ $item['notes'] }}</p>
                            @endif
                        </div>
                        <span class="font-semibold text-on-surface shrink-0">
                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 pt-3 border-t border-surface-container space-y-1.5 text-sm">
                <div class="flex justify-between text-on-surface-variant">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-on-surface-variant">
                    <span>Biaya Layanan</span>
                    <span class="font-semibold text-secondary">Gratis</span>
                </div>
                <div class="pt-2 border-t border-surface-container flex justify-between font-heading font-bold text-base text-primary">
                    <span>Total Pembayaran</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Info Poin Loyalitas -->
            <div class="mt-4 px-3.5 py-2.5 rounded-2xl bg-tertiary-fixed/50 text-on-tertiary-fixed flex items-center gap-2.5 text-xs">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">loyalty</span>
                <span>Dapatkan <strong>+{{ $estimatedPoints }} Poin QRHYTM</strong> otomatis setelah pembayaran berhasil.</span>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <h2 class="font-heading text-base font-bold text-on-surface mb-3">Metode Pembayaran</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @php
                    $methods = [
                        ['value' => 'qris', 'label' => 'QRIS', 'desc' => 'GoPay, OVO, Dana, M-Banking', 'icon' => 'qr_code_scanner', 'badge' => 'Populer'],
                        ['value' => 'transfer_bank', 'label' => 'Transfer Bank', 'desc' => 'BCA, Mandiri, BNI, BRI', 'icon' => 'account_balance', 'badge' => null],
                        ['value' => 'e-wallet', 'label' => 'E-Wallet', 'desc' => 'ShopeePay, LinkAja, Dana', 'icon' => 'account_balance_wallet', 'badge' => null],
                        ['value' => 'tunai', 'label' => 'Tunai di Kasir', 'desc' => 'Bayar langsung saat pesan', 'icon' => 'payments', 'badge' => null],
                    ];
                @endphp

                @foreach ($methods as $m)
                    <label class="cursor-pointer">
                        <input type="radio" name="payment_method" value="{{ $m['value'] }}"
                               @checked(old('payment_method', 'qris') === $m['value'])
                               class="peer sr-only">
                        <div class="p-3.5 rounded-2xl bg-surface-container-low peer-checked:bg-primary-fixed/40 peer-checked:ring-2 peer-checked:ring-primary-container transition-all flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-surface-container-lowest text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">{{ $m['icon'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-semibold text-sm text-on-surface">{{ $m['label'] }}</span>
                                    @if ($m['badge'])
                                        <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-semibold">{{ $m['badge'] }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-on-surface-variant truncate">{{ $m['desc'] }}</p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit"
                class="w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
            <span>Lanjut ke Pembayaran</span>
            <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
        </button>
    </form>
@endsection

