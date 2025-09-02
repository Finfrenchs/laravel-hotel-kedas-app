<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HtAmenity extends Model
{
    protected $fillable = ['name','description'];

    public function rooms()
    {
        return $this->belongsToMany(HtRoom::class,'ht_room_amenity');
    }
}
