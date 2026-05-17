<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('citizen')->after('email');
            $table->foreignId('bank_id')->nullable()->after('role')->constrained('banks')->nullOnDelete();
            $table->foreignId('exchange_company_id')->nullable()->after('bank_id')->constrained('exchange_companies')->nullOnDelete();
            $table->string('national_id', 32)->nullable()->after('exchange_company_id');
            $table->string('phone', 24)->nullable()->after('national_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropForeign(['exchange_company_id']);
            $table->dropColumn(['role', 'bank_id', 'exchange_company_id', 'national_id', 'phone']);
        });
    }
};
