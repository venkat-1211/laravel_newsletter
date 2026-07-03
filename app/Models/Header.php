<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    use HasFactory;

    protected $fillable = [
        'layout_id',
        'text_position',
        'text_value',
        'logo_position',
        'logo_name',
        'styles',
    ];

    // Cast JSON and JSONB fields
    protected $casts = [
        'styles' => 'array',
    ];
}
