<?php

use App\Models\User;
use App\Models\WeatherObservation;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create([
        'role' => 'field_reporter',
        'is_active' => true,
    ]));
});

function weatherObservation(array $attributes = []): WeatherObservation
{
    return WeatherObservation::create(array_merge([
        'observed_at' => Carbon::parse('2025-12-31 23:00:00', 'Asia/Manila')->utc(),
        'rainfall_mm' => 1.25,
        'relative_humidity_percent' => 80,
        'temperature_celsius' => 27.5,
        'latitude' => 14.938489,
        'longitude' => 120.81156,
        'source' => 'open-meteo',
    ], $attributes));
}

it('defaults to the thirty days ending on the latest imported observation', function () {
    $this->travelTo('2026-11-24 12:00:00');

    weatherObservation([
        'observed_at' => Carbon::parse('2025-11-30 12:00:00', 'Asia/Manila')->utc(),
    ]);

    weatherObservation([
        'observed_at' => Carbon::parse('2025-12-02 12:00:00', 'Asia/Manila')->utc(),
        'rainfall_mm' => 2.5,
    ]);

    $latest = weatherObservation([
        'observed_at' => Carbon::parse('2025-12-31 23:00:00', 'Asia/Manila')->utc(),
        'rainfall_mm' => 1.5,
    ]);

    $response = $this->get(route('weather-history.index'))
        ->assertOk();

    $startDate = $response->viewData('startDate');
    $endDate = $response->viewData('endDate');
    $statistics = $response->viewData('statistics');
    $latestObservation = $response->viewData('latestObservation');

    expect($startDate)->toBe('2025-12-02')
        ->and($endDate)->toBe('2025-12-31')
        ->and((int) $statistics->total_observations)->toBe(2)
        ->and($latestObservation->id)->toBe($latest->id);
});

it('uses the requested date range when provided', function () {
    $this->travelTo('2026-11-24 12:00:00');

    weatherObservation([
        'observed_at' => Carbon::parse('2025-11-15 09:00:00', 'Asia/Manila')->utc(),
    ]);

    $latest = weatherObservation();

    $response = $this->get(route('weather-history.index', [
        'start_date' => '2025-11-01',
        'end_date' => '2025-11-30',
    ]))->assertOk();

    $statistics = $response->viewData('statistics');
    $latestObservation = $response->viewData('latestObservation');

    expect($response->viewData('startDate'))->toBe('2025-11-01')
        ->and($response->viewData('endDate'))->toBe('2025-11-30')
        ->and((int) $statistics->total_observations)->toBe(1)
        ->and($latestObservation->id)->toBe($latest->id);
});
