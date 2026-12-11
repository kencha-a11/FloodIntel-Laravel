<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FieldReportPhoto extends Model
{
    protected $fillable = [
        'field_report_id',
        'disk',
        'file_path',
        'original_filename',
        'mime_type',
        'file_size',
        'latitude',
        'longitude',
        'captured_at',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'captured_at' => 'datetime',
            'is_primary' => 'boolean',
        ];
    }

    public function fieldReport(): BelongsTo
    {
        return $this->belongsTo(FieldReport::class);
    }
}