<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sender_id')->constrained('users');
        $table->foreignId('beneficiary_id')->constrained('beneficiaries');
        $table->foreignId('agent_id')->nullable()->constrained('users');
        $table->decimal('amount', 10, 2);
        $table->string('from_currency', 10);
        $table->string('to_currency', 10);
        $table->decimal('converted_amount', 10, 2)->nullable();
        $table->decimal('fee', 10, 2)->nullable();
        $table->decimal('total_amount', 10, 2)->nullable();
        $table->enum('transfer_speed', ['instant', 'same_day', 'standard'])->default('standard');
        $table->enum('status', ['pending', 'in_progress', 'completed', 'failed', 'refunded', 'cancelled'])->default('pending');
        $table->string('tracking_code')->unique();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
