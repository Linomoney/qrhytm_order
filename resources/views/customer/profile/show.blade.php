@extends('layouts.customer')

@section('title', 'Profil Saya')

@section('content')
    <h1 class="font-heading text-xl font-bold text-on-surface mb-5">Profil Pelanggan</h1>

    <!-- Profile Header Card -->
    <div class="rounded-3xl bg-surface-container-lowest p-6 shadow-sm flex flex-col items-center text-center mb-5">
        <div class="w-20 h-20 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-md mb-3">
            <span class="material-symbols-outlined text-[40px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
        </div>

        <h2 class="font-heading text-lg font-bold text-on-surface">
            {{ $customer->name ?: 'Pelanggan QRHYTM' }}
        </h2>
        <p class="mt-1 inline-flex items-center gap-1.5 text-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-[16px] text-secondary">call</span>
            <span>{{ $customer->phone }}</span>
        </p>

        <div class="mt-4 flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-bold">
                <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">loyalty</span>
                <span>{{ $customer->loyalty_points }} Poin QRHYTM</span>
            </span>
            <span class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-surface-container-low text-primary text-xs font-semibold">
                <span class="material-symbols-outlined text-[15px]">table_restaurant</span>
                <span>MEJA {{ $tableNumber }}</span>
            </span>
        </div>
    </div>

    <!-- Edit Name Form -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm mb-5">
        <h3 class="font-heading text-base font-bold text-on-surface mb-3">Ubah Nama Panggilan</h3>
        <form method="POST" action="{{ route('customer.profile.update') }}" class="flex flex-col sm:flex-row gap-2.5">
            @csrf
            @method('PATCH')
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                   placeholder="Masukkan nama panggilanmu"
                   class="flex-1 px-4 py-2.5 rounded-full bg-surface-container-low text-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container">
            <button type="submit"
                    class="px-6 py-2.5 rounded-full bg-primary-container text-on-primary text-sm font-semibold shadow-sm hover:opacity-95">
                Simpan
            </button>
        </form>
    </div>

    <!-- Logout Button -->
    <button type="button" onclick="document.getElementById('logout-modal').classList.remove('hidden')"
            class="w-full h-12 rounded-full bg-error-container text-on-error-container font-semibold text-sm flex items-center justify-center gap-2 hover:opacity-90 active:scale-[0.98] transition-all">
        <span class="material-symbols-outlined text-[20px]">logout</span>
        <span>Keluar dari Akun</span>
    </button>

    <!-- Logout Confirmation Modal -->
    <div id="logout-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-sm rounded-3xl bg-surface-container-lowest p-6 text-center shadow-xl">
            <span class="material-symbols-outlined text-[40px] text-tertiary-fixed-dim mb-2">waving_hand</span>
            <h3 class="font-heading text-lg font-bold text-on-surface">
                Sampai jumpa lagi{{ $customer->name ? ', ' . $customer->name : '' }}!
            </h3>
            <p class="text-xs text-on-surface-variant mt-1 mb-5">Yakin ingin keluar dari sesi pemesanan saat ini?</p>

            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="document.getElementById('logout-modal').classList.add('hidden')"
                        class="h-11 rounded-full bg-surface-container-low text-on-surface font-semibold text-sm">
                    Batal
                </button>
                <form method="POST" action="{{ route('customer.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full h-11 rounded-full bg-error text-white font-semibold text-sm">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $cartCount])
@endsection

