<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('promo_name', 100);
            $table->string('promo_code', 50)->unique();
            $table->text('description')->nullable();
            $table->string('discount_type', 20)->default('percentage'); // percentage or fixed
            $table->decimal('discount_value', 12, 2);
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
