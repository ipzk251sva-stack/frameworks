<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'code',
        'capital',
        'population',
    ];

    protected $casts = [
        'population' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
