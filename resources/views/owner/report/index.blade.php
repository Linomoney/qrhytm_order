@extends('layouts.owner')

@section('title', 'Laporan Penjualan')

@section('content')
    <!-- Header & Period Filter -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-xl sm:text-2xl font-bold text-on-surface">Laporan Penjualan</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">Periode: {{ $summary['period_label'] }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Period Chips -->
            <div class="inline-flex items-center gap-1 bg-surface-container-lowest p-1 rounded-full shadow-sm">
                @foreach (['daily' => 'Hari Ini', 'weekly' => '7 Hari', 'monthly' => '30 Hari'] as $key => $label)
                    <a href="{{ route('owner.report.index', ['period' => $key]) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all {{ $summary['period'] === $key ? 'bg-primary-container text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('owner.report.print', ['period' => $summary['period']]) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container-lowest text-primary text-xs font-semibold shadow-sm hover:bg-surface-container">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak</span>
            </a>

            <a href="{{ route('owner.report.export', ['period' => $summary['period']]) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-primary-container to-secondary text-on-primary text-xs font-semibold shadow-sm hover:opacity-95">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Unduh CSV</span>
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-3xl bg-primary-container text-on-primary p-5 shadow-md">
            <div class="flex items-center justify-between text-xs text-primary-fixed mb-1">
                <span>Total Pendapatan</span>
                <span class="material-symbols-outlined text-[18px] text-tertiary-fixed-dim">payments</span>
            </div>
            <p class="font-heading text-2xl font-bold text-tertiary-fixed-dim">
                Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-primary-fixed/85 mt-1">Hanya transaksi berstatus Lunas</p>
        </div>

        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                <span>Jumlah Transaksi</span>
                <span class="material-symbols-outlined text-[18px] text-secondary">receipt_long</span>
            </div>
            <p class="font-heading text-2xl font-bold text-on-surface">{{ $summary['total_transactions'] }}</p>
            <p class="text-[11px] text-on-surface-variant mt-1">{{ $summary['total_items_sold'] }} item terjual</p>
        </div>

        <div class="rounded-3xl bg-surface-container-lowest p-5 shadow-sm">
            <div class="flex items-center justify-between text-xs text-on-surface-variant mb-1">
                <span>Menu Terlaris</span>
                <span class="material-symbols-outlined text-[18px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">local_fire_department</span>
            </div>
            @if ($summary['top_menu'])
                <p class="font-heading text-lg font-bold text-primary truncate" title="{{ $summary['top_menu']->menu_name }}">
                    {{ $summary['top_menu']->menu_name }}
                </p>
                <p class="text-[11px] text-on-surface-variant mt-1">{{ $summary['top_menu']->total_qty }}x terjual</p>
            @else
                <p class="font-heading text-lg font-bold text-outline">-</p>
                <p class="text-[11px] text-on-surface-variant mt-1">Belum ada penjualan</p>
            @endif
        </div>
    </div>

    <!-- Chart & Payment Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
        <!-- Interactive Bar Chart -->
        <div class="lg:col-span-2 rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="font-heading text-base font-bold text-on-surface">Grafik Penjualan</h2>
                    <p id="chart-selected-info" class="text-xs text-on-surface-variant">Ketuk batang untuk melihat detail omzet</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>Reguler</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-tertiary-fixed-dim"></span>Puncak</span>
                </div>
            </div>

            @php
                $maxChart = max(1, $summary['chart_series']->max('total') ?? 1);
            @endphp

            <div class="overflow-x-auto no-scrollbar">
                <div class="min-w-[340px]">
                    <div class="h-48 flex items-end justify-between gap-1.5 sm:gap-2.5 pt-6 border-b border-surface-container">
                        @foreach ($summary['chart_series'] as $bar)
                            @php
                                $pct = $bar['total'] > 0 ? max(10, (int) round(($bar['total'] / $maxChart) * 100)) : 4;
                            @endphp
                            <button type="button"
                                    onclick="document.getElementById('chart-selected-info').textContent = '{{ $bar['label'] }}: Rp{{ number_format($bar['total'], 0, ',', '.') }}';"
                                    class="flex-1 h-full flex flex-col items-center justify-end group focus:outline-none">
                                <div class="w-full max-w-[36px] rounded-t-xl transition-all duration-200 group-hover:opacity-85 {{ $bar['is_peak'] ? 'bg-tertiary-fixed-dim' : ($bar['total'] > 0 ? 'bg-primary-container' : 'bg-surface-container') }}"
                                     style="height: {{ $pct }}%"></div>
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between gap-1.5 sm:gap-2.5 mt-2">
                        @foreach ($summary['chart_series'] as $bar)
                            <span class="flex-1 text-center text-[10px] font-medium text-on-surface-variant truncate">{{ $bar['label'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Breakdown -->
        <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
            <h2 class="font-heading text-base font-bold text-on-surface mb-4">Metode Pembayaran</h2>

            @if ($summary['payment_breakdown']->isEmpty())
                <p class="text-xs text-on-surface-variant">Belum ada transaksi lunas pada periode ini.</p>
            @else
                <div class="space-y-4">
                    @php
                        $methodIcons = [
                            'qris' => 'qr_code_2',
                            'tunai' => 'payments',
                            'e-wallet' => 'account_balance_wallet',
                            'transfer_bank' => 'account_balance',
                        ];
                    @endphp
                    @foreach ($summary['payment_breakdown'] as $row)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-on-surface">
                                    <span class="material-symbols-outlined text-[16px] text-primary">{{ $methodIcons[$row->payment_method] ?? 'payments' }}</span>
                                    <span>{{ strtoupper(str_replace('_', ' ', $row->payment_method)) }}</span>
                                </span>
                                <span class="font-bold text-primary">Rp{{ number_format($row->tx_total, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
                                <div class="h-full rounded-full bg-secondary" style="width: {{ $row->percentage }}%"></div>
                            </div>
                            <p class="text-[11px] text-on-surface-variant mt-1">{{ $row->tx_count }} transaksi ({{ $row->percentage }}%)</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Transactions Detail Table -->
    <div class="rounded-3xl bg-surface-container-lowest p-5 sm:p-6 shadow-sm">
        <h2 class="font-heading text-base font-bold text-on-surface mb-4">Detail Transaksi</h2>

        @if ($transactions->isEmpty())
            <p class="text-sm text-on-surface-variant text-center py-8">Belum ada transaksi lunas pada periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-surface-container text-xs text-on-surface-variant">
                            <th class="py-3 pr-4 font-semibold">No. Pesanan</th>
                            <th class="py-3 pr-4 font-semibold">Waktu</th>
                            <th class="py-3 pr-4 font-semibold">Meja</th>
                            <th class="py-3 pr-4 font-semibold">Item</th>
                            <th class="py-3 pr-4 font-semibold">Metode</th>
                            <th class="py-3 text-right font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @foreach ($transactions as $order)
                            <tr class="hover:bg-surface-container-low/50">
                                <td class="py-3 pr-4 font-semibold text-primary whitespace-nowrap">{{ $order->order_number }}</td>
                                <td class="py-3 pr-4 text-xs text-on-surface-variant whitespace-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-3 pr-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container text-xs font-semibold">MEJA {{ $order->table->table_number ?? '-' }}</span>
                                </td>
                                <td class="py-3 pr-4 text-xs text-on-surface max-w-xs">
                                    {{ $order->items->map(fn($i) => $i->qty . 'x ' . $i->menu_name)->implode(', ') }}
                                </td>
                                <td class="py-3 pr-4 text-xs font-semibold uppercase whitespace-nowrap">{{ str_replace('_', ' ', $order->payment_method) }}</td>
                                <td class="py-3 text-right font-heading font-bold text-primary whitespace-nowrap">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $transactions->links('vendor.pagination.qrhytm') }}
            </div>
        @endif
    </div>
@endsection

