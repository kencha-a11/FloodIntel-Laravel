<?php

namespace Database\Factories;

use App\Models\Sitrep;
use Illuminate\Database\Eloquent\Factories\Factory;

class SitrepFactory extends Factory
{
    protected $model = Sitrep::class;

    public function definition(): array
    {
        return [
            'report_no' => 'SITREP-' . now()->year . '-' . str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'subject' => 'Situational Report Re: TS "JUAN" / Effects of Southwest Monsoon',
            'as_of' => now(),
            'addressee' => 'CHAIRPERSON, MDRRMC',
            'thru' => 'GLENN J. DANTING',
            'from_name' => 'CESAR M. CARLOS',
            'from_title' => 'Municipal DRRM Officer',
            'weather_condition' => 'Cloudy skies with scattered rainshowers.',
            'weather_source' => 'DOST PAG-ASA',
            'status' => 'draft',
        ];
    }
}
