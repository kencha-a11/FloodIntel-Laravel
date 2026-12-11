<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherObservation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'observed_at' => 'datetime',
        'rainfall_mm' => 'float',
        'relative_humidity_percent' => 'float',
        'temperature_celsius' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
    ];
}
