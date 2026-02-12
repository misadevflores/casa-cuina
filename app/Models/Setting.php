<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'address',
        'start_time',
        'end_time',
        'days_open',
        'whatsapp_notify',
        'whatsapp_enabled',
        'whatsapp_message',
        'logo',
        'favicon',
        'background_form',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'google_maps_api_key',
        'latitude',
        'longitude',
        'tax_percentage',
        'qr_code',
        'qr_expiration_date',
        'api_url',
        'api_token',
        'instance_name',
        'message_reserva_cliente',
        'message_evento_cliente',
        'message_brunch_cliente',
        'precio_adulto',
        'precio_nino',
    ];
}
