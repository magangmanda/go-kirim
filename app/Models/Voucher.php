<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'kode', 'jenis', 'nilai', 'min_order',
        'kuota', 'expired_at', 'is_active'
    ];

    protected $casts = [
        'expired_at' => 'date',
        'is_active'  => 'boolean',
    ];

    public function usages()
    {
        return $this->hasMany(VoucherUsage::class); 
    }

    public function isValid()
    {
        return $this->is_active
            && $this->expired_at >= now()
            && $this->terpakai < $this->kuota;
    }

    public function hitungDiskon($total)
    {
        if ($this->jenis === 'persen') {
            return $total * ($this->nilai / 100);
        }
        return $this->nilai;
    }
}