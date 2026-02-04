<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventChecklist extends Model
{
    //
    protected $table = 'event_checklist_api';
    protected $fillable = ['name', 'cantidad', 'service_description', 'price'];
}
