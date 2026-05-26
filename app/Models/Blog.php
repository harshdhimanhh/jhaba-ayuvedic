<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [

        'category',
        'title',
        'slug',
        'image',
        'short_description',
        'description',
        'blog_date',
        'priority',
        'is_active',

    ];
}