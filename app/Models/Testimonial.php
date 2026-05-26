<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [

        'name',
        'image',
        'message',
        'priority',
        'is_active',

    ];
}