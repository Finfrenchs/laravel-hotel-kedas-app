<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactCustomField extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'field_name',
        'field_value',
        'field_type',
    ];

    // Relasi ke Contact
    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
