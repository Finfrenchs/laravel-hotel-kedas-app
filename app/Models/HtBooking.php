<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtBooking extends Model
{
    protected $fillable = ['user_id','status','payment_status','total_amount'];

    public function user(){ return $this->belongsTo(User::class); }
    public function rooms(){ return $this->hasMany(HtBookingRoom::class); }
    public function address(){ return $this->hasOne(HtBookingAddress::class); }
    public function foods(){ return $this->hasMany(HtBookingFood::class); }
    public function payment(){ return $this->hasOne(Payment::class); }
    public function invoice(){ return $this->hasOne(Invoice::class); }
}
