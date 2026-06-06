<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_create_vouchers_table.php
public function up()
{
    Schema::create('vouchers', function (Blueprint $table) {
        $table->id();
        $table->string('kode')->unique();
        $table->enum('jenis', ['persen', 'nominal']);
        $table->decimal('nilai', 10, 2);
        $table->decimal('min_order', 10, 2)->default(0);
        $table->integer('kuota')->default(100);
        $table->integer('terpakai')->default(0);
        $table->date('expired_at');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
