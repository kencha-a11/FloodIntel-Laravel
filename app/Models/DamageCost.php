<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DamageCost extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public const CATEGORIES = [
        'Infrastructure (Roads, Bridges, and Other Structure)',
        'School Facilities',
        'Health Facilities',
        'Agriculture',
        'Crops',
        'Livestock',
        'HVCC',
        'Fisheries',
        'Other Agricultural Facilities / Equipment',
        'Other Properties (Private Properties)',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }
}
