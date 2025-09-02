<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title','slug','cover_image','video_url'];

    public function meta()
    {
        return $this->hasMany(GalleryMeta::class);
    }
}
