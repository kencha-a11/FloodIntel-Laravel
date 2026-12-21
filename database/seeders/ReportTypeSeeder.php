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
                'name' => 'Flood Situation Report',
                'slug' => 'flood-situation-report',
                'description' => 'Report flood conditions, affected areas, water depth, accessibility, and immediate evacuation concerns.',
            ],
            [
                'name' => 'Pampanga River Monitoring Report',
                // Preserve this slug for compatibility with the existing mapper.
                'slug' => 'water-level-monitoring',
                'description' => 'Monitor Pampanga River water levels, alert levels, water conditions, and river observations.',
            ],
            [
                'name' => 'Lifelines Status Report',
                'slug' => 'lifelines-status',
                'description' => 'Report interruptions and restoration status of power, water supply, and communications services.',
            ],
            [
                'name' => 'Evacuation and Rescue Report',
                'slug' => 'evacuation-rescue',
                'description' => 'Report evacuation operations, evacuation center population, rescue requirements, and accessibility.',
            ],
            [
                'name' => 'Affected Population Report',
                'slug' => 'affected-population',
                'description' => 'Record affected families, individuals, and vulnerable population groups.',
            ],
            [
                'name' => 'Casualties and Missing Persons Report',
                'slug' => 'casualties-missing-persons',
                'description' => 'Record deceased, injured, and missing persons resulting from an incident.',
            ],
            [
                'name' => 'Damaged Houses Assessment Report',
                'slug' => 'damaged-houses-assessment',
                'description' => 'Record partially and totally damaged residential houses.',
            ],
            [
                'name' => 'Damage and Loss Assessment Report',
                'slug' => 'damage-loss-assessment',
                'description' => 'Record estimated damage costs and losses affecting infrastructure, agriculture, facilities, and properties.',
            ],
            [
                'name' => 'Other Incidents and Response Activities Report',
                'slug' => 'other-incidents-response',
                'description' => 'Record other monitored incidents, response operations, actions taken, and outcomes.',
            ],
            [
                'name' => 'Assistance Provided Report',
                'slug' => 'assistance-provided',
                'description' => 'Record assistance extended by agencies, including assistance type, quantity, beneficiaries, and estimated value.',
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

        // Keep historical report types in the database, but remove them
        // from the active field-reporter selection.
        DB::table('report_types')
            ->whereIn('slug', [
                'flood-incident',
                'road-bridge-status',
                'power-interruption',
                'communications-interruption',
                'water-supply-interruption',
            ])
            ->update([
                'is_active' => false,
                'updated_at' => now(),
            ]);
    }
}
