<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyChoose extends Model
{
    protected $fillable = [

        'small_title',
        'title',
        'main_heading',
        'description',
        'bottom_description',
        'video_image',
        'video_link',
        'button_text',
        'button_link',
        'is_active',

    ];

    public function features()
    {
        return $this->hasMany(WhyChooseFeature::class)
                    ->orderBy('priority','asc');
    }
}