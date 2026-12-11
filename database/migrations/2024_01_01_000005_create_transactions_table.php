<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('transaction_code', 50)->unique();
            $table->decimal('total_price', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('promo_code', 50)->nullable();
            $table->string('payment_status', 20)->default('pending')->index(); // pending, paid, expired, failed, refunded
            $table->string('transaction_status', 20)->default('pending')->index(); // pending, processing, success, failed, refund
            $table->string('provider_reference', 100)->nullable();
            $table->text('provider_response')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
