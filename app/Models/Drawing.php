<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drawing extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'price',
        'images', // Added to fillable
        'created_date'
    ];

    // This converts the JSON database column into a PHP array automatically
    protected $casts = [
        'images' => 'array',
        'created_date' => 'datetime',
    ];
}
