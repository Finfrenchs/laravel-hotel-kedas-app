<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['slug','category_id'];

    public function translations()
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
