<?php

// app/Models/TestimonialSource.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialSource extends Model
{
    protected $fillable = [
        'name',
        'sort_order',
        'is_active',
    ];

    public function items()
    {
        return $this->hasMany(TestimonialItem::class)
                    ->orderBy('sort_order');
    }
}
