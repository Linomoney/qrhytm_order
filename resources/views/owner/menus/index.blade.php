@extends('layouts.owner')

@section('title', 'Kelola Menu')

@section('content')
    <!-- Summary & Primary Action (Prototype Screen 19 style, responsive) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <div class="w-full sm:w-auto rounded-2xl bg-surface-container-lowest px-5 py-3.5 shadow-sm flex items-center justify-around sm:justify-start gap-4">
                <div>
                    <p class="text-xs text-on-surface-variant font-medium">Total Hidangan</p>
                    <p class="font-heading text-2xl font-bold text-primary">{{ $totalMenus }}</p>
                </div>
                <div class="h-9 w-px bg-surface-container-high"></div>
                <div>
                    <p class="text-xs text-on-surface-variant font-medium">Tersedia</p>
                    <p class="font-heading text-2xl font-bold text-secondary">{{ $availableMenus }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('owner.menu.create') }}"
           class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md hover:opacity-95 active:scale-[0.98] transition-all">
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Tambah Menu</span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('owner.menu.index') }}" class="mb-5 flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-surface-container-lowest shadow-sm focus-within:ring-2 focus-within:ring-primary-container">
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant">search</span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama menu (misal: Aren Latte, Nasi Goreng)..."
                       class="w-full bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none">
                @if (request('search'))
                    <a href="{{ route('owner.menu.index', request()->except('search')) }}"
                       class="text-on-surface-variant hover:text-error">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </a>
                @endif
            </div>

            <!-- Custom Themed Status Dropdown -->
            @php
                $currentStatus = request('status', '');
                $statusLabels = [
                    '' => 'Semua Status',
                    'tersedia' => 'Tersedia',
                    'habis' => 'Habis',
                ];
            @endphp
            <div class="relative" id="status-dropdown">
                <input type="hidden" name="status" id="status-input" value="{{ $currentStatus }}">
                <button type="button" id="status-trigger"
                        class="w-full sm:w-44 px-4 py-2.5 rounded-full bg-surface-container-lowest shadow-sm text-sm font-semibold text-on-surface flex items-center justify-between gap-2 hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary-container transition-all">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $currentStatus === 'tersedia' ? 'bg-secondary' : ($currentStatus === 'habis' ? 'bg-error' : 'bg-primary-container') }}"></span>
                        <span>{{ $statusLabels[$currentStatus] ?? 'Semua Status' }}</span>
                    </span>
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant transition-transform duration-200" id="status-chevron">expand_more</span>
                </button>

                <div id="status-menu"
                     class="hidden absolute right-0 mt-2 w-full sm:w-48 rounded-2xl bg-surface-container-lowest p-1.5 shadow-lg border border-outline-variant/30 z-30">
                    @foreach ($statusLabels as $val => $label)
                        <button type="button" data-status-val="{{ $val }}"
                                class="w-full px-3.5 py-2 rounded-xl text-left text-sm font-medium flex items-center justify-between transition-colors {{ $currentStatus === $val ? 'bg-primary-container text-on-primary font-semibold' : 'text-on-surface hover:bg-surface-container-low' }}">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full {{ $val === 'tersedia' ? 'bg-secondary' : ($val === 'habis' ? 'bg-error' : ($currentStatus === $val ? 'bg-tertiary-fixed-dim' : 'bg-primary-container')) }}"></span>
                                <span>{{ $label }}</span>
                            </span>
                            @if ($currentStatus === $val)
                                <span class="material-symbols-outlined text-[16px]">check</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            @if (request('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            @endif

            <button type="submit"
                    class="px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow-sm hover:opacity-95">
                Cari
            </button>
        </div>

        <!-- Category Chips (Horizontal Scroll) -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
            <a href="{{ route('owner.menu.index', request()->except('category_id', 'page')) }}"
               class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ !request('category_id') ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                Semua ({{ $totalMenus }})
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('owner.menu.index', array_merge(request()->except('page'), ['category_id' => $category->id])) }}"
                   class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ (int) request('category_id') === $category->id ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </form>

    <!-- Menu Grid (Responsive 1 col mobile -> 2 col tablet -> 3 col desktop) -->
    @if ($menus->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-[48px] text-outline mb-2">restaurant_menu</span>
            <h2 class="font-heading text-lg font-semibold text-on-surface">Belum ada menu ditemukan</h2>
            <p class="text-sm text-on-surface-variant mt-1 mb-5">Coba ubah filter pencarian atau tambahkan menu baru.</p>
            <a href="{{ route('owner.menu.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Tambah Menu</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($menus as $menu)
                <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between gap-3">
                    <div class="flex items-start gap-3.5">
                        <!-- Thumbnail / Placeholder -->
                        <div class="w-20 h-20 rounded-xl bg-surface-container-low overflow-hidden shrink-0 flex items-center justify-center">
                            @if ($menu->photo)
                                <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-[28px] text-primary-container/50">local_cafe</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-semibold">
                                    {{ $menu->category->name }}
                                </span>
                                @if ($menu->is_best_seller || $menu->badge)
                                    <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-[11px] font-semibold">
                                        {{ $menu->badge ?: 'Best Seller' }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-heading font-semibold text-base text-on-surface leading-snug truncate" title="{{ $menu->name }}">
                                {{ $menu->name }}
                            </h3>

                            <p class="mt-1 font-semibold text-sm text-primary">
                                @if ($menu->price !== null)
                                    Rp{{ number_format($menu->price, 0, ',', '.') }}
                                @else
                                    <span class="text-error text-xs font-medium">Harga belum diisi</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-surface-container flex items-center justify-between gap-2">
                        <!-- Quick Toggle Status -->
                        <form method="POST" action="{{ route('owner.menu.toggle-status', $menu) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    title="Klik untuk ubah status"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all active:scale-95 {{ $menu->status === 'tersedia' ? 'bg-secondary-container/60 text-on-secondary-container' : 'bg-error-container text-on-error-container' }}">
                                <span class="w-2 h-2 rounded-full {{ $menu->status === 'tersedia' ? 'bg-secondary' : 'bg-error' }}"></span>
                                <span>{{ $menu->status === 'tersedia' ? 'Tersedia' : 'Habis' }}</span>
                            </button>
                        </form>

                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('owner.menu.edit', $menu) }}"
                               title="Edit menu"
                               class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-primary-fixed text-on-surface-variant hover:text-primary flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>

                            <form method="POST" action="{{ route('owner.menu.destroy', $menu) }}"
                                  onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus menu"
                                        class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-error-container text-on-surface-variant hover:text-on-error-container flex items-center justify-center transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $menus->links('vendor.pagination.qrhytm') }}
        </div>
    @endif

    <script>
        (function () {
            const dropdown = document.getElementById('status-dropdown');
            const trigger = document.getElementById('status-trigger');
            const menu = document.getElementById('status-menu');
            const chevron = document.getElementById('status-chevron');
            const input = document.getElementById('status-input');

            if (!dropdown) return;

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.classList.toggle('hidden');
                chevron.classList.toggle('rotate-180');
            });

            menu.querySelectorAll('[data-status-val]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    input.value = btn.getAttribute('data-status-val');
                    dropdown.closest('form').submit();
                });
            });

            document.addEventListener('click', (e) => {
                if (!dropdown.contains(e.target)) {
                    menu.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                }
            });
        })();
    </script>
@endsection

