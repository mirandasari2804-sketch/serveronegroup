<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->unique()->constrained('transactions')->cascadeOnDelete();
            $table->string('payment_method', 50)->default('QRIS');
            $table->string('payment_reference', 100)->unique();
            $table->text('qr_code_url')->nullable();
            $table->text('qr_code_payload')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('payment_status', 20)->default('pending')->index();
            $table->timestamp('expired_at')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
