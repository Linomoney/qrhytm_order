<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan — Warkop Rindang Teduh</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/rindang.jpg') }}">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; color: #191d15; margin: 0; padding: 16px; background: #fff; }
        .container { max-width: 960px; margin: 0 auto; }
        h1 { margin: 0 0 4px; font-size: 20px; color: #064e3b; }
        .meta { font-size: 12px; color: #404944; margin-bottom: 18px; }
        .kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px; }
        .kpi { border: 1px solid #dfe4d3; border-radius: 12px; padding: 12px 16px; }
        .kpi small { display: block; color: #404944; font-size: 11px; margin-bottom: 4px; }
        .kpi strong { font-size: 16px; color: #064e3b; }
        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 560px; }
        th, td { border: 1px solid #dfe4d3; padding: 8px; text-align: left; }
        th { background: #f3f5e8; }
        .right { text-align: right; }
        @media (max-width: 640px) {
            .kpis { grid-template-columns: 1fr; }
            h1 { font-size: 18px; }
        }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print" style="margin-bottom:16px;">
            <button onclick="window.print()" style="padding:10px 20px;border-radius:999px;border:0;background:#064e3b;color:#fff;font-weight:600;cursor:pointer;">
                Cetak / Simpan PDF
            </button>
        </div>

        <h1>Laporan Penjualan — QRHYTM ORDER (Warkop Rindang Teduh)</h1>
        <div class="meta">Periode: {{ $summary['period_label'] }} · Dicetak: {{ now()->format('d M Y, H:i') }} WIB</div>

        <div class="kpis">
            <div class="kpi"><small>Total Pendapatan</small><strong>Rp{{ number_format($summary['total_revenue'], 0, ',', '.') }}</strong></div>
            <div class="kpi"><small>Jumlah Transaksi</small><strong>{{ $summary['total_transactions'] }} Transaksi</strong></div>
            <div class="kpi"><small>Menu Terlaris</small><strong>{{ $summary['top_menu'] ? $summary['top_menu']->menu_name . ' (' . $summary['top_menu']->total_qty . 'x)' : '-' }}</strong></div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Waktu</th>
                        <th>Meja</th>
                        <th>Item</th>
                        <th>Metode</th>
                        <th class="right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>MEJA {{ $order->table->table_number ?? '-' }}</td>
                            <td>{{ $order->items->map(fn($i) => $i->qty . 'x ' . $i->menu_name)->implode(', ') }}</td>
                            <td>{{ strtoupper($order->payment_method) }}</td>
                            <td class="right">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;">Belum ada transaksi lunas pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
