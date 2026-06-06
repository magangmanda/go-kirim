<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherUsage extends Model
{
     protected $table = 'voucher_usage';

    protected $fillable = ['voucher_id', 'user_id', 'order_id'];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }
}