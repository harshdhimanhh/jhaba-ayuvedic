<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyChooseFeature extends Model
{
    protected $fillable = [

        'why_choose_id',
        'title',
        'description',
        'icon',
        'priority',
        'is_active',

    ];

    public function whyChoose()
    {
        return $this->belongsTo(WhyChoose::class);
    }
}