<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sitrep extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'as_of' => 'datetime',
    ];

    // ── Relations ────────────────────────────────────────
    public function floods()
    {
        return $this->hasMany(FloodReport::class);
    }

    public function stations()
    {
        return $this->hasMany(RiverStation::class);
    }

    public function lifelines()
    {
        return $this->hasMany(Lifeline::class);
    }

    public function evacuations()
    {
        return $this->hasMany(Evacuation::class);
    }

    public function populations()
    {
        return $this->hasMany(AffectedPopulation::class);
    }

    public function casualties()
    {
        return $this->hasMany(Casualty::class);
    }

    public function houses()
    {
        return $this->hasMany(DamagedHouse::class);
    }

    public function damageCosts()
    {
        return $this->hasMany(DamageCost::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function assistances()
    {
        return $this->hasMany(Assistance::class);
    }

    public function actions()
    {
        return $this->hasMany(SitrepAction::class)->orderBy('sort_order');
    }

    public function photos()
    {
        return $this->hasMany(SitrepPhoto::class)->orderBy('sort_order');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ── Helpers ──────────────────────────────────────────
    public static function generateReportNo(): string
    {
        $year = now()->year;
        $prefix = "SITREP-{$year}-";

        $last = static::withTrashed()
            ->where('report_no', 'like', "{$prefix}%")
            ->orderByDesc('report_no')
            ->value('report_no');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function damageCostFor(string $category): ?DamageCost
    {
        return $this->damageCosts->firstWhere('category', $category);
    }

    public function fieldReports(): BelongsToMany
    {
        return $this->belongsToMany(
            FieldReport::class,
            'sitrep_field_reports'
        )->withTimestamps();
    }

    public function bdrrmoSitreps(): BelongsToMany
    {
        return $this->belongsToMany(
            BdrrmoSitrep::class,
            'sitrep_bdrrmo_sitreps',
            'sitrep_id',
            'bdrrmo_sitrep_id'
        )->withTimestamps();
    }
}
