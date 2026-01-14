<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'description',
        'photo',
        'instagram_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
