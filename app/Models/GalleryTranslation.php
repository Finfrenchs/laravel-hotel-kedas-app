<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryTranslation extends Model
{
    protected $fillable = ['gallery_meta_id','locale','value'];

    public function meta()
    {
        return $this->belongsTo(GalleryMeta::class);
    }
}
