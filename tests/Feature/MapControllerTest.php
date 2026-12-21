<?php

use App\Models\FieldReport;
use App\Models\ReportField;
use App\Models\ReportType;
use App\Models\User;
use Database\Seeders\ReportFieldSeeder;
use Database\Seeders\ReportTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ReportTypeSeeder::class);
    $this->seed(ReportFieldSeeder::class);

    $this->actingAs(User::factory()->create([
        'role' => 'field_reporter',
        'is_active' => true,
    ]));
});

function verifiedMapFieldReport(ReportType $reportType, array $attributes = []): FieldReport
{
    return FieldReport::create(array_merge([
        'client_uuid' => (string) Str::uuid(),
        'report_type_id' => $reportType->id,
        'barangay' => 'San Juan',
        'status' => 'verified',
        'latitude' => 14.963,
        'longitude' => 120.767,
        'observed_at' => now(),
        'submitted_at' => now(),
    ], $attributes));
}

function addDepthValue(FieldReport $report, string $depth): void
{
    $depthField = ReportField::where('field_key', 'flood_depth_m')->firstOrFail();

    $report->values()->create([
        'report_field_id' => $depthField->id,
        'value' => $depth,
    ]);
}

it('supplies the observed depth from the flood depth report field to the map', function () {
    $reportType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($reportType);

    addDepthValue($report, '0.45');

    $fieldReports = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('fieldReports');

    expect($fieldReports->firstWhere('id', $report->id)['water_depth_m'])->toBe(0.45);
});

it('falls back to the report column when no dynamic flood depth value exists', function () {
    $reportType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($reportType, [
        'water_depth_m' => 0.75,
    ]);

    $fieldReports = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('fieldReports');

    expect($fieldReports->firstWhere('id', $report->id)['water_depth_m'])->toBe(0.75);
});

it('summarizes verified flood incidents by normalized barangay name', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();
    $waterLevelType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();

    $olderReport = verifiedMapFieldReport($incidentType, [
        'barangay' => 'SAN JUAN',
        'observed_at' => now()->subDay(),
    ]);

    addDepthValue($olderReport, '2.00');

    $newerReport = verifiedMapFieldReport($incidentType, [
        'barangay' => ' san juan ',
        'observed_at' => now(),
    ]);

    addDepthValue($newerReport, '0.40');

    verifiedMapFieldReport($waterLevelType, [
        'barangay' => 'San Juan',
        'water_depth_m' => 2.50,
    ]);

    $summaries = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries');

    $summary = $summaries['san juan'];

    expect($summary['verified_report_count'])->toBe(2)
        ->and($summary['latest_observed_depth_m'])->toBe(0.4);

    expect($summary['maximum_observed_depth_m'])->toBe(2.0);

    expect($summary['last_observed_at'])->not->toBeNull();
});

it('only exposes verified flood incidents with coordinates and GPS accuracy', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();
    $waterLevelType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();
    $evacuationType = ReportType::where('slug', 'evacuation-rescue')->firstOrFail();

    $visibleReport = verifiedMapFieldReport($incidentType, [
        'gps_accuracy_m' => 8.75,
    ]);

    verifiedMapFieldReport($incidentType, [
        'status' => 'pending',
        'gps_accuracy_m' => 3,
    ]);

    verifiedMapFieldReport($incidentType, [
        'status' => 'rejected',
    ]);

    verifiedMapFieldReport($evacuationType);

    verifiedMapFieldReport($waterLevelType);

    verifiedMapFieldReport($incidentType, [
        'latitude' => null,
        'longitude' => null,
    ]);

    $fieldReports = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('fieldReports');

    expect($fieldReports)->toHaveCount(1)
        ->and($fieldReports->first()['id'])->toBe($visibleReport->id)
        ->and($fieldReports->first()['gps_accuracy_m'])->toBe(8.75);
});

it('limits markers and summaries to verified flood incidents observed in the last 24 hours', function () {
    $this->travelTo('2026-11-24 12:00:00', function () {
        $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

        $inWindow = verifiedMapFieldReport($incidentType, [
            'observed_at' => now()->subMinutes(30),
        ]);

        $atBoundary = verifiedMapFieldReport($incidentType, [
            'observed_at' => now()->subHours(24),
        ]);

        $older = verifiedMapFieldReport($incidentType, [
            'observed_at' => now()->subHours(24)->subMinute(),
        ]);

        $future = verifiedMapFieldReport($incidentType, [
            'observed_at' => now()->addMinute(),
        ]);

        $response = $this->get(route('map.index'))->assertOk();

        $fieldReports = $response->viewData('fieldReports');
        $summaries = $response->viewData('barangaySummaries');

        expect($fieldReports)->toHaveCount(2)
            ->and($fieldReports->pluck('id')->all())
            ->toContain($inWindow->id)
            ->toContain($atBoundary->id)
            ->not->toContain($older->id)
            ->not->toContain($future->id);

        expect($summaries['san juan']['verified_report_count'])->toBe(2);
    });
});

