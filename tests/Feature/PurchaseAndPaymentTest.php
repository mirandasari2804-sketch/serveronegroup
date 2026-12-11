<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Tests\TestCase;

class PurchaseAndPaymentTest extends TestCase
{
    protected function getUser()
    {
        return User::where('role', 'user')->first();
    }

    public function test_user_can_view_pulsa_and_internet_pages(): void
    {
        $user = $this->getUser();

        $response = $this->actingAs($user)->get('/pulsa');
        $response->assertStatus(200);
        $response->assertSee('Beli Pulsa');

        $response = $this->actingAs($user)->get('/paket-internet');
        $response->assertStatus(200);
        $response->assertSee('Paket Internet');
    }

    public function test_operator_auto_detection(): void
    {
        $user = $this->getUser();

        $response = $this->actingAs($user)->get('/detect-operator?phone=081234567890');
        $response->assertStatus(200);
        $response->assertJson([
            'found' => true,
            'operator_name' => 'Telkomsel',
        ]);
    }

    public function test_user_can_create_transaction_and_qris(): void
    {
        $user = $this->getUser();
        $product = Product::where('status', 'active')->first();

        $destPhone = '0812' . rand(10000000, 99999999);

        $response = $this->actingAs($user)->post('/checkout', [
            'product_id' => $product->id,
            'phone_number' => $destPhone,
            'promo_code' => '',
        ]);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'payment_status' => 'pending',
            'transaction_status' => 'pending',
        ]);

        $transaction = Transaction::where('user_id', $user->id)->orderBy('id', 'desc')->first();
        $response->assertRedirect(route('user.payment.show', $transaction->transaction_code));

        $this->assertDatabaseHas('payments', [
            'transaction_id' => $transaction->id,
            'payment_method' => 'QRIS',
            'payment_status' => 'pending',
        ]);
    }

    public function test_simulate_payment_success_activates_product(): void
    {
        $user = $this->getUser();
        $product = Product::where('status', 'active')->first();

        // Create transaction directly
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'transaction_code' => 'TRX-TEST-' . rand(10000, 99999),
            'total_price' => $product->price,
            'discount_amount' => 0,
            'payment_status' => 'pending',
            'transaction_status' => 'pending',
        ]);

        $transaction->details()->create([
            'product_id' => $product->id,
            'phone_number' => '081299998888',
            'product_name' => $product->product_name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);

        $paymentService = app(PaymentGatewayService::class);
        $payment = $paymentService->createQrisPayment($transaction);

        // Simulate payment success
        $response = $this->actingAs($user)->post(route('user.payment.simulate', $transaction->transaction_code));
        $response->assertRedirect();

        // Verify status transitions
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'payment_status' => 'paid',
        ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'payment_status' => 'paid',
            'transaction_status' => 'success',
        ]);
    }

    public function test_webhook_payment_verification(): void
    {
        $user = $this->getUser();
        $product = Product::where('status', 'active')->first();

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'transaction_code' => 'TRX-WH-' . rand(10000, 99999),
            'total_price' => $product->price,
            'discount_amount' => 0,
            'payment_status' => 'pending',
            'transaction_status' => 'pending',
        ]);

        $transaction->details()->create([
            'product_id' => $product->id,
            'phone_number' => '081255554444',
            'product_name' => $product->product_name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);

        $paymentService = app(PaymentGatewayService::class);
        $payment = $paymentService->createQrisPayment($transaction);

        $payload = [
            'payment_reference' => $payment->payment_reference,
            'status' => 'paid',
            'amount' => (float)$payment->amount,
            'timestamp' => now()->toIso8601String(),
        ];

        $signature = $paymentService->generateSignature($payload);

        $response = $this->postJson('/webhook/payment', $payload, [
            'X-Webhook-Signature' => $signature,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'payment_status' => 'paid',
        ]);
    }

    public function test_user_can_view_transaction_history_and_pdf(): void
    {
        $user = $this->getUser();
        $transaction = Transaction::where('user_id', $user->id)->orderBy('created_at', 'desc')->first();

        if ($transaction) {
            $response = $this->actingAs($user)->get('/riwayat-transaksi');
            $response->assertStatus(200);
            $response->assertSee($transaction->transaction_code);

            $response = $this->actingAs($user)->get('/transaksi/' . $transaction->transaction_code);
            $response->assertStatus(200);
            $response->assertSee($transaction->transaction_code);

            $response = $this->actingAs($user)->get('/transaksi/' . $transaction->transaction_code . '/download-pdf');
            $response->assertStatus(200);
            $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
        }
    }

    public function test_pulsa_catalog_has_fourteen_nominals_for_all_seven_providers(): void
    {
        $user = $this->getUser();
        $expectedNominals = [
            '5.000', '10.000', '15.000', '20.000', '25.000', '30.000',
            '40.000', '50.000', '75.000', '100.000', '150.000', '200.000',
            '300.000', '500.000'
        ];

        $operators = \App\Models\Operator::where('status', 'active')->get();
        $this->assertCount(7, $operators);

        $expectedProviders = ['Telkomsel', 'IM3 Indosat', 'XL', 'AXIS', 'Tri', 'Smartfren', 'by.U'];
        $this->assertEqualsCanonicalizing($expectedProviders, $operators->pluck('operator_name')->toArray());

        foreach ($operators as $op) {
            $pulsaProds = Product::where('operator_id', $op->id)
                ->whereHas('category', fn($q) => $q->where('category_name', 'Pulsa'))
                ->where('status', 'active')
                ->get();

            $this->assertCount(14, $pulsaProds, "Operator {$op->operator_name} should have 14 pulsa products");

            $quotas = $pulsaProds->pluck('quota')->toArray();
            $this->assertEqualsCanonicalizing($expectedNominals, $quotas);
        }

        // Test Pulsa View shows all 14 nominals for selected operator
        $response = $this->actingAs($user)->get('/pulsa?operator_id=' . $operators->first()->id);
        $response->assertStatus(200);
        $response->assertSee('5.000');
        $response->assertSee('500.000');
    }
}
