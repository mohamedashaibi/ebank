<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // المواطن
            $table->foreignId('exchange_company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('daily_contract_id')->nullable()->constrained()->nullOnDelete();
            $table->string('currency', 8)->default('USD');
            $table->decimal('amount_foreign', 18, 2);
            $table->decimal('amount_lyd', 18, 2);
            $table->decimal('exchange_rate', 18, 6);
            $table->string('service_type', 32); // cash, fast_transfer, card_load
            $table->string('national_id', 32);
            $table->string('phone', 24);
            $table->string('status', 32)->default('pending'); // pending, completed, rejected
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_orders');
    }
};
