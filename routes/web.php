<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebhookController;

// User Controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\TransactionController as UserTransactionController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\NotificationController as UserNotificationController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OperatorController as AdminOperatorController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin() 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public Webhook Route (also CSRF exempt if called from outside)
Route::post('/webhook/payment', [WebhookController::class, 'handlePaymentWebhook'])->name('webhook.payment');

/*
|--------------------------------------------------------------------------
| User Routes (Role: User)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user'])->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Products & Purchase
    Route::get('/pulsa', [UserProductController::class, 'indexPulsa'])->name('pulsa');
    Route::get('/paket-internet', [UserProductController::class, 'indexInternet'])->name('internet');
    Route::get('/detect-operator', [UserProductController::class, 'detectOperator'])->name('detect-operator');
    Route::post('/check-promo', [UserProductController::class, 'checkPromo'])->name('check-promo');

    // Checkout & Payment
    Route::post('/checkout', [UserTransactionController::class, 'store'])->name('checkout.store');
    Route::get('/payment/{transaction_code}', [UserTransactionController::class, 'showPayment'])->name('payment.show');
    Route::get('/payment/{transaction_code}/status', [UserTransactionController::class, 'checkPaymentStatus'])->name('payment.status');
    Route::post('/payment/{transaction_code}/simulate-success', [UserTransactionController::class, 'simulatePaymentSuccess'])->name('payment.simulate');

    // Transactions History & Invoice
    Route::get('/riwayat-transaksi', [UserTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/{transaction_code}', [UserTransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transaksi/{transaction_code}/download-pdf', [UserTransactionController::class, 'downloadPdf'])->name('transactions.pdf');

    // Profile
    Route::get('/profil', [UserProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/update', [UserProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');

    // Notifications
    Route::get('/notifikasi', [UserNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{id}/read', [UserNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifikasi/read-all', [UserNotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::delete('/notifikasi/{id}', [UserNotificationController::class, 'destroy'])->name('notifications.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Role: Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index']);
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::patch('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Operators
    Route::resource('operators', AdminOperatorController::class)->except(['show']);

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Products
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::patch('/products/{id}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');

    // Transactions
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [AdminTransactionController::class, 'show'])->name('transactions.show');

    // Promos
    Route::resource('promos', AdminPromoController::class)->except(['show']);

    // Notifications
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');

    // Reports
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [AdminReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/export-csv', [AdminReportController::class, 'exportCsv'])->name('reports.export-csv');

    // Activity Logs
    Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
});
