<?php

use App\Models\FieldReport;
use App\Models\ReportType;
use Database\Seeders\ReportTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ReportTypeSeeder::class);
});

function commandCenterFieldReport(): FieldReport
{
    $reportType = ReportType::where('slug', 'water-level-monitoring')->firstOrFail();

    return FieldReport::create([
        'client_uuid' => (string) Str::uuid(),
        'report_type_id' => $reportType->id,
        'barangay' => 'San Juan',
        'status' => 'verified',
        'observed_at' => now(),
        'submitted_at' => now(),
    ]);
}

it('renders a report whose latest update metadata is already an array', function () {
    $fieldReport = commandCenterFieldReport();

    $fieldReport->updates()->create([
        'update_type' => 'situation_update',
        'metadata' => [
            'source' => 'command_center',
            'flood_intel' => [
                'water_level_m' => 2.4,
            ],
        ],
    ]);

    $response = $this->get(route('command-center.show', $fieldReport));

    $response->assertOk()
        ->assertViewIs('command-center.show')
        ->assertViewHas('floodIntel', [
            'water_level_m' => 2.4,
        ]);
});

it('renders legacy or malformed update metadata safely', function (?string $rawMetadata, ?array $expectedFloodIntel) {
    $fieldReport = commandCenterFieldReport();

    DB::table('field_report_updates')->insert([
        'field_report_id' => $fieldReport->id,
        'update_type' => 'situation_update',
        'metadata' => $rawMetadata,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->get(route('command-center.show', $fieldReport));

    $response->assertOk()
        ->assertViewIs('command-center.show')
        ->assertViewHas('floodIntel', $expectedFloodIntel);
})->with([
    'legacy JSON string' => [
        json_encode(json_encode([
            'flood_intel' => [
                'water_level_m' => 1.8,
            ],
        ])),
        [
            'water_level_m' => 1.8,
        ],
    ],
    'malformed JSON string' => [json_encode('not-json'), null],
    'null metadata' => [null, null],
]);

it('renders a report without updates', function () {
    $fieldReport = commandCenterFieldReport();

    $response = $this->get(route('command-center.show', $fieldReport));

    $response->assertOk()
        ->assertViewIs('command-center.show')
        ->assertViewHas('floodIntel', null);
});
