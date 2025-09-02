<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['slug','start_date','end_date','image'];

    public function translations()
    {
        return $this->hasMany(EventTranslation::class);
    }
}
