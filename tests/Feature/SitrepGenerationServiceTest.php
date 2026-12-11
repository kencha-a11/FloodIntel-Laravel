<?php

use App\Models\FieldReport;
use App\Models\ReportField;
use App\Models\ReportType;
use App\Models\Sitrep;
use App\Services\SitrepGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeWaterLevelReportForSitrep(?string $locationName, mixed $waterLevel): FieldReport
{
    $reportType = ReportType::create([
        'name' => 'Water Level Monitoring',
        'slug' => 'water-level-monitoring',
        'description' => 'Record water levels.',
        'is_active' => true,
    ]);

    $field = ReportField::create([
        'report_type_id' => $reportType->id,
        'field_key' => 'water_level_m',
        'label' => 'Observed Water Level',
        'input_type' => 'number',
        'is_required' => true,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $report = FieldReport::create([
        'client_uuid' => (string) Str::uuid(),
        'report_type_id' => $reportType->id,
        'barangay' => 'San Juan',
        'location_name' => $locationName,
        'status' => 'verified',
        'observed_at' => now(),
        'submitted_at' => now(),
    ]);

    $report->values()->create([
        'report_field_id' => $field->id,
        'value' => $waterLevel,
    ]);

    return $report;
}

function sitrepGenerationPeriod(): array
{
    return [
        'subject' => 'Test SITREP',
        'start_at' => now()->subDay()->toDateTimeString(),
        'end_at' => now()->addDay()->toDateTimeString(),
    ];
}

it('stores verified water-level readings without configured thresholds', function (?string $locationName, string $expectedStation) {
    makeWaterLevelReportForSitrep($locationName, '1.85');

    $sitrep = app(SitrepGenerationService::class)->generate(
        sitrepGenerationPeriod()
    );

    $station = $sitrep->stations()->firstOrFail();

    expect($station->station)->toBe($expectedStation)
        ->and($station->water_level)->toBe(1.85)
        ->and($station->alert_level)->toBeNull()
        ->and($station->alarm_level)->toBeNull()
        ->and($station->critical_level)->toBeNull()
        ->and($station->status())->toBe('Not classified');
})->with([
    'named location' => ['Highview, Balucuc', 'Highview, Balucuc'],
    'unnamed location' => ['', 'San Juan'],
]);

it('rejects a water-level reading that is missing or invalid', function (mixed $waterLevel) {
    makeWaterLevelReportForSitrep('Sampaloc', $waterLevel);

    expect(fn () => app(SitrepGenerationService::class)->generate(
        sitrepGenerationPeriod()
    ))->toThrow(
        RuntimeException::class,
        'has a missing or invalid water-level reading'
    );

    expect(Sitrep::count())->toBe(0);
})->with([
    'non-numeric' => ['high'],
    'negative' => ['-1'],
    'empty' => [''],
]);
