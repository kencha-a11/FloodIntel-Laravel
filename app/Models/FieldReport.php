<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FieldReport extends Model
{
    protected $fillable = [
        'client_uuid',
        'report_type_id',
        'reporter_id',
        'barangay',
        'location_name',
        'location_description',
        'latitude',
        'longitude',
        'gps_accuracy_m',
        'water_depth_m',
        'alert_level',
        'affected_families',
        'affected_individuals',
        'water_condition',
        'remarks',
        'status',
        'observed_at',
        'submitted_at',
        'is_offline_submission',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'gps_accuracy_m' => 'decimal:2',
            'water_depth_m' => 'decimal:3',
            'observed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'is_offline_submission' => 'boolean',
        ];
    }

    public function reportType(): BelongsTo
    {
        return $this->belongsTo(ReportType::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(ReportFieldValue::class);
    }

    public function fieldValues(): HasMany
    {
        return $this->values();
    }

    public function photos(): HasMany
    {
        return $this->hasMany(FieldReportPhoto::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(FieldReportReview::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(FieldReportUpdate::class);
    }

    public function sitreps(): BelongsToMany
    {
        return $this->belongsToMany(
            Sitrep::class,
            'sitrep_field_reports'
        )->withTimestamps();
    }
}
