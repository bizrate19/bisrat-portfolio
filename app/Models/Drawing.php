<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drawing extends Model
{
    // This 'fillable' list is like a permission slip for your data
    protected $fillable = ['title', 'image', 'category', 'description'];
}
