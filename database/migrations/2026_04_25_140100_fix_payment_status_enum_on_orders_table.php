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
    DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status 
        ENUM('unpaid','pending','paid','refunded') NOT NULL DEFAULT 'unpaid'");
}

public function down(): void
{
    DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status 
        ENUM('pending','paid','refunded') NOT NULL DEFAULT 'pending'");
}
};
