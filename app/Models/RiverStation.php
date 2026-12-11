<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiverStation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'water_level' => 'float',
        'alert_level' => 'float',
        'alarm_level' => 'float',
        'critical_level' => 'float',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }

    public function fieldReport()
    {
        return $this->belongsTo(FieldReport::class);
    }

    /**
     * A station is only classified when all official
     * numeric thresholds are available.
     */
    public function hasThresholds(): bool
    {
        return $this->alert_level !== null
            && $this->alarm_level !== null
            && $this->critical_level !== null;
    }

    public function isCritical(): bool
    {
        return $this->hasThresholds()
            && $this->water_level >= $this->critical_level;
    }

    public function status(): string
    {
        if (! $this->hasThresholds()) {
            return 'Not classified';
        }

        return match (true) {
            $this->water_level >= $this->critical_level => 'Critical',
            $this->water_level >= $this->alarm_level => 'Alarm',
            $this->water_level >= $this->alert_level => 'Alert',
            default => 'Normal',
        };
    }
}
