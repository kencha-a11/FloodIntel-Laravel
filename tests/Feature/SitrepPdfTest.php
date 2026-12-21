<?php

use App\Models\Sitrep;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create([
        'role' => 'mdrrmo_officer',
        'is_active' => true,
    ]));
});

it('renders the original monitoring station columns in the SITREP preview', function () {
    $sitrep = Sitrep::factory()->create();

    $sitrep->stations()->create([
        'station' => 'Highview, Balucuc',
        'water_level' => 1.85,
        'alert_level' => null,
        'alarm_level' => null,
        'critical_level' => null,
    ]);

    $sitrep->stations()->create([
        'station' => 'Sampaloc',
        'water_level' => 2.1,
        'alert_level' => 4,
        'alarm_level' => 5,
        'critical_level' => 6,
    ]);

    $this->get(route('sitreps.preview', $sitrep))
        ->assertOk()
        ->assertSee('Station')
        ->assertSee('Alert')
        ->assertSee('Alarm')
        ->assertSee('Critical')
        ->assertSee('N/A')
        ->assertSee('1.85 m')
        ->assertSee('4.00 m')
        ->assertSee('5.00 m')
        ->assertSee('6.00 m')
        ->assertDontSee('Classification');
});
