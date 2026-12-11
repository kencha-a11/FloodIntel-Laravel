<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lifeline extends Model
{
    use HasFactory;

    protected $guarded = [];

    public const CATEGORIES = ['road', 'power', 'comms', 'water'];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
