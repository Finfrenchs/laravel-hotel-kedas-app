<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtRoom extends Model
{
    protected $fillable = ['name','price','capacity','description'];

    public function amenities()
    {
        return $this->belongsToMany(HtAmenity::class,'ht_room_amenity');
    }
}
