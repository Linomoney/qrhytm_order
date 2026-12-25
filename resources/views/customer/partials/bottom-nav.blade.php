<nav class="fixed bottom-0 inset-x-0 z-30 bg-surface-container-lowest/95 backdrop-blur-md border-t border-outline-variant/30">
    <div class="max-w-3xl mx-auto px-4 py-2 flex items-center justify-around">
        <a href="{{ route('customer.home') }}"
           class="flex flex-col items-center gap-0.5 px-4 py-1 rounded-2xl {{ request()->routeIs('customer.home') ? 'text-primary-container font-semibold' : 'text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-[22px]" style="{{ request()->routeIs('customer.home') ? "font-variation-settings: 'FILL' 1;" : '' }}">home</span>
            <span class="text-[11px]">Beranda</span>
        </a>

        <a href="{{ route('customer.menu.index') }}"
           class="flex flex-col items-center gap-0.5 px-4 py-1 rounded-2xl {{ request()->routeIs('customer.menu.*') ? 'text-primary-container font-semibold' : 'text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-[22px]" style="{{ request()->routeIs('customer.menu.*') ? "font-variation-settings: 'FILL' 1;" : '' }}">restaurant_menu</span>
            <span class="text-[11px]">Menu</span>
        </a>

        <a href="{{ route('customer.order.active') }}"
           class="flex flex-col items-center gap-0.5 px-4 py-1 rounded-2xl {{ request()->routeIs('customer.order.*') ? 'text-primary-container font-semibold' : 'text-on-surface-variant' }}">
            <span class="material-symbols-outlined text-[22px]" style="{{ request()->routeIs('customer.order.*') ? "font-variation-settings: 'FILL' 1;" : '' }}">receipt_long</span>
            <span class="text-[11px]">Pesanan</span>
        </a>
    </div>
</nav>
