<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportFieldValue extends Model
{
    protected $fillable = [
        'field_report_id',
        'report_field_id',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public function fieldReport(): BelongsTo
    {
        return $this->belongsTo(FieldReport::class);
    }

    public function reportField(): BelongsTo
    {
        return $this->belongsTo(ReportField::class);
    }

    /**
     * Alias used by the field-report views.
     */
    public function field(): BelongsTo
    {
        return $this->reportField();
    }
}
