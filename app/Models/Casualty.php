<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Casualty extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'age' => 'integer',
    ];

    public const GENDERS = ['Male', 'Female', 'Other'];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }
}
