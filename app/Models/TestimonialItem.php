<?php

// app/Models/TestimonialItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialItem extends Model
{
    protected $fillable = [
        'testimonial_source_id',
        'image',
        'sort_order',
        'is_active',
    ];

    public function source()
    {
        return $this->belongsTo(TestimonialSource::class);
    }
}


