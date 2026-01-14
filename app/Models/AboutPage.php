<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_background',
        'hero_images',
        'is_active',
    ];

    protected $casts = [
        'hero_images' => 'array',
        'is_active' => 'boolean',
    ];
}
