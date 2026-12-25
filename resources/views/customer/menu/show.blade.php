@extends('layouts.customer')

@section('title', $menu->name)
@section('container_class', 'max-w-2xl mx-auto px-4 pb-10 pt-4')

@section('content')
    <!-- Top Bar -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('customer.menu.index') }}"
           class="w-11 h-11 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[22px]">arrow_back</span>
        </a>
        <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm text-xs font-semibold text-primary">
            <span class="material-symbols-outlined text-[15px]">lock</span>
            <span>MEJA {{ $tableNumber }}</span>
        </div>
    </div>

    <!-- Large Image -->
    <div class="w-full h-64 sm:h-80 rounded-3xl bg-surface-container-low overflow-hidden flex items-center justify-center shadow-sm mb-5">
        @if ($menu->photo)
            <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
        @else
            <span class="material-symbols-outlined text-[72px] text-primary-container/35">local_cafe</span>
        @endif
    </div>

    <!-- Info Card -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-2 mb-2">
            <span class="px-3 py-1 rounded-full bg-surface-container text-on-surface-variant text-xs font-semibold">
                {{ $menu->category->name }}
            </span>
            @if ($menu->is_best_seller || $menu->badge)
                <span class="px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-semibold">
                    {{ $menu->badge ?: 'Menu Favorit' }}
                </span>
            @endif
        </div>

        <h1 class="font-heading text-2xl font-bold text-on-surface">{{ $menu->name }}</h1>
        <p class="mt-1 font-heading text-xl font-bold text-primary">
            Rp{{ number_format($menu->price ?? 0, 0, ',', '.') }}
        </p>

        @if ($menu->description)
            <p class="mt-3 text-sm text-on-surface-variant leading-relaxed">{{ $menu->description }}</p>
        @else
            <p class="mt-3 text-sm text-on-surface-variant leading-relaxed">
                Racikan segar khas Warkop Rindang Teduh, dibuat langsung saat pesanan diterima.
            </p>
        @endif

        @if ($menu->status === 'tersedia' && $menu->price !== null)
            <form method="POST" action="{{ route('customer.cart.add') }}" class="mt-6 pt-5 border-t border-surface-container flex flex-col gap-5">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <input type="hidden" name="qty" id="qty-input" value="1">

                <!-- Quantity Control -->
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-on-surface">Jumlah Pesanan</p>
                        <p class="text-xs text-on-surface-variant">Sesuaikan porsi Anda</p>
                    </div>
                    <div class="flex items-center gap-3 bg-surface-container-low p-1.5 rounded-full">
                        <button type="button" id="qty-minus"
                                class="w-9 h-9 rounded-full bg-surface-container-lowest text-primary shadow-sm flex items-center justify-center active:scale-90 transition-transform">
                            <span class="material-symbols-outlined text-[18px]">remove</span>
                        </button>
                        <span id="qty-display" class="w-8 text-center font-heading font-bold text-base text-on-surface">1</span>
                        <button type="button" id="qty-plus"
                                class="w-9 h-9 rounded-full bg-primary-container text-on-primary shadow-sm flex items-center justify-center active:scale-90 transition-transform">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-semibold text-on-surface mb-1.5">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="255"
                              placeholder="Misal: pedas sedang, tanpa timun, less sugar..."
                              class="w-full px-4 py-3 rounded-2xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container"></textarea>
                </div>

                <!-- Real-time Total Button -->
                <button type="submit"
                        class="w-full h-12 px-6 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-between active:scale-[0.98] transition-all">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        <span>Tambah ke Keranjang</span>
                    </span>
                    <span id="total-price-label" class="font-heading font-bold">Rp{{ number_format($menu->price, 0, ',', '.') }}</span>
                </button>
            </form>

            <script>
                (function () {
                    const unitPrice = {{ (int) $menu->price }};
                    let qty = 1;
                    const qtyInput = document.getElementById('qty-input');
                    const qtyDisplay = document.getElementById('qty-display');
                    const totalLabel = document.getElementById('total-price-label');

                    function render() {
                        qtyInput.value = qty;
                        qtyDisplay.textContent = qty;
                        totalLabel.textContent = 'Rp' + (unitPrice * qty).toLocaleString('id-ID');
                    }

                    document.getElementById('qty-minus').addEventListener('click', () => {
                        if (qty > 1) { qty--; render(); }
                    });
                    document.getElementById('qty-plus').addEventListener('click', () => {
                        if (qty < 99) { qty++; render(); }
                    });
                })();
            </script>
        @else
            <div class="mt-6 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-semibold text-center">
                Maaf, menu ini sedang habis.
            </div>
        @endif
    </div>
@endsection

