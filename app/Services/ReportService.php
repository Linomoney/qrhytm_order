<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Ambil ringkasan laporan penjualan berdasarkan periode: daily, weekly, monthly.
     *
     * @return array<string, mixed>
     */
    public function summary(string $period = 'daily'): array
    {
        [$start, $end, $label] = $this->resolveRange($period);

        $paidOrdersQuery = Order::where('payment_status', Order::PAYMENT_PAID)
            ->whereBetween('created_at', [$start, $end]);

        $totalRevenue = (int) (clone $paidOrdersQuery)->sum('total');
        $totalTransactions = (int) (clone $paidOrdersQuery)->count();
        $totalItemsSold = (int) OrderItem::whereHas('order', function ($q) use ($start, $end) {
            $q->where('payment_status', Order::PAYMENT_PAID)
              ->whereBetween('created_at', [$start, $end]);
        })->sum('qty');

        $topMenu = OrderItem::select('menu_name', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->whereHas('order', function ($q) use ($start, $end) {
                $q->where('payment_status', Order::PAYMENT_PAID)
                  ->whereBetween('created_at', [$start, $end]);
            })
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->first();

        $paymentBreakdown = (clone $paidOrdersQuery)
            ->select('payment_method', DB::raw('COUNT(*) as tx_count'), DB::raw('SUM(total) as tx_total'))
            ->groupBy('payment_method')
            ->orderByDesc('tx_total')
            ->get()
            ->map(function ($row) use ($totalRevenue) {
                $row->percentage = $totalRevenue > 0 ? round(($row->tx_total / $totalRevenue) * 100) : 0;

                return $row;
            });

        $chartSeries = $this->buildChartSeries($period, $start, $end);

        return [
            'period' => $period,
            'period_label' => $label,
            'start' => $start,
            'end' => $end,
            'total_revenue' => $totalRevenue,
            'total_transactions' => $totalTransactions,
            'total_items_sold' => $totalItemsSold,
            'top_menu' => $topMenu,
            'payment_breakdown' => $paymentBreakdown,
            'chart_series' => $chartSeries,
        ];
    }

    /**
     * Ambil daftar transaksi paid untuk tabel laporan.
     */
    public function transactionsQuery(Carbon $start, Carbon $end)
    {
        return Order::with(['items', 'table', 'customer'])
            ->where('payment_status', Order::PAYMENT_PAID)
            ->whereBetween('created_at', [$start, $end])
            ->latest();
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: string}
     */
    private function resolveRange(string $period): array
    {
        $end = now()->endOfDay();

        return match ($period) {
            'weekly' => [now()->subDays(6)->startOfDay(), $end, '7 Hari Terakhir'],
            'monthly' => [now()->subDays(29)->startOfDay(), $end, '30 Hari Terakhir'],
            default => [now()->startOfDay(), $end, 'Hari Ini (' . now()->format('d M Y') . ')'],
        };
    }

    /**
     * Bangun data batang grafik harian (untuk weekly/monthly) atau per jam (untuk daily).
     *
     * @return Collection<int, array{label: string, total: int, is_peak: bool}>
     */
    private function buildChartSeries(string $period, Carbon $start, Carbon $end): Collection
    {
        $orders = Order::where('payment_status', Order::PAYMENT_PAID)
            ->whereBetween('created_at', [$start, $end])
            ->get(['total', 'created_at']);

        $buckets = collect();

        if ($period === 'daily') {
            $slots = ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00', '22:00'];
            foreach ($slots as $slot) {
                $buckets->put($slot, 0);
            }
            foreach ($orders as $order) {
                $hour = (int) $order->created_at->format('H');
                $bucketHour = (int) (floor($hour / 2) * 2);
                $bucketHour = max(8, min(22, $bucketHour));
                $key = str_pad((string) $bucketHour, 2, '0', STR_PAD_LEFT) . ':00';
                $buckets->put($key, ($buckets->get($key, 0)) + $order->total);
            }
        } else {
            $days = $period === 'monthly' ? 14 : 7;
            $cursor = now()->subDays($days - 1)->startOfDay();
            for ($i = 0; $i < $days; $i++) {
                $key = $cursor->format('d/m');
                $buckets->put($key, 0);
                $cursor->addDay();
            }
            foreach ($orders as $order) {
                $key = $order->created_at->format('d/m');
                if ($buckets->has($key)) {
                    $buckets->put($key, $buckets->get($key) + $order->total);
                }
            }
        }

        $maxVal = $buckets->max() ?? 0;

        return $buckets->map(fn ($total, $label) => [
            'label' => $label,
            'total' => (int) $total,
            'is_peak' => $maxVal > 0 && $total === $maxVal,
        ])->values();
    }
}

