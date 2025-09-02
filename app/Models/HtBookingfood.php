<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtBookingFood extends Model
{
    protected $fillable = [
        'ht_booking_id',
        'food_name',
        'price',
        'quantity'
    ];
    
    public function booking()
    {
        return $this->belongsTo(HtBooking::class, 'ht_booking_id');
    }
}
