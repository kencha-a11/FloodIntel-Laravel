<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'barangay',
    'phone',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function sitreps()
    {
        return $this->hasMany(Sitrep::class, 'created_by');
    }

    public function fieldReports(): HasMany
    {
        return $this->hasMany(FieldReport::class, 'reporter_id');
    }

    public function reviewedReports(): HasMany
    {
        return $this->hasMany(FieldReportReview::class, 'reviewer_id');
    }

    public function reportUpdates(): HasMany
    {
        return $this->hasMany(FieldReportUpdate::class, 'updated_by');
    }

    public function bdrrmoReviews(): HasMany
    {
        return $this->hasMany(BdrrmoReportReview::class, 'reviewer_id');
    }

    public function bdrrmoSitreps(): HasMany
    {
        return $this->hasMany(BdrrmoSitrep::class, 'created_by');
    }

    public function isBdrrmoOfficer(): bool
    {
        return $this->role === 'bdrrmo_officer';
    }

    public function isMdrrmoOfficer(): bool
    {
        return $this->role === 'mdrrmo_officer';
    }

    public function isFieldReporter(): bool
    {
        return $this->role === 'field_reporter';
    }
}
