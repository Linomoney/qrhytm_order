@extends('layouts.customer')

@section('title', 'Selamat Datang')
@section('container_class', 'max-w-md mx-auto px-4 py-8 min-h-screen flex flex-col justify-center')

@section('content')
    <div class="flex flex-col items-center text-center">
        <!-- Botanical Halo -->
        <div class="relative flex items-center justify-center w-40 h-40 rounded-full bg-surface-container-low shadow-sm">
            <div class="absolute inset-3 rounded-full bg-secondary-container/25"></div>
            <div class="absolute inset-6 rounded-full bg-tertiary-fixed/40"></div>
            <div class="relative z-10 w-24 h-24 rounded-full bg-surface-container-lowest overflow-hidden shadow-md p-1">
                <img src="{{ asset('storage/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh" class="w-full h-full rounded-full object-cover">
            </div>
        </div>

        <div class="mt-4 inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-secondary-container/40 text-on-secondary-container shadow-sm">
            <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">table_restaurant</span>
            <span class="text-xs font-semibold tracking-wide">MEJA {{ session('table_number', '01') }} · WARKOP RINDANG TEDUH</span>
        </div>

        <h1 class="mt-6 font-heading text-2xl sm:text-3xl font-bold text-on-surface leading-tight">
            Selamat Datang di QRHYTM ORDER
        </h1>
        <p class="mt-2 text-sm text-on-surface-variant max-w-xs">
            Pesan kopi, minuman segar, dan makanan favoritmu langsung dari meja tanpa antre dan tanpa perlu daftar akun.
        </p>

        <div class="mt-8 w-full flex flex-col gap-3">
            <a href="{{ route('customer.home') }}"
               class="w-full min-h-12 px-6 py-3.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">restaurant_menu</span>
                <span>Mulai Pesan Sekarang</span>
            </a>

            <a href="{{ route('customer.menu.index') }}"
               class="w-full min-h-11 px-6 py-3 rounded-full bg-surface-container-lowest text-primary font-semibold text-sm shadow-sm flex items-center justify-center gap-2 hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-lg">search</span>
                <span>Jelajahi Daftar Menu</span>
            </a>
        </div>

        <p class="mt-8 text-xs text-on-surface-variant px-4">
            Cukup pilih menu, masukkan namamu saat checkout, dan pantau pesanan langsung dari mejamu.
        </p>
    </div>
@endsection
