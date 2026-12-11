<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'thismonth');

        if ($period === 'today') {
            $startDate = now()->toDateString();
            $endDate = now()->toDateString();
        } elseif ($period === '7days') {
            $startDate = now()->subDays(6)->toDateString();
            $endDate = now()->toDateString();
        } elseif ($period === '30days') {
            $startDate = now()->subDays(29)->toDateString();
            $endDate = now()->toDateString();
        } elseif ($period === 'thismonth') {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
        } else { // custom
            $period = 'custom';
            $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
            $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());
        }

        $status = $request->query('status', 'all');

        $query = Transaction::with(['user', 'details.product.operator', 'payment'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        if ($status !== 'all') {
            $query->where('transaction_status', $status);
        }

        $transactions = (clone $query)->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        // Summary Calculations
        $allPeriodTrx = (clone $query)->get();
        $totalTransactions = $allPeriodTrx->count();
        $paidTrx = $allPeriodTrx->where('payment_status', 'paid');
        $totalRevenue = $paidTrx->sum('total_price');
        $successfulTrx = $allPeriodTrx->where('transaction_status', 'success')->count();
        $pendingTrx = $allPeriodTrx->where('payment_status', 'pending')->count();
        $failedTrx = $allPeriodTrx->whereIn('transaction_status', ['failed'])->count();

        $averagePerTrx = $successfulTrx > 0 ? round($totalRevenue / $successfulTrx) : 0;

        // Daily chart data between startDate and endDate
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        // limit chart to at most 31 days so it looks great
        $diffDays = $start->diffInDays($end);
        if ($diffDays > 31) {
            $start = (clone $end)->subDays(30);
        }

        $dailyChartLabels = [];
        $dailyChartRevenues = [];
        $maxRevenueValue = 0;
        $maxRevenueDate = '-';

        for ($d = clone $start; $d <= $end; $d->addDay()) {
            $dateStr = $d->format('Y-m-d');
            $dailyChartLabels[] = $d->format('d M');
            $dayRev = (float) Transaction::whereDate('created_at', $dateStr)
                ->where('payment_status', 'paid')
                ->sum('total_price');
            $dailyChartRevenues[] = $dayRev;
            if ($dayRev > $maxRevenueValue) {
                $maxRevenueValue = $dayRev;
                $maxRevenueDate = $d->format('d M Y');
            }
        }

        // Product sales contribution analysis
        $productStats = [];
        foreach ($paidTrx as $trx) {
            foreach ($trx->details as $det) {
                $pName = $det->product_name;
                if (!isset($productStats[$pName])) {
                    $productStats[$pName] = [
                        'name' => $pName,
                        'sold_count' => 0,
                        'revenue' => 0,
                    ];
                }
                $productStats[$pName]['sold_count']++;
                $productStats[$pName]['revenue'] += (float) $det->price;
            }
        }

        usort($productStats, fn($a, $b) => $b['revenue'] <=> $a['revenue']);
        $productAnalysis = array_map(function($p) use ($totalRevenue) {
            $p['contribution_pct'] = $totalRevenue > 0 ? round(($p['revenue'] / $totalRevenue) * 100, 1) : 0;
            return $p;
        }, array_values($productStats));

        return view('admin.reports.index', compact(
            'transactions',
            'period',
            'startDate',
            'endDate',
            'status',
            'totalTransactions',
            'totalRevenue',
            'successfulTrx',
            'pendingTrx',
            'failedTrx',
            'averagePerTrx',
            'dailyChartLabels',
            'dailyChartRevenues',
            'maxRevenueValue',
            'maxRevenueDate',
            'productAnalysis'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());
        $status = $request->query('status', 'all');

        $query = Transaction::with(['user', 'details.product.operator', 'payment'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        if ($status !== 'all') {
            $query->where('transaction_status', $status);
        }

        $transactions = $query->orderBy('created_at', 'asc')->get();
        $totalRevenue = $transactions->where('payment_status', 'paid')->sum('total_price');

        ActivityLog::record(
            Auth::id(),
            'ADMIN_EXPORT_PDF',
            "Admin mengunduh laporan PDF transaksi periode {$startDate} s/d {$endDate}"
        );

        $pdf = Pdf::loadView('reports.pdf', compact('transactions', 'startDate', 'endDate', 'totalRevenue', 'status'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download("LAPORAN-TRANSAKSI-SERVERONE-{$startDate}-sd-{$endDate}.pdf");
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->endOfMonth()->toDateString());
        $status = $request->query('status', 'all');

        $query = Transaction::with(['user', 'details.product.operator', 'payment'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        if ($status !== 'all') {
            $query->where('transaction_status', $status);
        }

        $transactions = $query->orderBy('created_at', 'asc')->get();

        ActivityLog::record(
            Auth::id(),
            'ADMIN_EXPORT_EXCEL',
            "Admin mengunduh data CSV/Excel laporan transaksi periode {$startDate} s/d {$endDate}"
        );

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"LAPORAN-SERVERONE-{$startDate}-sd-{$endDate}.csv\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'ID Transaksi',
                'Kode Transaksi',
                'Tanggal',
                'Nama Pelanggan',
                'Nomor HP Tujuan',
                'Produk',
                'Harga Produk',
                'Diskon',
                'Total Bayar',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Status Transaksi',
                'Ref Provider',
            ]);

            foreach ($transactions as $trx) {
                $detail = $trx->details->first();
                fputcsv($handle, [
                    $trx->id,
                    $trx->transaction_code,
                    $trx->created_at->format('Y-m-d H:i:s'),
                    $trx->user?->name ?? 'Guest',
                    $detail?->phone_number ?? '-',
                    $detail?->product_name ?? '-',
                    $detail?->price ?? 0,
                    $trx->discount_amount ?? 0,
                    $trx->total_price ?? 0,
                    $trx->payment?->payment_method ?? 'QRIS',
                    $trx->payment_status,
                    $trx->transaction_status,
                    $trx->provider_reference ?? '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
