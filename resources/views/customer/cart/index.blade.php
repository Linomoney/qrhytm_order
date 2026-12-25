@extends('layouts.customer')

@section('title', 'Keranjang')

@section('content')
    <div class="flex items-center justify-between gap-3 mb-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.menu.index') }}"
               class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-sm flex items-center justify-center text-on-surface">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <h1 class="font-heading text-xl font-bold text-on-surface">Keranjang</h1>
        </div>
        <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-primary-container text-on-primary text-xs font-semibold">
            <span class="material-symbols-outlined text-[14px] text-tertiary-fixed-dim">lock</span>
            <span>MEJA {{ $tableNumber }}</span>
        </div>
    </div>

    <!-- Info Meja -->
    <div class="mb-5 px-4 py-3 rounded-2xl bg-surface-container-low flex items-center gap-3">
        <span class="material-symbols-outlined text-primary-container text-[20px]">table_restaurant</span>
        <div class="text-xs">
            <p class="font-semibold text-on-surface">MEJA {{ $tableNumber }} • Warkop Rindang Teduh</p>
            <p class="text-on-surface-variant">Pesanan diantar ke meja setelah pembayaran selesai.</p>
        </div>
    </div>

    @if ($items->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-10 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-full bg-surface-container-low flex items-center justify-center mb-3">
                <span class="material-symbols-outlined text-[32px] text-primary-container">local_cafe</span>
            </div>
            <h2 class="font-heading text-base font-bold text-on-surface">Keranjangmu masih kosong nih!</h2>
            <p class="text-xs text-on-surface-variant mt-1 mb-5">Yuk, pilih kopi atau menu favoritmu buat nemenin harimu.</p>
            <a href="{{ route('customer.menu.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-sm font-semibold shadow-md">
                <span>Jelajahi Menu</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    @else
        <!-- List Item -->
        <div class="flex flex-col gap-3 mb-6">
            @foreach ($items as $item)
                <div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="font-heading text-sm sm:text-base font-semibold text-on-surface">{{ $item['menu']->name }}</h3>
                            @if ($item['notes'])
                                <p class="text-xs text-on-surface-variant mt-0.5">Catatan: {{ $item['notes'] }}</p>
                            @endif
                            <p class="text-xs text-on-surface-variant mt-0.5">
                                Rp{{ number_format($item['menu']->price, 0, ',', '.') }} / porsi
                            </p>
                        </div>

                        <form method="POST" action="{{ route('customer.cart.remove') }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="key" value="{{ $item['key'] }}">
                            <button type="submit" aria-label="Hapus item"
                                    class="w-8 h-8 rounded-full bg-surface-container-low hover:bg-error-container text-on-surface-variant hover:text-on-error-container flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-surface-container">
                        <span class="font-heading font-bold text-sm text-primary">
                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>

                        <div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-full">
                            <form method="POST" action="{{ route('customer.cart.update') }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="key" value="{{ $item['key'] }}">
                                <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                <button type="submit"
                                        class="w-7 h-7 rounded-full bg-surface-container-lowest text-primary shadow-sm flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[16px]">remove</span>
                                </button>
                            </form>

                            <span class="w-6 text-center text-sm font-bold text-on-surface">{{ $item['qty'] }}</span>

                            <form method="POST" action="{{ route('customer.cart.update') }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="key" value="{{ $item['key'] }}">
                                <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                <button type="submit"
                                        class="w-7 h-7 rounded-full bg-primary-container text-on-primary shadow-sm flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[16px]">add</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('customer.menu.index') }}"
               class="inline-flex items-center justify-center gap-1.5 py-2.5 text-xs font-semibold text-primary hover:underline">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span>Tambah menu lain</span>
            </a>
        </div>

        <!-- Ringkasan & Tombol Checkout -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <h2 class="font-heading text-base font-bold text-on-surface mb-3">Ringkasan Biaya</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-on-surface-variant">
                    <span>Subtotal</span>
                    <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-on-surface-variant">
                    <span>Biaya Layanan</span>
                    <span class="font-semibold text-secondary">{{ $serviceFee === 0 ? 'Gratis' : 'Rp' . number_format($serviceFee, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2.5 border-t border-surface-container flex justify-between font-heading font-bold text-base text-primary">
                    <span>Total</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>

            <a href="{{ route('customer.checkout.index') }}"
               class="mt-5 w-full h-12 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary font-semibold text-sm shadow-md flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                <span>Checkout</span>
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
            </a>
        </div>
    @endif
@endsection

@section('bottom_nav')
    @include('customer.partials.bottom-nav', ['cartCount' => $items->sum('qty')])
@endsection

