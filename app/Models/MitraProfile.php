<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraProfile extends Model
{
    protected $fillable = [
        'user_id','vehicle_type','vehicle_brand','vehicle_plate',
        'ktp_number','sim_number','ktp_photo','sim_photo',
        'latitude','longitude','is_online','rating',
        'total_trips','total_earnings','status','passenger_capacity'
    ];

    protected $casts = [
        'is_online'      => 'boolean',
        'rating'         => 'float',
        'total_earnings' => 'float',
    ];

     /**
     * Batasan kapasitas berdasarkan jenis kendaraan
     */
    public const CAPACITY_RULES = [
        'motor' => ['min' => 1, 'max' => 1, 'default' => 1],
        'mobil' => ['min' => 2, 'max' => 7, 'default' => 4],
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getVehicleLabelAttribute(): string
    {
        return ucfirst($this->vehicle_type) . ' · ' . $this->vehicle_brand . ' · ' . $this->vehicle_plate;
    }

    /**
     * Cek apakah mitra bisa menampung sejumlah penumpang
     */
    public function canAccommodate(int $passengerCount): bool
    {
        return $passengerCount >= 1
            && $passengerCount <= $this->passenger_capacity;
    }

    /**
     * Ambil aturan kapasitas untuk vehicle_type ini
     */
    public function getCapacityRules(): array
    {
        return self::CAPACITY_RULES[$this->vehicle_type]
            ?? self::CAPACITY_RULES['motor'];
    }
}