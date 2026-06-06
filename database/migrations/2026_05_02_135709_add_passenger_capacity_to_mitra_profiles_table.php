<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mitra_profiles', function (Blueprint $table) {
            $table->unsignedTinyInteger('passenger_capacity')
                  ->default(1)
                  ->after('vehicle_type')
                  ->comment('Kapasitas penumpang: motor=1, mobil=4-7');
        });

        // Isi otomatis berdasarkan vehicle_type yang sudah ada
        DB::statement("
            UPDATE mitra_profiles
            SET passenger_capacity = CASE
                WHEN vehicle_type = 'motor' THEN 1
                WHEN vehicle_type = 'mobil' THEN 4
                ELSE 1
            END
        ");
    }

    public function down(): void
    {
        Schema::table('mitra_profiles', function (Blueprint $table) {
            $table->dropColumn('passenger_capacity');
        });
    }
};