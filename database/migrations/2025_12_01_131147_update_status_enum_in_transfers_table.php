<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
        {
            DB::statement("ALTER TABLE transfers MODIFY status ENUM('pending', 'in_progress', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'pending'");
        }

    public function down()
        {
            DB::statement("ALTER TABLE transfers MODIFY status ENUM('pending', 'in_progress', 'completed', 'failed', 'refunded') DEFAULT 'pending'");
        }
};