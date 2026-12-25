@extends('layouts.staff')

@section('title', 'Kasir — Buat Pesanan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Kasir / Buat Pesanan</h1>
            <p class="text-xs text-on-surface-variant">Input pesanan langsung untuk pelanggan tanpa HP atau kendala jaringan</p>
        </div>

        <a href="{{ route('staff.order.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold shadow-sm hover:bg-surface-container">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>Lihat Antrean Bar</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded-2xl bg-error-container text-on-error-container text-sm font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start pb-20 lg:pb-0">
        <!-- Kiri: Pencarian, Filter Kategori & Daftar Menu -->
        <div class="lg:col-span-7 flex flex-col gap-3.5 min-w-0">
            <!-- Search Bar -->
            <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-full bg-surface-container-lowest shadow-sm focus-within:ring-2 focus-within:ring-primary-container">
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant shrink-0">search</span>
                <input type="text" id="pos-search" placeholder="Cari menu cepat (misal: Aren Latte, Nasi Goreng)..."
                       class="w-full min-w-0 bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none">
                <button type="button" id="pos-search-clear" class="hidden text-on-surface-variant hover:text-error shrink-0">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <!-- Category Chips -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1" id="pos-categories">
                <button type="button" data-cat="all"
                        class="pos-cat-chip shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-primary-container text-on-primary shadow-sm transition-all">
                    Semua
                </button>
                @foreach ($categories as $category)
                    <button type="button" data-cat="{{ $category->id }}"
                            class="pos-cat-chip shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Menu Grid (Dibatasi 6 item awal saat belum search/filter agar HP tetap ringkas) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="pos-menu-grid">
                @foreach ($menus as $menu)
                    <div class="pos-menu-card rounded-2xl bg-surface-container-lowest p-3 shadow-sm flex items-center justify-between gap-2.5 hover:shadow-md transition-shadow {{ $loop->index >= 6 ? 'hidden' : '' }}"
                         data-id="{{ $menu->id }}"
                         data-name="{{ strtolower($menu->name) }}"
                         data-cat="{{ $menu->category_id }}">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center shrink-0">
                                @if ($menu->photo)
                                    <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-[20px] text-primary-container/45">local_cafe</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold text-secondary uppercase tracking-wide truncate">{{ $menu->category->name }}</p>
                                <p class="font-heading text-sm font-semibold text-on-surface truncate">{{ $menu->name }}</p>
                                <p class="text-xs font-bold text-primary">Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <button type="button"
                                onclick="posAddItem({{ $menu->id }}, @js($menu->name), {{ (int) $menu->price }})"
                                aria-label="Tambah {{ $menu->name }}"
                                class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm hover:opacity-95 active:scale-90 transition-all shrink-0">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                    </div>
                @endforeach
            </div>

            <!-- Info Limit / Tampilkan Semua -->
            <div id="pos-limit-banner" class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 rounded-2xl bg-surface-container-low text-xs text-on-surface-variant">
                <span id="pos-limit-text">Menampilkan 6 menu teratas. Ketik di pencarian atau pilih kategori untuk menu lain.</span>
                <button type="button" id="pos-show-all-btn" class="font-semibold text-primary hover:underline">
                    Tampilkan Semua ({{ $menus->count() }})
                </button>
            </div>
        </div>

        <!-- Kanan: Detail Kasir (Sticky + Internal Scroll di Laptop agar tombol selalu terlihat) -->
        <div id="pos-checkout-panel" class="lg:col-span-5 lg:sticky lg:top-20 min-w-0">
            <form method="POST" action="{{ route('staff.pos.store') }}" id="pos-form"
                  class="rounded-3xl bg-surface-container-lowest shadow-md flex flex-col lg:max-h-[calc(100vh-6rem)] overflow-hidden">
                @csrf

                <!-- Header Panel -->
                <div class="px-5 pt-4 pb-3 border-b border-surface-container flex items-center justify-between shrink-0">
                    <h2 class="font-heading text-base font-bold text-on-surface">Detail Pesanan Kasir</h2>
                    <span id="pos-item-badge" class="px-2.5 py-0.5 rounded-full bg-surface-container text-xs font-semibold text-on-surface-variant">0 Item</span>
                </div>

                <!-- Scrollable Middle Body -->
                <div class="p-4 sm:p-5 space-y-3.5 overflow-y-auto flex-1">
                    <!-- Nama & Meja -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-3">
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-on-surface mb-1">
                                Nama Pelanggan <span class="text-error">*</span>
                            </label>
                            <input id="customer_name" name="customer_name" type="text" required
                                   value="{{ old('customer_name') }}"
                                   placeholder="Misal: Budi"
                                   class="w-full px-3.5 py-2 rounded-xl bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">
                                Meja <span class="text-error">*</span>
                            </label>
                            <div class="grid grid-cols-4 gap-1.5 max-h-24 overflow-y-auto pr-0.5">
                                @foreach ($tables as $table)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="table_id" value="{{ $table->id }}"
                                               @checked((int) old('table_id', $tables->first()?->id) === $table->id)
                                               class="peer sr-only" required>
                                        <div class="py-1.5 px-1 rounded-lg bg-surface-container-low peer-checked:bg-primary-container peer-checked:text-on-primary text-center text-xs font-bold transition-all">
                                            {{ $table->table_number }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Item Dipilih -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-xs font-semibold text-on-surface">Menu Dipilih</span>
                            <button type="button" onclick="posClearCart()" class="text-[11px] font-semibold text-error hover:underline">Kosongkan</button>
                        </div>

                        <div id="pos-cart-empty" class="py-4 px-3 rounded-2xl bg-surface-container-low text-center text-xs text-on-surface-variant">
                            Klik tombol <strong>+</strong> pada menu untuk menambahkan pesanan.
                        </div>

                        <div id="pos-cart-list" class="hidden space-y-2"></div>
                    </div>

                    <!-- Catatan Pesanan (Opsional) -->
                    <div>
                        <label for="pos-notes" class="block text-xs font-semibold text-on-surface mb-1">Catatan Pesanan (Opsional)</label>
                        <input id="pos-notes" name="notes" type="text" value="{{ old('notes') }}"
                               placeholder="Misal: dibungkus / es terpisah"
                               class="w-full px-3.5 py-2 rounded-xl bg-surface-container-low text-xs text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
                    </div>

                    <!-- Metode Pembayaran -->
                    <div>
                        <label class="block text-xs font-semibold text-on-surface mb-1">Metode Pembayaran</label>
                        <div class="grid grid-cols-4 gap-1.5">
                            @foreach (['tunai' => 'Tunai', 'qris' => 'QRIS', 'e-wallet' => 'E-Wallet', 'transfer_bank' => 'Transfer'] as $val => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $val }}"
                                           @checked(old('payment_method', 'tunai') === $val)
                                           class="peer sr-only">
                                    <div class="py-2 px-1 rounded-xl bg-surface-container-low peer-checked:bg-primary-fixed/60 peer-checked:ring-2 peer-checked:ring-primary-container text-center text-[11px] font-semibold text-on-surface transition-all">
                                        {{ $label }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Pinned Footer: Total & Tombol Buat Pesanan (selalu terlihat!) -->
                <div class="px-5 py-3.5 border-t border-surface-container bg-surface-container-lowest shrink-0">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface-variant">Total Bayar (Lunas)</span>
                        <span id="pos-total" class="font-heading text-lg sm:text-xl font-bold text-primary">Rp0</span>
                    </div>

                    <div id="pos-hidden-inputs"></div>

                    <button type="submit" id="pos-submit-btn" disabled
                            class="w-full h-11 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 disabled:opacity-45 disabled:cursor-not-allowed active:scale-[0.98] transition-all">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        <span>Buat Pesanan &amp; Struk</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Mobile Floating Bar (muncul di HP saat ada item dipilih agar langsung lompat ke form kasir) -->
    <div id="pos-mobile-bar" class="hidden lg:hidden fixed bottom-4 inset-x-0 z-30 px-4 pointer-events-none">
        <div class="max-w-md mx-auto pointer-events-auto">
            <a href="#pos-checkout-panel"
               class="w-full px-5 py-3 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary shadow-xl flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span id="pos-mobile-count" class="w-6 h-6 rounded-full bg-tertiary-fixed-dim text-on-tertiary-fixed text-xs font-bold flex items-center justify-center">0</span>
                    <span class="text-xs font-semibold">Isi Nama &amp; Buat Pesanan</span>
                </div>
                <span id="pos-mobile-total" class="font-heading font-bold text-sm">Rp0</span>
            </a>
        </div>
    </div>

    <script>
        (function () {
            const cart = new Map();
            let activeCategory = 'all';
            let showAll = false;
            const INITIAL_LIMIT = 6;

            const searchInput = document.getElementById('pos-search');
            const clearBtn = document.getElementById('pos-search-clear');
            const cards = document.querySelectorAll('.pos-menu-card');
            const catChips = document.querySelectorAll('.pos-cat-chip');
            const limitBanner = document.getElementById('pos-limit-banner');
            const showAllBtn = document.getElementById('pos-show-all-btn');

            function filterMenus() {
                const q = searchInput.value.trim().toLowerCase();
                clearBtn.classList.toggle('hidden', q.length === 0);

                const isDefaultView = activeCategory === 'all' && q === '' && !showAll;
                let shown = 0;

                cards.forEach((card) => {
                    const matchCat = activeCategory === 'all' || card.dataset.cat === activeCategory;
                    const matchSearch = q === '' || card.dataset.name.includes(q);
                    let visible = matchCat && matchSearch;

                    if (visible && isDefaultView) {
                        if (shown >= INITIAL_LIMIT) {
                            visible = false;
                        } else {
                            shown++;
                        }
                    }

                    card.classList.toggle('hidden', !visible);
                });

                if (limitBanner) {
                    limitBanner.classList.toggle('hidden', !isDefaultView || cards.length <= INITIAL_LIMIT);
                }
            }

            if (showAllBtn) {
                showAllBtn.addEventListener('click', () => {
                    showAll = true;
                    filterMenus();
                });
            }

            filterMenus();

            searchInput.addEventListener('input', filterMenus);
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                filterMenus();
                searchInput.focus();
            });

            catChips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    activeCategory = chip.dataset.cat;
                    catChips.forEach((c) => {
                        const active = c === chip;
                        c.className = active
                            ? 'pos-cat-chip shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-primary-container text-on-primary shadow-sm transition-all'
                            : 'pos-cat-chip shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container transition-all';
                    });
                    filterMenus();
                });
            });

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            function renderCart() {
                const listEl = document.getElementById('pos-cart-list');
                const emptyEl = document.getElementById('pos-cart-empty');
                const badgeEl = document.getElementById('pos-item-badge');
                const totalEl = document.getElementById('pos-total');
                const submitBtn = document.getElementById('pos-submit-btn');
                const hiddenEl = document.getElementById('pos-hidden-inputs');
                const mobileBar = document.getElementById('pos-mobile-bar');
                const mobileCount = document.getElementById('pos-mobile-count');
                const mobileTotal = document.getElementById('pos-mobile-total');

                listEl.innerHTML = '';
                hiddenEl.innerHTML = '';

                let totalQty = 0;
                let totalPrice = 0;
                let idx = 0;

                cart.forEach((item, menuId) => {
                    totalQty += item.qty;
                    totalPrice += item.price * item.qty;

                    const row = document.createElement('div');
                    row.className = 'p-2.5 rounded-2xl bg-surface-container-low space-y-1.5';
                    row.innerHTML = `
                        <div class="flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-on-surface truncate">${escapeHtml(item.name)}</p>
                                <p class="text-[11px] font-bold text-primary">Rp${(item.price * item.qty).toLocaleString('id-ID')}</p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="posChangeQty(${menuId}, -1)" class="w-7 h-7 rounded-full bg-surface-container-lowest text-primary font-bold text-sm shadow-xs">-</button>
                                <span class="w-5 text-center text-xs font-bold">${item.qty}</span>
                                <button type="button" onclick="posChangeQty(${menuId}, 1)" class="w-7 h-7 rounded-full bg-primary-container text-on-primary font-bold text-sm shadow-xs">+</button>
                            </div>
                        </div>
                        <input type="text" placeholder="Catatan item (opsional)..." value="${escapeHtml(item.notes)}"
                               oninput="posUpdateNote(${menuId}, this.value)"
                               class="w-full px-3 py-1.5 rounded-lg bg-surface-container-lowest text-[11px] text-on-surface placeholder:text-outline focus:outline-none">
                    `;
                    listEl.appendChild(row);

                    hiddenEl.insertAdjacentHTML('beforeend', `
                        <input type="hidden" name="items[${idx}][menu_id]" value="${menuId}">
                        <input type="hidden" name="items[${idx}][qty]" value="${item.qty}">
                        <input type="hidden" name="items[${idx}][notes]" value="${escapeHtml(item.notes)}">
                    `);
                    idx++;
                });

                const hasItems = cart.size > 0;
                const formattedTotal = 'Rp' + totalPrice.toLocaleString('id-ID');
                emptyEl.classList.toggle('hidden', hasItems);
                listEl.classList.toggle('hidden', !hasItems);
                mobileBar.classList.toggle('hidden', !hasItems);
                submitBtn.disabled = !hasItems;
                badgeEl.textContent = `${totalQty} Item`;
                totalEl.textContent = formattedTotal;
                mobileCount.textContent = totalQty;
                mobileTotal.textContent = formattedTotal;
            }

            window.posAddItem = function (id, name, price) {
                if (cart.has(id)) {
                    cart.get(id).qty += 1;
                } else {
                    cart.set(id, { name, price, qty: 1, notes: '' });
                }
                renderCart();
            };

            window.posChangeQty = function (id, delta) {
                if (!cart.has(id)) return;
                const item = cart.get(id);
                item.qty += delta;
                if (item.qty <= 0) {
                    cart.delete(id);
                }
                renderCart();
            };

            window.posUpdateNote = function (id, note) {
                if (cart.has(id)) {
                    cart.get(id).notes = note;
                    const idx = Array.from(cart.keys()).indexOf(id);
                    const noteInput = document.querySelector(`input[name="items[${idx}][notes]"]`);
                    if (noteInput) noteInput.value = note;
                }
            };

            window.posClearCart = function () {
                cart.clear();
                renderCart();
            };
        })();
    </script>
@endsection
