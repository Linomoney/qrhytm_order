@extends('layouts.owner')

@section('title', 'Dashboard Pemilik')

@section('content')
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Dashboard Pemilik</h1>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-secondary-container/60 text-on-secondary-container text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                    Buka
                </span>
            </div>
            <p class="text-xs text-on-surface-variant mt-0.5">Warkop Rindang Teduh · {{ $summary['period_label'] }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('owner.menu.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold shadow-sm hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Tambah Menu</span>
            </a>
            <a href="{{ route('owner.report.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-xs font-semibold shadow-sm hover:opacity-95">
                <span class="material-symbols-outlined text-[16px]">bar_chart</span>
                <span>Laporan Lengkap</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Cards (Screen 18 Prototype) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-3xl bg-primary-container text-on-primary p-5 shadow-md">
            <div class="flex items-center justify-between text-xs text-primary-fixed mb-1">
                <span>Total Penjualan</span>
                <span class="material-symbols-outlined text-[18px] text-tertiary-fixed-dim">trending_up</span>
            </div>
            <p class="font-heading text-2xl font-bold text-tertiary-fixed-dim">
                Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-primary-fixed/85 mt-1">Omzet lunas hari ini</p>
        </div>

        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                <span>Total Transaksi</span>
                <span class="material-symbols-outlined text-[18px] text-secondary">receipt_long</span>
            </div>
            <p class="font-heading text-2xl font-bold text-on-surface">{{ $summary['total_transactions'] }}</p>
            <p class="text-[11px] text-on-surface-variant mt-1">Pesanan masuk &amp; terbayar hari ini</p>
        </div>

        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                <span>Menu Terjual</span>
                <span class="material-symbols-outlined text-[18px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">local_cafe</span>
            </div>
            <p class="font-heading text-2xl font-bold text-primary">{{ $summary['total_items_sold'] }}</p>
            <p class="text-[11px] text-on-surface-variant mt-1 truncate">
                Terlaris: {{ $summary['top_menu'] ? $summary['top_menu']->menu_name : '-' }}
            </p>
        </div>
    </div>

    <!-- Daily Trend Chart & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Ringkasan Penjualan Harian -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-heading text-base font-bold text-on-surface">Ringkasan Penjualan Harian</h2>
                    <p id="dash-chart-info" class="text-xs text-on-surface-variant">Tren omzet per 2 jam hari ini</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-surface-container-low text-primary text-[11px] font-semibold">Hari Ini</span>
            </div>

            @php $maxChart = max(1, $summary['chart_series']->max('total') ?? 1); @endphp
            <div class="h-44 flex items-end justify-between gap-2 pt-4 border-b border-surface-container">
                @foreach ($summary['chart_series'] as $bar)
                    @php $pct = $bar['total'] > 0 ? max(10, (int) round(($bar['total'] / $maxChart) * 100)) : 5; @endphp
                    <button type="button"
                            onclick="document.getElementById('dash-chart-info').textContent = 'Pukul {{ $bar['label'] }}: Rp{{ number_format($bar['total'], 0, ',', '.') }}';"
                            class="flex-1 h-full flex flex-col items-center justify-end group focus:outline-none">
                        <div class="w-full max-w-[30px] rounded-t-xl transition-all group-hover:opacity-85 {{ $bar['is_peak'] ? 'bg-tertiary-fixed-dim' : ($bar['total'] > 0 ? 'bg-primary-container' : 'bg-surface-container') }}"
                             style="height: {{ $pct }}%"></div>
                    </button>
                @endforeach
            </div>
            <div class="flex items-center justify-between gap-2 mt-2">
                @foreach ($summary['chart_series'] as $bar)
                    <span class="flex-1 text-center text-[10px] font-medium text-on-surface-variant">{{ $bar['label'] }}</span>
                @endforeach
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-heading text-base font-bold text-on-surface">Transaksi Terbaru</h2>
                <a href="{{ route('owner.report.index') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Semua</a>
            </div>

            @if ($recentTransactions->isEmpty())
                <p class="text-sm text-on-surface-variant text-center py-8">Belum ada transaksi hari ini.</p>
            @else
                <div class="divide-y divide-surface-container">
                    @foreach ($recentTransactions as $order)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]">
                                        {{ $order->payment_method === 'qris' ? 'qr_code_2' : ($order->payment_method === 'tunai' ? 'payments' : 'account_balance_wallet') }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-semibold text-sm text-on-surface">{{ $order->order_number }}</span>
                                        <span class="px-2 py-0.5 rounded-full bg-surface-container text-[10px] font-semibold uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                                    </div>
                                    <p class="text-xs text-on-surface-variant truncate">
                                        MEJA {{ $order->table->table_number ?? '-' }} · {{ $order->items->map(fn($i) => $i->qty . 'x ' . $i->menu_name)->implode(', ') }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <p class="font-heading font-bold text-sm text-primary">Rp{{ number_format($order->total, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-on-surface-variant">{{ $order->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

