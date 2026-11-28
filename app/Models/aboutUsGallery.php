<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutUsGallery extends Model{
    protected $fillable=[
        'image',
        'flag',
        'about_us_id'
    ];

    public function aboutUs(){
        return $this->belongsTo(aboutUs::class);
    }
}
