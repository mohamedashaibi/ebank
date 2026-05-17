<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency', 8); // USD, EUR, etc.
            $table->decimal('rate', 18, 6); // وحدة العملة = rate دينار
            $table->date('effective_date');
            $table->string('source', 32)->default('cbl'); // CBL official
            $table->timestamps();
        });
        Schema::table('exchange_rates', function (Blueprint $table) {
            $table->unique(['currency', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
