<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exchange_company_id')->constrained()->cascadeOnDelete();
            $table->date('contract_date');
            $table->string('currency', 8)->default('USD');
            $table->decimal('amount_foreign', 18, 2);
            $table->decimal('exchange_rate', 18, 6);
            $table->decimal('amount_lyd', 18, 2);
            $table->string('status', 32)->default('draft'); // draft, submitted, frozen, approved, rejected
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('frozen_at')->nullable();
            $table->foreignId('frozen_by_bank_id')->nullable()->constrained('banks')->nullOnDelete();
            $table->timestamp('cbl_approved_at')->nullable();
            $table->timestamp('cbl_rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
        Schema::table('daily_contracts', function (Blueprint $table) {
            $table->index(['contract_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_contracts');
    }
};
