<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutUsValue extends Model{
    protected $fillable=[
        'title',
        'description',
        'image',
        'about_us_id'
    ];

    public function aboutUs(){
        return $this->belongsTo(aboutUs::class);
    }
}
