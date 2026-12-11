<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportTypeSeeder extends Seeder
{
    public function run(): void
    {
        $reportTypes = [
            [
                'name' => 'Water Level Monitoring',
                'slug' => 'water-level-monitoring',
                'description' => 'Record water levels, alert levels, and observed river conditions.',
            ],
            [
                'name' => 'Flood Incident',
                'slug' => 'flood-incident',
                'description' => 'Report flooding, localized ponding, and affected areas.',
            ],
            [
                'name' => 'Evacuation and Rescue',
                'slug' => 'evacuation-rescue',
                'description' => 'Report evacuation needs, rescue requests, and accessibility conditions.',
            ],
            [
                'name' => 'Affected Population Assessment',
                'slug' => 'affected-population',
                'description' => 'Record estimated affected families, individuals, and vulnerable residents.',
            ],
        ];

        foreach ($reportTypes as $type) {
            DB::table('report_types')->updateOrInsert(
                ['slug' => $type['slug']],
                [
                    'name' => $type['name'],
                    'description' => $type['description'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
