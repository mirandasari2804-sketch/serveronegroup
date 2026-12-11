<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentGatewayService
{
    protected string $mode;
    protected string $apiKey;
    protected string $secretKey;
    protected string $webhookSecret;

    public function __construct()
    {
        $this->mode = config('services.payment_gateway.mode', env('PAYMENT_GATEWAY_MODE', 'simulation'));
        $this->apiKey = config('services.payment_gateway.key', env('PAYMENT_GATEWAY_KEY', 'sim_key'));
        $this->secretKey = config('services.payment_gateway.secret', env('PAYMENT_GATEWAY_SECRET', 'sim_secret'));
        $this->webhookSecret = config('services.payment_gateway.webhook_secret', env('PAYMENT_GATEWAY_WEBHOOK_SECRET', 'sim_webhook_secret'));
    }

    /**
     * Create Dynamic QRIS Payment for a Transaction
     */
    public function createQrisPayment(Transaction $transaction, int $expiryMinutes = 15): Payment
    {
        $paymentReference = 'PAY-QRIS-' . date('YmdHis') . '-' . Str::upper(Str::random(6));
        $expiredAt = Carbon::now()->addMinutes($expiryMinutes);
        $amount = (float) $transaction->total_price;

        // Generate standard-compliant simulated or gateway QRIS string
        // Format: 000201010212... (EMVCo QRIS compliant structure)
        $qrisPayload = sprintf(
            '00020101021226600016ID.CO.QRIS.WWW011893600999%s52045812530336054%02d%s5802ID5910SERVER ONE6007JAKARTA62070703A016304%s',
            str_pad((string)$transaction->id, 10, '0', STR_PAD_LEFT),
            strlen((string)intval($amount)),
            intval($amount),
            Str::upper(substr(md5($paymentReference), 0, 4))
        );

        // QR Code URL representation (can be rendered as SVG locally or via safe data URL)
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qrisPayload);

        $payment = Payment::create([
            'transaction_id' => $transaction->id,
            'payment_method' => 'QRIS',
            'payment_reference' => $paymentReference,
            'qr_code_url' => $qrCodeUrl,
            'qr_code_payload' => $qrisPayload,
            'amount' => $amount,
            'payment_status' => 'pending',
            'expired_at' => $expiredAt,
        ]);

        return $payment;
    }

    /**
     * Verify Webhook Signature
     * Signature = hash_hmac('sha256', json_encode(payload), webhook_secret)
     */
    public function verifySignature(array $payload, ?string $signature): bool
    {
        if (empty($signature)) {
            return false;
        }

        $expected = hash_hmac('sha256', json_encode($payload), $this->webhookSecret);
        return hash_equals($expected, $signature);
    }

    /**
     * Generate Signature for testing/simulation webhook
     */
    public function generateSignature(array $payload): string
    {
        return hash_hmac('sha256', json_encode($payload), $this->webhookSecret);
    }

    /**
     * Process Webhook Notification
     */
    public function handleWebhook(array $payload, ProviderService $providerService): array
    {
        $reference = $payload['payment_reference'] ?? null;
        $status = strtolower($payload['status'] ?? '');
        $paidAmount = (float) ($payload['amount'] ?? 0);

        if (!$reference) {
            return ['success' => false, 'message' => 'Missing payment_reference'];
        }

        $payment = Payment::where('payment_reference', $reference)->first();
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment reference not found'];
        }

        $transaction = $payment->transaction;

        // Prevent processing if already paid
        if ($payment->payment_status === 'paid') {
            return ['success' => true, 'message' => 'Payment already settled'];
        }

        if ($payment->isExpired()) {
            $payment->update(['payment_status' => 'expired']);
            $transaction->update([
                'payment_status' => 'expired',
                'transaction_status' => 'failed',
                'notes' => 'Pembayaran kedaluwarsa sebelum pembayaran diselesaikan.',
            ]);

            Notification::create([
                'user_id' => $transaction->user_id,
                'title' => 'Pembayaran Kedaluwarsa',
                'message' => "Batas waktu pembayaran untuk transaksi {$transaction->transaction_code} telah habis.",
            ]);

            return ['success' => false, 'message' => 'Payment expired'];
        }

        if ($status === 'paid' || $status === 'success') {
            // Validate amount
            if (abs($paidAmount - (float)$payment->amount) > 0.01) {
                return ['success' => false, 'message' => 'Invalid amount mismatch'];
            }

            $payment->update([
                'payment_status' => 'paid',
                'paid_at' => Carbon::now(),
            ]);

            $transaction->update([
                'payment_status' => 'paid',
                'transaction_status' => 'processing',
                'notes' => 'Pembayaran QRIS tervalidasi. Meneruskan ke provider telekomunikasi...',
            ]);

            ActivityLog::record(
                $transaction->user_id,
                'PAYMENT_SUCCESS',
                "Pembayaran QRIS untuk transaksi {$transaction->transaction_code} berhasil diterima. Ref: {$payment->payment_reference}"
            );

            Notification::create([
                'user_id' => $transaction->user_id,
                'title' => 'Pembayaran Berhasil Diterima!',
                'message' => "Pembayaran QRIS untuk transaksi {$transaction->transaction_code} sebesar Rp " . number_format($payment->amount, 0, ',', '.') . " telah berhasil. Produk Anda sedang diproses.",
            ]);

            // Forward to Provider Service for Product Fulfillment
            $providerResult = $providerService->processOrder($transaction);

            return [
                'success' => true,
                'message' => 'Payment successful and transaction processed',
                'provider_result' => $providerResult,
            ];
        }

        if ($status === 'failed' || $status === 'expired') {
            $payment->update(['payment_status' => $status]);
            $transaction->update([
                'payment_status' => $status,
                'transaction_status' => 'failed',
                'notes' => 'Pembayaran gagal dari gateway: ' . ($payload['message'] ?? 'Unknown error'),
            ]);

            Notification::create([
                'user_id' => $transaction->user_id,
                'title' => 'Pembayaran Gagal',
                'message' => "Pembayaran transaksi {$transaction->transaction_code} dinyatakan gagal.",
            ]);

            return ['success' => false, 'message' => 'Payment status updated to failed'];
        }

        return ['success' => false, 'message' => 'Unhandled status: ' . $status];
    }

    /**
     * Check if payment is expired and update records accordingly
     */
    public function checkAndExpirePayment(Payment $payment): bool
    {
        if ($payment->isExpired()) {
            $payment->update(['payment_status' => 'expired']);
            $payment->transaction->update([
                'payment_status' => 'expired',
                'transaction_status' => 'failed',
                'notes' => 'Waktu pembayaran QRIS telah habis (Expired).',
            ]);

            Notification::create([
                'user_id' => $payment->transaction->user_id,
                'title' => 'Pembayaran Kedaluwarsa',
                'message' => "Transaksi {$payment->transaction->transaction_code} dibatalkan karena melewati batas waktu pembayaran.",
            ]);

            return true;
        }

        return false;
    }
}
