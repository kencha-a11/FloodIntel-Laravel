<?php

use App\Models\AffectedPopulation;
use App\Models\DamageCost;
use App\Models\FieldReport;
use App\Models\FloodReport;
use App\Models\Incident;
use App\Models\RiverStation;
use App\Models\Sitrep;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

it('generates sequential report numbers', function () {
    expect(Sitrep::generateReportNo())
        ->toBe('SITREP-'.now()->year.'-001');
});

it('increments the report number when one already exists', function () {
    Sitrep::factory()->create([
        'report_no' => 'SITREP-'.now()->year.'-001',
    ]);

    expect(Sitrep::generateReportNo())
        ->toBe('SITREP-'.now()->year.'-002');
});

it('exposes damage categories', function () {
    expect(DamageCost::CATEGORIES[0])
        ->toBe('Infrastructure (Roads, Bridges, and Other Structure)');

    expect(DamageCost::CATEGORIES)->toHaveCount(10);
});

it('classifies a station as alarm when water level is between alarm and critical', function () {
    $station = new RiverStation([
        'water_level' => 5.2,
        'alert_level' => 4,
        'alarm_level' => 5,
        'critical_level' => 6,
    ]);

    expect($station->status())->toBe('Alarm');
});

it('classifies a station correctly across all thresholds', function () {
    $levels = [
        ['water_level' => 3.0, 'expected' => 'Normal'],
        ['water_level' => 4.5, 'expected' => 'Alert'],
        ['water_level' => 5.5, 'expected' => 'Alarm'],
        ['water_level' => 6.5, 'expected' => 'Critical'],
    ];

    foreach ($levels as $case) {
        $station = new RiverStation([
            'water_level' => $case['water_level'],
            'alert_level' => 4,
            'alarm_level' => 5,
            'critical_level' => 6,
        ]);

        expect($station->status())->toBe($case['expected']);
    }
});

it('reports Not classified when official thresholds are unavailable', function (array $missingThresholds) {
    $station = new RiverStation(array_merge([
        'water_level' => 5.2,
        'alert_level' => 4,
        'alarm_level' => 5,
        'critical_level' => 6,
    ], $missingThresholds));

    expect($station->status())->toBe('Not classified')
        ->and($station->isCritical())->toBeFalse();
})->with([
    'all thresholds missing' => [
        ['alert_level' => null, 'alarm_level' => null, 'critical_level' => null],
    ],
    'alarm level missing' => [
        ['alarm_level' => null],
    ],
]);

it('traces sitrep detail rows back to their source field report', function (string $modelClass) {
    $relationship = (new $modelClass)->fieldReport();

    expect($relationship)->toBeInstanceOf(BelongsTo::class)
        ->and($relationship->getRelated())->toBeInstanceOf(FieldReport::class)
        ->and($relationship->getForeignKeyName())->toBe('field_report_id');
})->with([
    FloodReport::class,
    RiverStation::class,
    AffectedPopulation::class,
    Incident::class,
]);

it('casts affected population vulnerability counts to integers', function () {
    $population = new AffectedPopulation([
        'children_count' => '12',
        'senior_citizens_count' => '7',
        'pwd_count' => '3',
        'bedridden_count' => '2',
    ]);

    expect($population->children_count)->toBeInt()->toBe(12)
        ->and($population->senior_citizens_count)->toBeInt()->toBe(7)
        ->and($population->pwd_count)->toBeInt()->toBe(3)
        ->and($population->bedridden_count)->toBeInt()->toBe(2);
});
