<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use App\Services\ProviderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected PaymentGatewayService $paymentService;
    protected ProviderService $providerService;

    public function __construct(PaymentGatewayService $paymentService, ProviderService $providerService)
    {
        $this->paymentService = $paymentService;
        $this->providerService = $providerService;
    }

    /**
     * Handle incoming Payment Gateway Webhook
     */
    public function handlePaymentWebhook(Request $request)
    {
        $payload = $request->all();
        $signature = $request->header('X-Webhook-Signature') ?? $request->input('signature');

        // Optional log for debugging
        Log::info('Payment Gateway Webhook received', [
            'payload' => $payload,
            'has_signature' => !empty($signature),
        ]);

        // If gateway mode is not simulation or signature is provided, verify it
        $isSimulation = config('services.payment_gateway.mode') === 'simulation';

        if (!$isSimulation || !empty($signature)) {
            if (!$this->paymentService->verifySignature($payload, $signature)) {
                Log::warning('Webhook signature verification failed', ['payload' => $payload]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid webhook signature',
                ], 401);
            }
        }

        $result = $this->paymentService->handleWebhook($payload, $this->providerService);

        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
        ], 400);
    }
}
