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

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    /** absolute filesystem path — used when embedding in DomPDF */
    public function getAbsolutePathAttribute(): string
    {
        return Storage::disk('public')->path($this->path);
    }

    protected static function booted(): void
    {
        static::deleting(function (SitrepPhoto $photo) {
            Storage::disk('public')->delete($photo->path);
        });
    }
}
