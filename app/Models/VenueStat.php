<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VenueStat extends Model
{
    protected $fillable = [
        'total_area',
        'vehicle_parking',
        'star_chefs',
    ];
}
