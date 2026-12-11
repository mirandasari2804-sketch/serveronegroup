<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Notification;
use App\Models\ActivityLog;
use App\Services\PaymentGatewayService;
use App\Services\ProviderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    protected PaymentGatewayService $paymentService;
    protected ProviderService $providerService;

    public function __construct(PaymentGatewayService $paymentService, ProviderService $providerService)
    {
        $this->paymentService = $paymentService;
        $this->providerService = $providerService;
    }

    /**
     * Create Transaction & Request QRIS
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'phone_number' => 'required|string|min:10|max:15|regex:/^08[0-9]{8,13}$/',
            'promo_code' => 'nullable|string',
        ], [
            'phone_number.regex' => 'Format nomor HP tujuan tidak valid (harus diawali 08).',
        ]);

        $user = Auth::user();
        $product = Product::with('operator')->findOrFail($request->product_id);

        if ($product->status !== 'active') {
            return back()->with('error', 'Produk ini sedang tidak aktif atau gangguan.');
        }

        // Anti duplicate check
        if ($this->providerService->isDuplicatePending($request->phone_number, $product->id)) {
            return back()->with('error', 'Terdapat transaksi yang sama untuk nomor ini yang sedang menunggu pembayaran atau pemrosesan. Harap selesaikan atau tunggu beberapa menit.');
        }

        // Discount calculation
        $discountAmount = 0;
        $promoCode = null;

        if ($request->filled('promo_code')) {
            $promo = Promo::where('promo_code', strtoupper(trim($request->promo_code)))->first();
            if ($promo && $promo->isValid()) {
                $discountAmount = $promo->calculateDiscount((float)$product->price);
                $promoCode = $promo->promo_code;
            }
        }

        $totalPrice = max(0, (float)$product->price - $discountAmount);
        $transactionCode = 'TRX-' . date('Ymd') . '-' . Str::upper(Str::random(6));

        DB::beginTransaction();
        try {
            // 1. Create Transaction
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'transaction_code' => $transactionCode,
                'total_price' => $totalPrice,
                'discount_amount' => $discountAmount,
                'promo_code' => $promoCode,
                'payment_status' => 'pending',
                'transaction_status' => 'pending',
                'notes' => 'Menunggu pembayaran QRIS',
            ]);

            // 2. Create Transaction Detail
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'phone_number' => $request->phone_number,
                'product_name' => $product->product_name,
                'price' => $product->price,
                'quantity' => 1,
                'subtotal' => $totalPrice,
            ]);

            // 3. Generate Dynamic QRIS Payment
            $this->paymentService->createQrisPayment($transaction);

            // 4. Notifications & Activity Logs
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Transaksi Dibuat',
                'message' => "Tagihan {$transaction->transaction_code} untuk pembelian {$product->product_name} telah dibuat. Segera lakukan pembayaran QRIS.",
            ]);

            ActivityLog::record(
                $user->id,
                'TRANSACTION_CREATED',
                "Transaksi {$transaction->transaction_code} dibuat untuk nomor {$request->phone_number} sebesar Rp " . number_format($totalPrice, 0, ',', '.')
            );

            DB::commit();

            return redirect()->route('user.payment.show', $transaction->transaction_code)
                ->with('success', 'Transaksi berhasil dibuat! Silakan scan QRIS untuk membayar.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display Dynamic QRIS Payment Page
     */
    public function showPayment(string $transactionCode)
    {
        $transaction = Transaction::with(['details.product.operator', 'payment'])
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payment = $transaction->payment;

        if ($payment && $payment->payment_status === 'pending') {
            $this->paymentService->checkAndExpirePayment($payment);
        }

        return view('user.transactions.payment', compact('transaction', 'payment'));
    }

    /**
     * API Status Polling for QRIS payment page
     */
    public function checkPaymentStatus(string $transactionCode)
    {
        $transaction = Transaction::with('payment')
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payment = $transaction->payment;

        if ($payment && $payment->payment_status === 'pending') {
            $this->paymentService->checkAndExpirePayment($payment);
        }

        return response()->json([
            'transaction_code' => $transaction->transaction_code,
            'payment_status' => $payment?->payment_status ?? 'unknown',
            'transaction_status' => $transaction->transaction_status,
            'is_paid' => $payment?->payment_status === 'paid',
            'is_expired' => $payment?->payment_status === 'expired',
            'is_success' => $transaction->transaction_status === 'success',
        ]);
    }

    /**
     * Simulate Payment Success (Safe Simulation Mode Testing)
     */
    public function simulatePaymentSuccess(string $transactionCode)
    {
        $transaction = Transaction::with('payment')
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $payment = $transaction->payment;

        if (!$payment || $payment->payment_status !== 'pending') {
            return back()->with('info', 'Status transaksi saat ini: ' . ($payment?->payment_status ?? 'tidak ditemukan'));
        }

        // Build valid webhook payload
        $payload = [
            'payment_reference' => $payment->payment_reference,
            'amount' => (float)$payment->amount,
            'status' => 'paid',
            'timestamp' => now()->toIso8601String(),
        ];

        $result = $this->paymentService->handleWebhook($payload, $this->providerService);

        if ($result['success']) {
            return back()->with('success', '[SIMULATION] Pembayaran QRIS berhasil disimulasikan & produk otomatis diaktifkan!');
        }

        return back()->with('error', 'Gagal memproses simulasi: ' . ($result['message'] ?? 'Error'));
    }

    /**
     * User Transaction History List
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['details.product.operator', 'payment'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['pending', 'paid', 'expired', 'failed'])) {
                $query->where('payment_status', $status);
            } elseif (in_array($status, ['processing', 'success'])) {
                $query->where('transaction_status', $status);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_code', 'ilike', "%{$search}%")
                  ->orWhereHas('details', function($sub) use ($search) {
                      $sub->where('phone_number', 'like', "%{$search}%")
                          ->orWhere('product_name', 'ilike', "%{$search}%");
                  });
            });
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('user.transactions.index', compact('transactions'));
    }

    /**
     * User Transaction Detail / Invoice
     */
    public function show(string $transactionCode)
    {
        $transaction = Transaction::with(['details.product.operator', 'payment', 'user'])
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('user.transactions.show', compact('transaction'));
    }

    /**
     * Download PDF Invoice
     */
    public function downloadPdf(string $transactionCode)
    {
        $transaction = Transaction::with(['details.product.operator', 'payment', 'user'])
            ->where('transaction_code', $transactionCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pdf = Pdf::loadView('invoices.pdf', compact('transaction'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("INVOICE-SERVERONE-{$transaction->transaction_code}.pdf");
    }
}
