<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtBookingRoom extends Model
{
    protected $fillable = ['ht_booking_id','ht_room_id','check_in','check_out'];
}