it('assigns the expected condition for each observed depth category', function (float $depth, string $key, string $label, string $color, string $fillColor) {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($incidentType);

    addDepthValue($report, (string) $depth);

    $summary = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries')['san juan'];

    expect($summary['condition'])->toMatchArray([
        'key' => $key,
        'label' => $label,
        'color' => $color,
        'fill_color' => $fillColor,
    ]);
})->with([
    'shallow depth' => [
        0.10,
        'shallow_flooding',
        'Shallow Flooding',
        '#facc15',
        '#fef9c3',
    ],
    'shallow upper boundary' => [
        0.30,
        'shallow_flooding',
        'Shallow Flooding',
        '#facc15',
        '#fef9c3',
    ],
    'moderate depth' => [
        0.31,
        'moderate_flooding',
        'Moderate Flooding',
        '#f97316',
        '#ffedd5',
    ],
    'moderate upper boundary' => [
        0.60,
        'moderate_flooding',
        'Moderate Flooding',
        '#f97316',
        '#ffedd5',
    ],
    'deep depth' => [
        0.61,
        'deep_flooding',
        'Deep Flooding',
        '#ef4444',
        '#fee2e2',
    ],
    'deep upper boundary' => [
        1.00,
        'deep_flooding',
        'Deep Flooding',
        '#ef4444',
        '#fee2e2',
    ],
    'very deep depth' => [
        1.01,
        'very_deep_flooding',
        'Very Deep Flooding',
        '#991b1b',
        '#fecaca',
    ],
]);

it('distinguishes a zero-depth observation from missing depth data', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($incidentType);

    addDepthValue($report, '0');

    $summary = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries')['san juan'];

    expect($summary['latest_observed_depth_m'])->toBe(0.0)
        ->and($summary['maximum_observed_depth_m'])->toBe(0.0)
        ->and($summary['condition'])->toMatchArray([
            'key' => 'no_standing_floodwater',
            'label' => 'No Standing Floodwater',
            'color' => '#9ca3af',
            'fill_color' => '#d1d5db',
        ]);
});

it('marks a barangay as no depth recorded when observations have no depth values', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    verifiedMapFieldReport($incidentType);

    $summary = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries')['san juan'];

    expect($summary['latest_observed_depth_m'])->toBeNull()
        ->and($summary['maximum_observed_depth_m'])->toBeNull()
        ->and($summary['condition'])->toMatchArray([
            'key' => 'no_depth_recorded',
            'label' => 'No Depth Recorded',
            'color' => '#9c27b0',
            'fill_color' => '#f3e8ff',
        ]);
});

it('omits barangays without qualifying reports from the condition summaries', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    verifiedMapFieldReport($incidentType, [
        'barangay' => 'Balucuc',
        'status' => 'pending',
    ]);

    verifiedMapFieldReport($incidentType, [
        'barangay' => 'Balucuc',
        'observed_at' => now()->subHours(25),
    ]);

    $summaries = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries');

    expect(array_key_exists('balucuc', $summaries))->toBeFalse();
});

it('normalizes report barangay suffixes when matching flood zone names', function () {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    verifiedMapFieldReport($incidentType, [
        'barangay' => 'San Juan (Pob.)',
    ]);

    $summaries = $this->get(route('map.index'))
        ->assertOk()
        ->viewData('barangaySummaries');

    expect(array_key_exists('san juan', $summaries))->toBeTrue()
        ->and(array_key_exists('san juan (pob.)', $summaries))->toBeFalse();
});

it('excludes reports without valid mapped coordinates from barangay conditions', function (array $attributes) {
    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($incidentType, array_merge([
        'barangay' => 'Balucuc',
    ], $attributes));

    addDepthValue($report, '2.00');

    $response = $this->get(route('map.index'))
        ->assertOk();

    $summaries = $response->viewData('barangaySummaries');
    $fieldReports = $response->viewData('fieldReports');

    expect(array_key_exists('balucuc', $summaries))->toBeFalse()
        ->and($fieldReports)->toHaveCount(0);
})->with([
    'missing latitude' => [['latitude' => null]],
    'missing longitude' => [['longitude' => null]],
    'latitude outside the DEM' => [['latitude' => 14.99]],
    'longitude outside the DEM' => [['longitude' => 120.90]],
]);

it('serves current observations and summaries as uncached json', function () {
    $this->freezeTime();

    $incidentType = ReportType::where('slug', 'flood-situation-report')->firstOrFail();

    $report = verifiedMapFieldReport($incidentType, [
        'gps_accuracy_m' => 12.5,
    ]);

    addDepthValue($report, '0.75');

    $response = $this->get(route('map.data'))
        ->assertOk()
        ->assertHeaderContains('Cache-Control', 'no-store');

    $data = $response->json();

    expect($data['fieldReports'])->toHaveCount(1)
        ->and($data['fieldReports'][0]['id'])->toBe($report->id)
        ->and($data['fieldReports'][0]['gps_accuracy_m'])->toBe(12.5)
        ->and($data['lastUpdatedAt'])->toBe(now()->toIso8601String());

    expect($data['barangaySummaries']['san juan']['condition']['key'])
        ->toBe('deep_flooding');
});

