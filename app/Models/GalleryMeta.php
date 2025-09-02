<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryMeta extends Model
{
    protected $fillable = ['gallery_id','key','value'];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function translations()
    {
        return $this->hasMany(GalleryMetaTranslation::class);
    }
}
