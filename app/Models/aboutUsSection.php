<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutUsSection extends Model
{
    protected $fillable = [
        'video_path',
        'video_cover',
        'title',
        'main_title',
        'description',
        'buttonText',
        'buttonLink',
    ];
}
