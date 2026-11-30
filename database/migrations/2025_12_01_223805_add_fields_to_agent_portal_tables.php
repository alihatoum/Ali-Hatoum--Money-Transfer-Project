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
        Schema::table('agent_profiles', function (Blueprint $table) {
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('wallet_balance', 15, 4)->default(0);
        });

        // Modifying enum is tricky in Laravel/MySQL directly without raw SQL or doctrine/dbal.
        // For simplicity and since we are in dev, we will use raw statement to modify the column.
        DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'ready_for_payout', 'completed', 'cancelled', 'pending_agent_action') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agent_profiles', function (Blueprint $table) {
            $table->dropColumn(['opening_time', 'closing_time']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('wallet_balance');
        });

        // Revert enum
        DB::statement("ALTER TABLE transactions MODIFY COLUMN status ENUM('pending', 'ready_for_payout', 'completed', 'cancelled') DEFAULT 'pending'");
    }
};
