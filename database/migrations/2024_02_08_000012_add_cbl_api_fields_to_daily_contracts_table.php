<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_contracts', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->unique()->after('id');
            $table->decimal('cash_price', 18, 6)->nullable()->after('amount_lyd');
            $table->decimal('bank_transfer_price', 18, 6)->nullable()->after('cash_price');
        });
    }

    public function down(): void
    {
        Schema::table('daily_contracts', function (Blueprint $table) {
            $table->dropColumn(['uuid', 'cash_price', 'bank_transfer_price']);
        });
    }
};
