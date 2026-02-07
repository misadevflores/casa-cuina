<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomLink extends Model
{
    use HasFactory;

    protected $table = 'custom_links_casa_cuina';

    protected $fillable = [
        'title',
        'icon',
        'url',
        'is_active',
        'order',
        'type',
        'variant',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'type' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}
