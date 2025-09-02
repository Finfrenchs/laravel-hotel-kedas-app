<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosExpense extends Model
{
    protected $fillable = ['category','amount','expense_date','notes'];
}
