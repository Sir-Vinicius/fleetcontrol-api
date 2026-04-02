<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'plate',
        'brand',
        'model',
        'year',
        'color',
        'fuel_type',
        'status',
        'mileage',
        'chassis',
        'renavam',
    ];

    protected $casts = [
        'year'    => 'integer',
        'mileage' => 'integer',
    ];
}