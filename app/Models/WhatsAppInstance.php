<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppInstance extends Model
{
    protected $table = 'whatsapp_instances';

    protected $fillable = [
        'name',
        'number',
        'instance_id',
        'profile_picture_url',
        'status',
        'reject_call',
        'msg_call',
        'groups_ignore',
        'always_online',
        'read_messages',
        'read_status',
        'sync_full_history',
        'count',
        'pairing_code',
        'qr_code',
    ];

    protected $casts = [
        'reject_call' => 'boolean',
        'groups_ignore' => 'boolean',
        'always_online' => 'boolean',
        'read_messages' => 'boolean',
        'read_status' => 'boolean',
        'sync_full_history' => 'boolean',
    ];
}
