<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'psgc_code',
        'province',
        'municipality',
        'barangay',
        'is_active',
        'base_elevation_m', // <-- Add this
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getFullAddressAttribute(): string
    {
        return "{$this->barangay}, {$this->municipality}, {$this->province}, Philippines";
    }
}
