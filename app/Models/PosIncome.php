<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosIncome extends Model
{
    protected $fillable = ['source','amount','income_date','notes'];
}
