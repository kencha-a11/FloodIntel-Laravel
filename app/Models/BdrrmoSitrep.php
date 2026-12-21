<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BdrrmoSitrep extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference',
        'barangay',
        'created_by',
        'report_count',
        'families',
        'worst_level',
        'evacuation_needed',
        'evacuation_status',
        'vulnerable_residents',
        'narrative',
        'status',
        'submitted_at',
        'review_remarks',
        'resubmitted_at',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'evacuation_needed' => 'boolean',
            'submitted_at' => 'datetime',
            'resubmitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function fieldReports(): BelongsToMany
    {
        return $this->belongsToMany(
            FieldReport::class,
            'bdrrmo_sitrep_field_reports',
            'bdrrmo_sitrep_id',
            'field_report_id'
        )->withTimestamps();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function municipalSitreps(): BelongsToMany
    {
        return $this->belongsToMany(
            Sitrep::class,
            'sitrep_bdrrmo_sitreps',
            'bdrrmo_sitrep_id',
            'sitrep_id'
        )->withTimestamps();
    }
}
