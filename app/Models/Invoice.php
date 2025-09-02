<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['ht_booking_id','invoice_number','invoice_date','amount','status'];

    public function booking()
    {
        return $this->belongsTo(HtBooking::class);
    }
}
