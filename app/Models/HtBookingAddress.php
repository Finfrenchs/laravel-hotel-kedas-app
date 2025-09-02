<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtBookingAddress extends Model
{
    protected $fillable = [
        'ht_booking_id',
        'full_name',
        'phone',
        'email',
        'address',
        'city',
        'country'
    ];

    public function booking()
    {
        return $this->belongsTo(HtBooking::class, 'ht_booking_id');
    }
}
