<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug'];

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
    }
}
