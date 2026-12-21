<?php

use App\Models\BdrrmoSitrep;
use App\Models\FieldReport;
use App\Models\ReportField;
use App\Models\ReportType;
use App\Models\Sitrep;
use App\Services\Sitrep\SitrepGenerationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

function makeWaterLevelReportForSitrep(
    ?string $locationName,
    mixed $waterLevel
): BdrrmoSitrep {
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

    // Create an approved barangay SitRep.
    $bdrrmoSitrep = BdrrmoSitrep::create([
        'reference' => 'TEST-'.Str::uuid(),
        'barangay' => 'San Juan',
        'report_count' => 1,
        'narrative' => 'Test barangay situational report.',
        'status' => 'approved',
        'submitted_at' => now(),
    ]);

    // Attach the field report to the approved BDRRMO SitRep.
    $bdrrmoSitrep->fieldReports()->attach($report->id);

    return $bdrrmoSitrep;
}

function sitrepGenerationPeriod(int $bdrrmoSitrepId): array
{
    return [
        'subject' => 'Test SITREP',
        'start_at' => now()->subDay()->toDateTimeString(),
        'end_at' => now()->addDay()->toDateTimeString(),
        'bdrrmo_sitrep_ids' => [$bdrrmoSitrepId],
    ];
}

it('stores verified water-level readings without configured thresholds', function (?string $locationName, string $expectedStation) {
    $bdrrmoSitrep = makeWaterLevelReportForSitrep(
        $locationName,
        '1.85'
    );

    $sitrep = app(SitrepGenerationService::class)->generate(
        sitrepGenerationPeriod($bdrrmoSitrep->id)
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

it('rejects a water-level reading that is missing or invalid', function (
    mixed $waterLevel,
    string $expectedMessage
) {
    $bdrrmoSitrep = makeWaterLevelReportForSitrep(
        'Sampaloc',
        $waterLevel
    );

    expect(fn () => app(SitrepGenerationService::class)->generate(
        sitrepGenerationPeriod($bdrrmoSitrep->id)
    ))->toThrow(
        RuntimeException::class,
        $expectedMessage
    );

    expect(Sitrep::count())->toBe(0);
})->with([
    'non-numeric' => [
        'high',
        "Field 'water_level_m' has an invalid value",
    ],
    'negative' => [
        '-1',
        "Field 'water_level_m' has an invalid value",
    ],
    'empty' => [
        '',
        "Field 'water_level_m' is missing",
    ],
]);
