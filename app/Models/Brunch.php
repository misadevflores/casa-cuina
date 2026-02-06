<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brunch extends Model
{
    //
    protected $fillable = ['name', 'phone', 'amount', 'type', 'date_branch', 'time_branch', 'price'];
}
