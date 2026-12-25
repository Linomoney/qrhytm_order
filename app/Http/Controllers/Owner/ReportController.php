<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService)
    {
    }

    /**
     * Screen 20: Halaman Laporan Penjualan Owner (harian/mingguan/bulanan).
     */
    public function index(Request $request): View
    {
        $period = $request->string('period', 'daily')->toString();
        if (! in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $summary = $this->reportService->summary($period);
        $transactions = $this->reportService
            ->transactionsQuery($summary['start'], $summary['end'])
            ->paginate(10)
            ->withQueryString();

        return view('owner.report.index', compact('summary', 'transactions'));
    }

    /**
     * Tampilan cetak (print-friendly) untuk Laporan Penjualan.
     */
    public function print(Request $request): View
    {
        $period = $request->string('period', 'daily')->toString();
        if (! in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $summary = $this->reportService->summary($period);
        $transactions = $this->reportService
            ->transactionsQuery($summary['start'], $summary['end'])
            ->get();

        return view('owner.report.print', compact('summary', 'transactions'));
    }

    /**
     * Unduh laporan transaksi dalam format CSV (Excel-friendly).
     */
    public function export(Request $request): StreamedResponse
    {
        $period = $request->string('period', 'daily')->toString();
        if (! in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $summary = $this->reportService->summary($period);
        $transactions = $this->reportService
            ->transactionsQuery($summary['start'], $summary['end'])
            ->get();

        $filename = 'laporan-qrhytm-' . $period . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No. Pesanan', 'Tanggal', 'Meja', 'Pelanggan', 'Item', 'Metode', 'Total (Rp)', 'Status']);

            foreach ($transactions as $order) {
                $itemsText = $order->items->map(fn ($i) => $i->qty . 'x ' . $i->menu_name)->implode('; ');
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i:s'),
                    'MEJA ' . ($order->table->table_number ?? '-'),
                    $order->customer->name ?: 'Pelanggan',
                    $itemsText,
                    strtoupper($order->payment_method),
                    $order->total,
                    strtoupper($order->order_status),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

