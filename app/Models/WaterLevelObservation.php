<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaterLevelObservation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'observed_at' => 'datetime',
        'water_level_m' => 'float',
        'metadata' => 'array',
    ];

    public function monitoringStation(): BelongsTo
    {
        return $this->belongsTo(MonitoringStation::class);
    }
}
