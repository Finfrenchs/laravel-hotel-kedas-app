<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['slug'];

    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class);
    }
}
