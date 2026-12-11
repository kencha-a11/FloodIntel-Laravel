<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assistance extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function sitrep()
    {
        return $this->belongsTo(Sitrep::class);
    }
}
