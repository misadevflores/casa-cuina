<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'start_time',
        'end_time',
        'whatsapp_notify',
        'logo',
    ];
}
