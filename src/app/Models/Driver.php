<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'cpf',
        'cnh_number',
        'cnh_category',
        'cnh_expiry',
        'birthdate',
        'phone',
        'email',
        'status',
    ];

    protected $casts = [
        'cnh_expiry' => 'date',
        'birthdate'  => 'date',
    ];
}