<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ReportService $reportService)
    {
    }

    /**
     * Screen 18: Dashboard Pemilik (ringkasan penjualan hari ini & transaksi terbaru).
     */
    public function index(): View
    {
        $summary = $this->reportService->summary('daily');
        $recentTransactions = $this->reportService
            ->transactionsQuery($summary['start'], $summary['end'])
            ->take(6)
            ->get();

        return view('owner.dashboard', compact('summary', 'recentTransactions'));
    }
}

