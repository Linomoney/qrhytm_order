@extends('layouts.customer')

@section('title', 'Daftar Menu')
@if ($cartCount > 0)
    @section('container_class', 'max-w-3xl mx-auto px-4 pb-36 pt-4')
@endif

@section('content')
    <!-- Header & Locked Meja Pill -->
    <div class="flex items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="font-heading text-xl font-bold text-on-surface">Menu Warkop</h1>
            <p class="text-xs text-on-surface-variant">Warkop Rindang Teduh</p>
        </div>
        <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary text-xs font-semibold shadow-sm">
            <span class="material-symbols-outlined text-[15px] text-tertiary-fixed-dim">lock</span>
            <span>MEJA {{ $tableNumber }}</span>
        </div>
    </div>

    <!-- Search Bar -->
    <form method="GET" action="{{ route('customer.menu.index') }}" class="mb-3">
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <div class="flex items-center gap-2 pl-4 pr-1.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm focus-within:ring-2 focus-within:ring-primary-container">
            <span class="material-symbols-outlined text-[20px] text-on-surface-variant shrink-0">search</span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kopi, teh, mie, nasi goreng..."
                   class="w-full min-w-0 bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none py-1.5">
            @if (request('search'))
                <a href="{{ route('customer.menu.index', request()->except('search')) }}"
                   title="Hapus pencarian"
                   class="text-on-surface-variant hover:text-error shrink-0 p-1">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </a>
            @endif
            <button type="submit"
                    class="px-4 py-1.5 rounded-full bg-primary-container text-on-primary text-xs font-semibold shrink-0 hover:opacity-95">
                Cari
            </button>
        </div>
    </form>

    <!-- Category Chips (Horizontal Scroll) -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 mb-5">
        <a href="{{ route('customer.menu.index', request()->except('category')) }}"
           class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('category') ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
            Semua
        </a>
        @foreach ($categories as $category)
            @php $catKey = $category->slug ?: $category->id; @endphp
            <a href="{{ route('customer.menu.index', array_merge(request()->query(), ['category' => $catKey])) }}"
               class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ request('category') === (string) $catKey ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Menu List -->
    @if ($menus->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-[44px] text-outline mb-2">search_off</span>
            <h2 class="font-heading text-base font-semibold text-on-surface">Menu tidak ditemukan</h2>
            <p class="text-xs text-on-surface-variant mt-1">Coba kata kunci atau kategori lain.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            @foreach ($menus as $menu)
                @php $available = $menu->status === 'tersedia'; @endphp
                <div class="rounded-2xl bg-surface-container-lowest p-3.5 shadow-sm flex items-center gap-3.5 {{ $available ? '' : 'opacity-65' }}">
                    <a href="{{ route('customer.menu.show', $menu) }}"
                       class="w-20 h-20 rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center shrink-0">
                        @if ($menu->photo)
                            <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="material-symbols-outlined text-[30px] text-primary-container/40">local_cafe</span>
                        @endif
                    </a>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                            <span class="text-[10px] font-semibold text-secondary uppercase tracking-wide">{{ $menu->category->name }}</span>
                            @if ($menu->is_best_seller || $menu->badge)
                                <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-semibold">
                                    {{ $menu->badge ?: 'Best Seller' }}
                                </span>
                            @endif
                            @if (! $available)
                                <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container text-[10px] font-semibold">Habis</span>
                            @endif
                        </div>

                        <a href="{{ route('customer.menu.show', $menu) }}" class="block font-heading text-sm sm:text-base font-semibold text-on-surface truncate">
                            {{ $menu->name }}
                        </a>
                        @if ($menu->description)
                            <p class="text-xs text-on-surface-variant line-clamp-1 mt-0.5">{{ $menu->description }}</p>
                        @endif
                        <p class="mt-1 font-bold text-sm text-primary">Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                    </div>

                    @if ($available)
                        <form method="POST" action="{{ route('customer.cart.add') }}">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                            <button type="submit" aria-label="Tambah {{ $menu->name }}"
                                    class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm hover:opacity-95 active:scale-90 transition-all shrink-0">
                                <span class="material-symbols-outlined text-[20px]">add</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Floating Cart Bar -->
    @if ($cartCount > 0)
        <div class="fixed bottom-20 inset-x-0 z-20 px-4 pointer-events-none">
            <div class="max-w-3xl mx-auto pointer-events-auto">
                <a href="{{ route('customer.cart.index') }}"
                   class="w-full px-5 py-3.5 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary shadow-xl flex items-center justify-between gap-3 active:scale-[0.98] transition-transform">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-tertiary-fixed-dim text-on-tertiary-fixed text-xs font-bold flex items-center justify-center">{{ $cartCount }}</span>
                        <span class="text-sm font-semibold">Lihat Keranjang</span>
                    </div>
                    <span class="font-heading font-bold text-sm">Rp{{ number_format($cartTotal, 0, ',', '.') }}</span>
                </a>
            </div>
        </div>
    @endif
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $cartCount])
@endsection

