<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SitrepPhoto extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }

    /**
     * Generate a URL using the disk recorded for this photo.
     * Supabase files are private, so use temporary signed URLs.
     */
    public function getUrlAttribute(): string
    {
        $disk = $this->disk ?: 'public';
        $storage = Storage::disk($disk);

        if ($disk === 'supabase') {
            return $storage->temporaryUrl(
                $this->path,
                now()->addMinutes(30)
            );
        }

        return $storage->url($this->path);
    }

    /**
     * Return the photo as a Base64 data URI for PDF/DOC rendering.
     */
    public function getDataUriAttribute(): ?string
    {
        $disk = $this->disk ?: 'public';
        $storage = Storage::disk($disk);

        if (!$storage->exists($this->path)) {
            return null;
        }

        $contents = $storage->get($this->path);
        $mimeType = $storage->mimeType($this->path) ?: 'image/jpeg';

        return 'data:' . $mimeType . ';base64,' . base64_encode($contents);
    }
}