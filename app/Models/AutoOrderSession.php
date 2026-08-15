<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutoOrderSession extends Model
{
     protected $fillable = [
        'session_id',
        'name',
        'phone',
        'address',
        'products'
    ];

    protected $casts = [
        'products' => 'array'
    ];
}
