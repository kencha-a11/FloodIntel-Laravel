<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamagedHouse extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'partially_damaged' => 'integer',
        'totally_damaged' => 'integer',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }

    public function getTotalAttribute(): int
    {
        return $this->partially_damaged + $this->totally_damaged;
    }
}
