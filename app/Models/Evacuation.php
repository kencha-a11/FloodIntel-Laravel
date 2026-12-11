<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evacuation extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'evacuation_date' => 'date',
        'no_barangays' => 'integer',
        'families' => 'integer',
        'persons' => 'integer',
        'centers' => 'integer',
    ];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }
}
