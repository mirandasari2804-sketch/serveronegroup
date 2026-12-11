<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalTransactions = Transaction::count();

        // Revenue from paid or successful transactions
        $totalRevenue = Transaction::where('payment_status', 'paid')
            ->sum('total_price');

        // Total profit from successful & paid transactions: (selling price - cost price) * quantity
        $totalProfit = (float) DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->where('transactions.payment_status', 'paid')
            ->where('transactions.transaction_status', 'success')
            ->selectRaw('COALESCE(SUM((transaction_details.price - COALESCE(products.cost_price, 0)) * transaction_details.quantity), 0) as total_profit')
            ->value('total_profit');

        $totalPending = Transaction::where('payment_status', 'pending')->count();
        $totalSuccess = Transaction::where('transaction_status', 'success')->count();
        $totalFailed = Transaction::where(function($q) {
            $q->where('transaction_status', 'failed')
              ->orWhere('payment_status', 'expired');
        })->count();

        // Recent 7 transactions
        $recentTransactions = Transaction::with(['user', 'details.product.operator', 'payment'])
            ->orderBy('created_at', 'desc')
            ->take(7)
            ->get();

        // Top selling products
        $topProducts = Product::with(['operator', 'category'])
            ->withCount('transactionDetails')
            ->orderBy('transaction_details_count', 'desc')
            ->take(5)
            ->get();

        // Chart.js Data: Last 7 Days Sales & Revenue
        $chartLabels = [];
        $chartSalesData = [];
        $chartRevenueData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateStr = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d M');

            $daySales = Transaction::whereDate('created_at', $dateStr)->count();
            $dayRevenue = Transaction::whereDate('created_at', $dateStr)
                ->where('payment_status', 'paid')
                ->sum('total_price');

            $chartSalesData[] = (int) $daySales;
            $chartRevenueData[] = (float) $dayRevenue;
        }

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTransactions',
            'totalRevenue',
            'totalProfit',
            'totalPending',
            'totalSuccess',
            'totalFailed',
            'recentTransactions',
            'topProducts',
            'chartLabels',
            'chartSalesData',
            'chartRevenueData'
        ));
    }
}
