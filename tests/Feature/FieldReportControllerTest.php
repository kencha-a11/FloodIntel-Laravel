<?php

use App\Models\FieldReport;
use App\Models\Location;
use App\Models\ReportType;
use App\Models\User;
use Database\Seeders\ReportFieldSeeder;
use Database\Seeders\ReportTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ReportTypeSeeder::class);
    $this->seed(ReportFieldSeeder::class);

    Location::create([
        'psgc_code' => '0306012000',
        'province' => 'Pampanga',
        'municipality' => 'Apalit',
        'barangay' => 'San Juan',
        'is_active' => true,
    ]);
});

function reportTypePayload(ReportType $reportType): array
{
    return [
        'client_uuid' => (string) Str::uuid(),
        'report_type_id' => $reportType->id,
        'barangay' => 'San Juan',
        'latitude' => 15.0,
        'longitude' => 120.0,
        'gps_accuracy_m' => 12.5,
        'observed_at' => now()->toDateTimeString(),
        'field_values' => [
            'water_level_m' => '1.5',
            'alert_level' => 'Level 1 Alert',
            'water_condition' => 'Rising',
        ],
    ];
}

it('lists the active field report types', function () {
    $response = $this->get(route('field-reports.index'));

    $response->assertOk()->assertSee('Water Level Monitoring');
});

it('renders the form for a report type', function () {
    $reportType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();

    $this->get(route('field-reports.create', $reportType))
        ->assertOk()
        ->assertSee('Observed Water Level')
        ->assertSee('id="gps_accuracy_m"', false)
        ->assertSee('position.coords.accuracy');
});

it('stores a field report with its dynamic values', function () {
    $this->actingAs(User::factory()->create());

    $reportType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();

    $this->post(route('field-reports.store'), reportTypePayload($reportType))
        ->assertRedirectContains('/field-reports/');

    $report = FieldReport::firstOrFail();

    expect($report->values)->toHaveCount(3);

    $this->assertDatabaseHas('field_reports', [
        'id' => $report->id,
        'report_type_id' => $reportType->id,
        'barangay' => 'San Juan',
        'gps_accuracy_m' => 12.5,
        'status' => 'pending',
    ]);

    $this->assertDatabaseHas('report_field_values', [
        'field_report_id' => $report->id,
        'value' => json_encode('Rising'),
    ]);
});

it('renders the submitted dynamic values on the report page', function () {
    $this->actingAs(User::factory()->create());

    $reportType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();

    $this->post(route('field-reports.store'), reportTypePayload($reportType));

    $report = FieldReport::firstOrFail();

    $this->get(route('field-reports.show', $report))
        ->assertOk()
        ->assertSee('Observed Water Level')
        ->assertSee('1.5')
        ->assertSee('Rising');
});

it('rejects a non-numeric GPS accuracy value', function () {
    $this->actingAs(User::factory()->create());

    $reportType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();
    $payload = reportTypePayload($reportType);
    $payload['gps_accuracy_m'] = 'not-a-number';

    $this->post(route('field-reports.store'), $payload)
        ->assertSessionHasErrors([
            'gps_accuracy_m' => 'The gps accuracy m field must be a number.',
        ]);

    expect(FieldReport::count())->toBe(0);
});
