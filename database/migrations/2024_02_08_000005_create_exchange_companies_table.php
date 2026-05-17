<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('cbl_key', 64)->nullable()->unique(); // CBL registration / IBAN linked
            $table->string('iban', 64)->nullable();
            $table->decimal('balance_lyd', 18, 2)->default(0); // رصيد بالدينار لدى المصرف
            $table->decimal('reserved_lyd', 18, 2)->default(0); // محجوز (مجموع العقود المجمدة)
            $table->boolean('is_active')->default(true);
            $table->string('static_ip', 45)->nullable(); // للربط الآمن
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_companies');
    }
};
