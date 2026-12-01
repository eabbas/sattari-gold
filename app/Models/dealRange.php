<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dealRange extends Model
{
    protected $fillable = [
        'buyIsActive',
        'sellIsActive',
        'minBuyAmount',
        'maxBuyAmount',
        'minSellAmount',
        'maxSellAmount',
    ];
}
