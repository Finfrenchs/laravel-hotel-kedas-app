<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['ht_booking_id','method','bank_name','account_number','qris_code','status'];

    public function booking()
    {
        return $this->belongsTo(HtBooking::class);
    }
}
