<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cbl_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained()->cascadeOnDelete();
            $table->string('type', 32); // freeze_batch, settlement_batch
            $table->json('payload')->nullable(); // contract ids, amounts
            $table->string('status', 32)->default('sent'); // sent, acknowledged, failed
            $table->timestamp('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbl_notifications');
    }
};
