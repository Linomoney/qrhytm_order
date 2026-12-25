@extends('layouts.customer')

@section('title', 'Beranda')

@section('content')
    <!-- Top Greeting & Cart Badge -->
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <p class="text-xs text-on-surface-variant">Halo, selamat datang!</p>
            <h1 class="font-heading text-lg sm:text-xl font-bold text-on-surface">
                Mau pesan apa hari ini?
            </h1>
        </div>

        <a href="{{ route('customer.cart.index') }}"
           class="relative inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-surface-container-lowest shadow-sm text-primary font-semibold text-sm hover:bg-surface-container transition-colors">
            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
            <span>{{ $cartCount }}</span>
        </a>
    </div>

    <!-- Locked Table Banner -->
    <div class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-primary-container text-on-primary shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-on-primary/15 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] text-tertiary-fixed-dim">table_restaurant</span>
            </div>
            <div>
                <p class="text-[10px] uppercase tracking-wider text-primary-fixed font-semibold">Anda Memesan Dari</p>
                <p class="font-heading text-base font-bold leading-tight">MEJA {{ $tableNumber }}</p>
                <p class="text-[11px] text-primary-fixed/80">Nomor meja terdeteksi otomatis dari QR</p>
            </div>
        </div>
        <span class="material-symbols-outlined text-[20px] text-primary-fixed" title="Terkunci oleh QR Meja">lock</span>
    </div>

    <!-- Promo / Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-secondary via-primary-container to-primary text-on-primary p-5 sm:p-6 mb-6 shadow-md">
        <div class="absolute -right-8 -bottom-8 w-36 h-36 rounded-full bg-tertiary-fixed-dim/20 pointer-events-none"></div>
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-on-primary/15 text-[11px] font-semibold text-tertiary-fixed-dim mb-2">
            <span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
            Warkop Rindang Teduh
        </span>
        <h2 class="font-heading text-xl sm:text-2xl font-bold leading-snug">Temukan Favoritmu Hari Ini!</h2>
        <p class="mt-1 text-xs sm:text-sm text-primary-fixed max-w-md">
            Pesan cepat tanpa antre, racikan segar langsung dari bar kami ke mejamu.
        </p>
        <a href="{{ route('customer.menu.index') }}"
           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-tertiary-fixed-dim text-on-tertiary-fixed font-semibold text-xs sm:text-sm shadow-sm hover:opacity-95 active:scale-95 transition-all">
            <span>Pesan Sekarang</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </div>

    <!-- Category Pills (Filter langsung di Beranda) -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2.5">
            <h2 class="font-heading text-base font-bold text-on-surface">Kategori</h2>
            <a href="{{ route('customer.menu.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
            <a href="{{ route('customer.home') }}"
               class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold shadow-sm transition-colors {{ !$activeCategory ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                @php $isActive = $activeCategory && $activeCategory->id === $category->id; @endphp
                <a href="{{ route('customer.home', ['category' => $category->slug ?: $category->id]) }}"
                   class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold shadow-sm transition-colors {{ $isActive ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    @if (!$activeCategory)
        <!-- Menu Populer (Horizontal Scroll) -->
        <section class="mb-7">
            <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-[20px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
                <h2 class="font-heading text-base font-bold text-on-surface">Menu Populer</h2>
            </div>

            <div class="flex gap-3.5 overflow-x-auto no-scrollbar pb-2">
                @foreach ($popularMenus as $menu)
                    <div class="w-44 sm:w-48 shrink-0 rounded-2xl bg-surface-container-lowest p-3 shadow-sm flex flex-col justify-between gap-2.5">
                        <a href="{{ route('customer.menu.show', $menu) }}" class="block">
                            <div class="relative w-full h-28 rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center mb-2.5">
                                @if ($menu->badge || $menu->is_best_seller)
                                    <span class="absolute top-2 left-2 z-10 px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold shadow-xs">
                                        {{ $menu->badge ?: 'Terlaris' }}
                                    </span>
                                @endif
                                @if ($menu->photo)
                                    <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-[36px] text-primary-container/40">local_cafe</span>
                                @endif
                            </div>
                            <span class="text-[10px] font-semibold text-secondary uppercase tracking-wide">{{ $menu->category->name }}</span>
                            <h3 class="font-heading text-sm font-semibold text-on-surface line-clamp-2 leading-snug mt-0.5">{{ $menu->name }}</h3>
                            @if ($menu->description)
                                <p class="text-[11px] text-on-surface-variant line-clamp-1 mt-0.5">{{ $menu->description }}</p>
                            @endif
                        </a>
                        <div class="flex items-center justify-between pt-1">
                            <span class="font-bold text-sm text-primary">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                            <form method="POST" action="{{ route('customer.cart.add') }}">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <button type="submit" aria-label="Tambah {{ $menu->name }}"
                                        class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm active:scale-90 transition-transform">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Rekomendasi / Hasil Filter Kategori (Grid 2 Kolom Mobile -> 3 Kolom Desktop) -->
    <section>
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-heading text-base font-bold text-on-surface">
                {{ $activeCategory ? 'Menu ' . $activeCategory->name : 'Rekomendasi Untukmu' }}
            </h2>
            <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-semibold">{{ $recommendedMenus->count() }} menu</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
            @foreach ($recommendedMenus as $menu)
                <div class="rounded-2xl bg-surface-container-lowest p-3 shadow-sm flex flex-col justify-between gap-2">
                    <a href="{{ route('customer.menu.show', $menu) }}" class="block">
                        <div class="w-full h-28 rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center mb-2">
                            @if ($menu->photo)
                                <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-[32px] text-primary-container/40">restaurant</span>
                            @endif
                        </div>
                        <span class="text-[10px] font-semibold text-on-surface-variant">{{ $menu->category->name }}</span>
                        <h3 class="font-heading text-sm font-semibold text-on-surface line-clamp-2 leading-snug">{{ $menu->name }}</h3>
                    </a>
                    <div class="flex items-center justify-between pt-1">
                        <span class="font-bold text-sm text-primary">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                        <form method="POST" action="{{ route('customer.cart.add') }}">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                            <button type="submit" aria-label="Tambah {{ $menu->name }}"
                                    class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm active:scale-90 transition-transform">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $cartCount])
@endsection

