@extends('layouts.staff')

@section('title', 'Cek Pesanan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Cek &amp; Lacak Pesanan</h1>
            <p class="text-xs text-on-surface-variant">Cari pesanan berdasarkan nama pelanggan, nomor pesanan, antrean, atau meja untuk bantu komplain</p>
        </div>
    </div>

    <!-- Search & Filter Form -->
    <form method="GET" action="{{ route('staff.lookup.index') }}" class="mb-5 flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row gap-2.5">
            <div class="flex-1 flex items-center gap-2 pl-4 pr-1.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm focus-within:ring-2 focus-within:ring-primary-container">
                <span class="material-symbols-outlined text-[20px] text-on-surface-variant shrink-0">search</span>
                <input type="text" name="q" value="{{ $q }}"
                       placeholder="Cari nama pelanggan, #QRH-..., antrean, atau meja (misal: 05)..."
                       class="w-full min-w-0 bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none py-1.5">
                @if ($q !== '')
                    <a href="{{ route('staff.lookup.index', request()->except('q', 'page')) }}"
                       class="text-on-surface-variant hover:text-error shrink-0 p-1">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </a>
                @endif
                <button type="submit"
                        class="px-4 py-1.5 rounded-full bg-primary-container text-on-primary text-xs font-semibold shrink-0 hover:opacity-95">
                    Cari
                </button>
            </div>

            <!-- Periode Pills -->
            <div class="inline-flex items-center gap-1 bg-surface-container-lowest p-1 rounded-full shadow-sm self-start sm:self-auto">
                @foreach (['today' => 'Hari Ini', '7days' => '7 Hari', 'all' => 'Semua'] as $rKey => $rLabel)
                    <a href="{{ route('staff.lookup.index', array_merge(request()->except('page'), ['range' => $rKey])) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ $range === $rKey ? 'bg-primary-container text-on-primary shadow-xs' : 'text-on-surface-variant hover:text-primary' }}">
                        {{ $rLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Status Filter Chips -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
            @php
                $filters = [
                    'all' => 'Semua Status',
                    'paid' => 'Lunas',
                    'unpaid' => 'Belum Bayar / Gagal',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                ];
            @endphp
            @foreach ($filters as $fKey => $fLabel)
                <a href="{{ route('staff.lookup.index', array_merge(request()->except('page'), ['filter' => $fKey])) }}"
                   class="shrink-0 px-4 py-1.5 rounded-full text-xs font-semibold transition-all {{ $filter === $fKey ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $fLabel }}
                </a>
            @endforeach
        </div>
    </form>

    <!-- Results -->
    @if ($orders->isEmpty())
        <div class="rounded-3xl bg-surface-container-lowest p-10 text-center shadow-sm">
            <span class="material-symbols-outlined text-[44px] text-outline mb-2">manage_search</span>
            <h2 class="font-heading text-base font-bold text-on-surface">Pesanan tidak ditemukan</h2>
            <p class="text-xs text-on-surface-variant mt-1">Coba ubah kata kunci pencarian atau pilih periode 7 Hari / Semua.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($orders as $order)
                @php
                    $payBadge = match($order->payment_status) {
                        'paid' => 'bg-secondary-container/60 text-on-secondary-container',
                        'failed' => 'bg-error-container text-on-error-container',
                        default => 'bg-tertiary-fixed text-on-tertiary-fixed',
                    };
                    $payLabel = match($order->payment_status) {
                        'paid' => 'Lunas',
                        'failed' => 'Gagal',
                        default => 'Belum Bayar',
                    };
                @endphp

                <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary font-heading font-bold text-xs">
                                    #{{ $order->queue_number }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-semibold text-xs">
                                    MEJA {{ $order->table->table_number ?? '-' }}
                                </span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $payBadge }}">
                                    {{ $payLabel }} · {{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-[11px] font-semibold text-on-surface">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-1 text-xs text-on-surface-variant mb-3">
                            <span>
                                <strong class="text-on-surface">{{ $order->customer->name ?: 'Pelanggan' }}</strong>
                                · {{ $order->order_number }}
                            </span>
                            <span>{{ $order->created_at->format('d/m H:i') }} WIB</span>
                        </div>

                        <!-- Item List -->
                        <div class="space-y-1 border-t border-surface-container pt-2.5 text-xs">
                            @foreach ($order->items as $item)
                                <div class="flex justify-between gap-2">
                                    <span>
                                        <strong class="text-primary">{{ $item->qty }}x</strong> {{ $item->menu_name }}
                                        @if ($item->notes)
                                            <span class="text-error">({{ $item->notes }})</span>
                                        @endif
                                    </span>
                                    <span class="font-semibold shrink-0">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        @if ($order->notes)
                            <p class="mt-2 text-xs text-error font-medium">Catatan: {{ $order->notes }}</p>
                        @endif

                        @if ($order->payment?->dummy_reference_number)
                            <p class="mt-2 text-[11px] text-on-surface-variant">
                                Ref: <code class="px-1.5 py-0.5 rounded bg-surface-container-low">{{ $order->payment->dummy_reference_number }}</code>
                                @if ($order->payment->paid_at)
                                    · Dibayar {{ $order->payment->paid_at->format('H:i') }}
                                @endif
                            </p>
                        @endif
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-surface-container flex flex-wrap items-center justify-between gap-2">
                        <span class="font-heading font-bold text-sm text-primary">
                            Rp{{ number_format($order->total, 0, ',', '.') }}
                        </span>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <a href="{{ route('staff.pos.receipt', $order) }}"
                               class="px-3 py-1.5 rounded-full bg-surface-container-low text-primary text-xs font-semibold hover:bg-surface-container">
                                Struk
                            </a>

                            @if ($order->payment_status === 'paid')
                                <a href="{{ route('staff.order.show', $order) }}"
                                   class="px-3 py-1.5 rounded-full bg-primary-fixed text-on-primary-fixed text-xs font-semibold hover:opacity-90">
                                    Detail / Ubah Status
                                </a>
                            @else
                                <form method="POST" action="{{ route('staff.lookup.mark-paid', $order) }}"
                                      onsubmit="return confirm('Tandai pesanan {{ $order->order_number }} sebagai Lunas di Kasir?');">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full bg-secondary text-on-primary text-xs font-semibold hover:opacity-95">
                                        Tandai Lunas
                                    </button>
                                </form>
                            @endif

                            @if ($order->order_status !== 'dibatalkan' && $order->order_status !== 'selesai')
                                <form method="POST" action="{{ route('staff.lookup.cancel', $order) }}"
                                      onsubmit="return confirm('Batalkan pesanan {{ $order->order_number }}?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full bg-error-container text-on-error-container text-xs font-semibold hover:opacity-90">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links('vendor.pagination.qrhytm') }}
        </div>
    @endif
@endsection

