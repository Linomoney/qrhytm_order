@extends('layouts.customer')

@section('title', 'Pesanan Aktif')

@section('content')
    <h1 class="font-heading text-xl font-bold text-on-surface mb-5">Pesanan Aktif</h1>

    <div class="rounded-3xl bg-surface-container-lowest p-8 text-center shadow-sm">
        <div class="w-16 h-16 mx-auto rounded-full bg-surface-container-low flex items-center justify-center mb-3">
            <span class="material-symbols-outlined text-[32px] text-primary-container">receipt_long</span>
        </div>

        <h2 class="font-heading text-base font-bold text-on-surface">Belum ada pesanan yang sedang diproses</h2>
        <p class="text-xs text-on-surface-variant mt-1 mb-5">
            Pesan kopi atau camilan favoritmu dulu untuk memantau progresnya di sini.
        </p>

        @if ($pendingOrder)
            <div class="mb-5 p-4 rounded-2xl bg-tertiary-fixed/50 text-on-tertiary-fixed text-xs">
                <p class="font-semibold">Kamu punya pesanan menunggu pembayaran: {{ $pendingOrder->order_number }}</p>
                <a href="{{ route('customer.payment.show', $pendingOrder) }}"
                   class="mt-2 inline-flex items-center gap-1 px-4 py-2 rounded-full bg-primary-container text-on-primary font-semibold">
                    <span>Lanjutkan Pembayaran</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>
        @endif

        <a href="{{ route('customer.menu.index') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-sm font-semibold shadow-md">
            <span>Lihat Menu</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $cartCount])
@endsection

