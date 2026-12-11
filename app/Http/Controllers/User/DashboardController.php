<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Active Promos for Carousel
        $promos = Promo::where('status', 'active')
            ->where('end_date', '>=', now())
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // All 8 Active Providers
        $operators = Operator::where('status', 'active')->orderBy('id', 'asc')->get();

        // Popular Products
        $popularProducts = Product::with(['operator', 'category'])
            ->where('status', 'active')
            ->take(8)
            ->get();

        // Categories breakdown for interactive filter tabs
        $pulsaProducts = Product::with(['operator', 'category'])
            ->where('status', 'active')
            ->where('category_id', 1)
            ->take(6)
            ->get();

        $dataProducts = Product::with(['operator', 'category'])
            ->where('status', 'active')
            ->where('category_id', 2)
            ->take(8)
            ->get();

        // Recent user transactions
        $recentTransactions = Transaction::with(['details.product.operator', 'payment'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Unread notifications count
        $unreadNotificationsCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('user.dashboard', compact(
            'user',
            'promos',
            'operators',
            'popularProducts',
            'pulsaProducts',
            'dataProducts',
            'recentTransactions',
            'unreadNotificationsCount'
        ));
    }
}
