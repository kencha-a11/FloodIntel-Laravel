<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectedPopulation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'centers' => 'integer',
        'inside_families' => 'integer',
        'inside_persons' => 'integer',
        'outside_families' => 'integer',
        'outside_persons' => 'integer',
        'households' => 'integer',
        'affected_families' => 'integer',
        'affected_individuals' => 'integer',
        'children_count' => 'integer',
        'senior_citizens_count' => 'integer',
        'pwd_count' => 'integer',
        'bedridden_count' => 'integer',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }

    public function fieldReport()
    {
        return $this->belongsTo(FieldReport::class);
    }
}
