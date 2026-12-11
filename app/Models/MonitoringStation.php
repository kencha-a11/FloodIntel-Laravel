<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoringStation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'gauge_zero_elevation_m' => 'float',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function observations(): HasMany
    {
        return $this->hasMany(WaterLevelObservation::class);
    }
}
