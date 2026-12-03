<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'default_price',
        'duration_minutes',
        'is_active',
    ];
}
