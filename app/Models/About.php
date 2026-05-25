<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [

        'small_title',
        'title',
        'description',
        'image',
        'experience_year',
        'button_link',
        'button_text',
        'is_active',

    ];
}