<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class ProviderService
{
    protected string $mode;
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->mode = config('services.provider.mode', env('PROVIDER_MODE', 'simulation'));
        $this->apiKey = config('services.provider.key', env('PROVIDER_API_KEY', 'sim_provider_key'));
        $this->apiUrl = config('services.provider.url', env('PROVIDER_API_URL', 'https://api.distributor-telekomunikasi.example.com'));
    }

    /**
     * Check product availability
     */
    public function checkProductAvailability(Product $product): bool
    {
        if ($this->mode === 'simulation') {
            return $product->status === 'active';
        }

        // Production HTTP request would be placed here
        return $product->status === 'active';
    }

    /**
     * Prevent duplicate submission for identical phone & product within 2 minutes
     */
    public function isDuplicatePending(string $phone, int $productId, ?int $excludeTransactionId = null): bool
    {
        $query = Transaction::whereHas('details', function ($q) use ($phone, $productId) {
            $q->where('phone_number', $phone)
              ->where('product_id', $productId);
        })
        ->whereIn('transaction_status', ['pending', 'processing'])
        ->where('created_at', '>=', now()->subMinutes(2));

        if ($excludeTransactionId) {
            $query->where('id', '!=', $excludeTransactionId);
        }

        return $query->exists();
    }

    /**
     * Process order fulfillment to Telecommunication Distributor
     */
    public function processOrder(Transaction $transaction): array
    {
        // Guard: only execute if transaction is paid and ready for processing
        if ($transaction->payment_status !== 'paid') {
            return [
                'success' => false,
                'message' => 'Cannot fulfill unpaid transaction.',
            ];
        }

        $detail = $transaction->details->first();
        if (!$detail) {
            $transaction->update([
                'transaction_status' => 'failed',
                'notes' => 'Fulfillment failed: Transaction detail not found.',
            ]);
            return ['success' => false, 'message' => 'Detail missing'];
        }

        if ($this->mode === 'simulation') {
            return $this->processSimulationOrder($transaction, $detail);
        }

        // Live API integration logic (when credentials provided)
        return $this->processLiveOrder($transaction, $detail);
    }

    /**
     * Simulation provider execution with clear [SIMULATION] labels
     */
    protected function processSimulationOrder(Transaction $transaction, $detail): array
    {
        $providerRef = 'SIM-PROV-' . date('Ymd') . '-' . Str::upper(Str::random(8));
        $serialNumber = 'SN' . date('YmdHis') . rand(1000, 9999);

        // Simulated provider response
        $providerResponse = [
            'status' => 'SUCCESS',
            'mode' => 'SIMULATION',
            'provider_reference' => $providerRef,
            'serial_number' => $serialNumber,
            'product_name' => $detail->product_name,
            'destination_phone' => $detail->phone_number,
            'price' => $detail->price,
            'message' => '[SIMULATION] Transaksi berhasil diproses oleh Simulator Distributor Telekomunikasi SERVER ONE.',
            'timestamp' => now()->toIso8601String(),
        ];

        $transaction->update([
            'transaction_status' => 'success',
            'provider_reference' => $providerRef,
            'provider_response' => json_encode($providerResponse),
            'notes' => '[SIMULATION] Produk berhasil diaktifkan. SN: ' . $serialNumber,
        ]);

        ActivityLog::record(
            $transaction->user_id,
            'PRODUCT_ACTIVATED',
            "[SIMULATION] Aktivasi produk {$detail->product_name} ke nomor {$detail->phone_number} berhasil. Ref: {$providerRef}"
        );

        Notification::create([
            'user_id' => $transaction->user_id,
            'title' => 'Pembelian Berhasil!',
            'message' => "Produk {$detail->product_name} untuk nomor {$detail->phone_number} berhasil diaktifkan. Ref: {$providerRef}. Terima kasih!",
        ]);

        return [
            'success' => true,
            'message' => '[SIMULATION] Transaksi berhasil',
            'data' => $providerResponse,
        ];
    }

    /**
     * Live API order placeholder
     */
    protected function processLiveOrder(Transaction $transaction, $detail): array
    {
        // When production credentials exist, dispatch HTTP client request to API
        return [
            'success' => true,
            'message' => 'Order submitted to provider API',
        ];
    }
}
