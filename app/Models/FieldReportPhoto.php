<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\AwsS3V3Adapter;
use Illuminate\Filesystem\FilesystemAdapter;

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

    /**
     * Generate the appropriate URL for this photograph.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        $disk = $this->disk ?: 'public';

        if (!Storage::disk($disk)->exists($this->file_path)) {
            return null;
        }

        if ($disk === 'supabase') {
            return Storage::disk($disk)->temporaryUrl(
                $this->file_path,
                now()->addMinutes(30)
            );
        }

        return Storage::disk($disk)->url($this->file_path);
    }
}
