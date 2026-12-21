<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportFieldSeeder extends Seeder
{
    public function run(): void
    {
        $reportTypes = DB::table('report_types')
            ->pluck('id', 'slug');

        $fields = [

            // WATER LEVEL MONITORING
            'water-level-monitoring' => [
                [
                    'field_key' => 'water_level_m',
                    'label' => 'Observed Water Level',
                    'input_type' => 'number',
                    'unit' => 'meters',
                    'is_required' => true,
                    'validation_rules' => ['required', 'numeric', 'min:0'],
                ],
                [
                    'field_key' => 'alert_level',
                    'label' => 'Alert Level',
                    'input_type' => 'select',
                    'options' => [
                        'Level 1 Alert',
                        'Level 2 Get Ready',
                        'Level 3 Red Alert',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'water_condition',
                    'label' => 'Water Condition',
                    'input_type' => 'select',
                    'options' => [
                        'Rising',
                        'Stable',
                        'Receding',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'marker_condition',
                    'label' => 'Physical Water Marker Condition',
                    'input_type' => 'select',
                    'options' => [
                        'Clearly Visible',
                        'Partially Visible',
                        'Obstructed',
                        'Damaged',
                    ],
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string'],
                ],
                [
                    'field_key' => 'water_level_observation',
                    'label' => 'Additional Observations',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],

            // FLOOD INCIDENT
            'flood-incident' => [
                [
                    'field_key' => 'flood_source',
                    'label' => 'Flood Source',
                    'input_type' => 'select',
                    'options' => [
                        'River Overflow',
                        'Localized Ponding',
                        'Heavy Rainfall',
                        'Unknown',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'flood_depth_m',
                    'label' => 'Estimated Flood Depth',
                    'input_type' => 'number',
                    'unit' => 'meters',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'numeric', 'min:0'],
                ],
                [
                    'field_key' => 'flood_condition',
                    'label' => 'Flood Condition',
                    'input_type' => 'select',
                    'options' => [
                        'Increasing',
                        'Stable',
                        'Decreasing',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'affected_area_description',
                    'label' => 'Description of Affected Area',
                    'input_type' => 'textarea',
                    'is_required' => true,
                    'validation_rules' => ['required', 'string', 'max:2000'],
                ],
                [
                    'field_key' => 'road_access_condition',
                    'label' => 'Road Accessibility',
                    'input_type' => 'select',
                    'options' => [
                        'Passable',
                        'Partially Passable',
                        'Impassable',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
            ],

            // EVACUATION AND RESCUE
            'evacuation-rescue' => [
                [
                    'field_key' => 'assistance_needed',
                    'label' => 'Type of Assistance Needed',
                    'input_type' => 'select',
                    'options' => [
                        'Evacuation',
                        'Rescue',
                        'Medical Assistance',
                        'Relief Assistance',
                        'Other',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'persons_needing_rescue',
                    'label' => 'Estimated Persons Needing Rescue',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => true,
                    'validation_rules' => ['required', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'vulnerable_persons',
                    'label' => 'Estimated Vulnerable Persons',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'accessibility_condition',
                    'label' => 'Accessibility Condition',
                    'input_type' => 'select',
                    'options' => [
                        'Boat Accessible',
                        'Foot Access Only',
                        'Narrow Alley',
                        'Vehicle Accessible',
                        'Completely Inaccessible',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'string'],
                ],
                [
                    'field_key' => 'rescue_details',
                    'label' => 'Rescue or Evacuation Details',
                    'input_type' => 'textarea',
                    'is_required' => true,
                    'validation_rules' => ['required', 'string', 'max:2000'],
                ],
                [
                    'field_key' => 'evacuation_centers',
                    'label' => 'Estimated Number of Evacuation Centers Used',
                    'input_type' => 'number',
                    'unit' => 'centers',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'inside_families',
                    'label' => 'Estimated Families Inside Evacuation Centers',
                    'input_type' => 'number',
                    'unit' => 'families',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'inside_persons',
                    'label' => 'Estimated Persons Inside Evacuation Centers',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'outside_families',
                    'label' => 'Estimated Families Outside Evacuation Centers',
                    'input_type' => 'number',
                    'unit' => 'families',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'outside_persons',
                    'label' => 'Estimated Persons Outside Evacuation Centers',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
            ],

            // AFFECTED POPULATION ASSESSMENT
            'affected-population' => [
                [
                    'field_key' => 'affected_families',
                    'label' => 'Estimated Affected Families',
                    'input_type' => 'number',
                    'unit' => 'families',
                    'is_required' => true,
                    'validation_rules' => ['required', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'affected_individuals',
                    'label' => 'Estimated Affected Individuals',
                    'input_type' => 'number',
                    'unit' => 'individuals',
                    'is_required' => true,
                    'validation_rules' => ['required', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'children_count',
                    'label' => 'Estimated Number of Children',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'senior_citizens_count',
                    'label' => 'Estimated Number of Senior Citizens',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'pwd_count',
                    'label' => 'Estimated Number of Persons with Disabilities',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'bedridden_count',
                    'label' => 'Estimated Number of Sick or Bedridden Persons',
                    'input_type' => 'number',
                    'unit' => 'persons',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'integer', 'min:0'],
                ],
                [
                    'field_key' => 'population_notes',
                    'label' => 'Additional Population Notes',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],

            // FLOOD SITUATION REPORT
            'flood-situation-report' => [
                [
                    'field_key' => 'water_level_cm',
                    'label' => 'Flood Level',
                    'input_type' => 'number',
                    'unit' => 'cm',
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'numeric',
                        'min:0',
                    ],
                ],
                [
                    'field_key' => 'water_flow',
                    'label' => 'Water Flow',
                    'input_type' => 'select',
                    'options' => [
                        'Still',
                        'Slow',
                        'Fast',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'string',
                        'in:Still,Slow,Fast',
                    ],
                ],
                [
                    'field_key' => 'estimated_affected_families',
                    'label' => 'Estimated Affected Families',
                    'input_type' => 'number',
                    'unit' => 'families',
                    'is_required' => false,
                    'validation_rules' => [
                        'nullable',
                        'integer',
                        'min:0',
                    ],
                ],
                [
                    'field_key' => 'situation_description',
                    'label' => 'Situation Description',
                    'input_type' => 'textarea',
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'string',
                        'min:10',
                        'max:2000',
                    ],
                ],
                [
                    'field_key' => 'evacuation_needed',
                    'label' => 'Evacuation Needed?',
                    'input_type' => 'select',
                    'options' => [
                        'No',
                        'Yes',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:Yes,No',
                    ],
                ],
                [
                    'field_key' => 'accessible_by_rescue_boat',
                    'label' => 'Accessible by Rescue Boat?',
                    'input_type' => 'select',
                    'options' => [
                        'No',
                        'Yes',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:Yes,No',
                    ],
                ],
                [
                    'field_key' => 'vulnerable_residents',
                    'label' => 'Vulnerable Residents?',
                    'input_type' => 'select',
                    'options' => [
                        'None',
                        'Present',
                        'Unknown',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:None,Present,Unknown',
                    ],
                ],
            ],

            // ROAD AND BRIDGE STATUS
            'road-bridge-status' => [
                [
                    'field_key' => 'infrastructure_type',
                    'label' => 'Infrastructure Type',
                    'input_type' => 'select',
                    'options' => [
                        'Road',
                        'Bridge',
                    ],
                    'is_required' => true,
                    'validation_rules' => ['required', 'in:Road,Bridge'],
                ],
                [
                    'field_key' => 'infrastructure_name',
                    'label' => 'Road / Bridge Name or Landmark',
                    'input_type' => 'text',
                    'is_required' => true,
                    'validation_rules' => ['required', 'string', 'max:255'],
                ],
                [
                    'field_key' => 'damage_condition',
                    'label' => 'Damage Condition',
                    'input_type' => 'select',
                    'options' => [
                        'No Visible Damage',
                        'Minor Damage',
                        'Moderate Damage',
                        'Severe Damage',
                        'Collapsed',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:No Visible Damage,Minor Damage,Moderate Damage,Severe Damage,Collapsed',
                    ],
                ],
                [
                    'field_key' => 'passability',
                    'label' => 'Road / Bridge Passability',
                    'input_type' => 'select',
                    'options' => [
                        'Passable',
                        'Partially Passable',
                        'Impassable',
                        'Closed to All Traffic',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:Passable,Partially Passable,Impassable,Closed to All Traffic',
                    ],
                ],
                [
                    'field_key' => 'obstruction_cause',
                    'label' => 'Cause of Obstruction',
                    'input_type' => 'select',
                    'options' => [
                        'Flooding',
                        'Debris',
                        'Erosion / Landslide',
                        'Structural Damage',
                        'Road Washout',
                        'Other',
                        'None',
                    ],
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string'],
                ],
                [
                    'field_key' => 'estimated_affected_length_m',
                    'label' => 'Estimated Affected Length',
                    'input_type' => 'number',
                    'unit' => 'meters',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'numeric', 'min:0'],
                ],
                [
                    'field_key' => 'vehicle_access',
                    'label' => 'Vehicle Accessibility',
                    'input_type' => 'select',
                    'options' => [
                        'All Vehicles',
                        'Light Vehicles Only',
                        'Motorcycles Only',
                        'Foot Traffic Only',
                        'No Access',
                    ],
                    'is_required' => true,
                    'validation_rules' => [
                        'required',
                        'in:All Vehicles,Light Vehicles Only,Motorcycles Only,Foot Traffic Only,No Access',
                    ],
                ],
                [
                    'field_key' => 'road_bridge_observations',
                    'label' => 'Additional Observations',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],


            // POWER INTERRUPTION
            'power-interruption' => [
                [
                    'field_key' => 'interruption_datetime',
                    'label' => 'Date and Time of Interruption',
                    'input_type' => 'datetime-local',
                    'is_required' => true,
                    'validation_rules' => ['required', 'date_format:Y-m-d\TH:i'],
                ],
                [
                    'field_key' => 'restoration_datetime',
                    'label' => 'Date and Time Restored',
                    'input_type' => 'datetime-local',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'date_format:Y-m-d\TH:i', 'after_or_equal:interruption_datetime'],
                ],
                [
                    'field_key' => 'interruption_remarks',
                    'label' => 'Remarks',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],

            // COMMUNICATIONS INTERRUPTION
            'communications-interruption' => [
                [
                    'field_key' => 'interruption_datetime',
                    'label' => 'Date and Time of Interruption',
                    'input_type' => 'datetime-local',
                    'is_required' => true,
                    'validation_rules' => ['required', 'date_format:Y-m-d\TH:i'],
                ],
                [
                    'field_key' => 'restoration_datetime',
                    'label' => 'Date and Time Restored',
                    'input_type' => 'datetime-local',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'date_format:Y-m-d\TH:i', 'after_or_equal:interruption_datetime'],
                ],
                [
                    'field_key' => 'interruption_remarks',
                    'label' => 'Remarks',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],

            // WATER SUPPLY INTERRUPTION
            'water-supply-interruption' => [
                [
                    'field_key' => 'interruption_datetime',
                    'label' => 'Date and Time of Interruption',
                    'input_type' => 'datetime-local',
                    'is_required' => true,
                    'validation_rules' => ['required', 'date_format:Y-m-d\TH:i'],
                ],
                [
                    'field_key' => 'restoration_datetime',
                    'label' => 'Date and Time Restored',
                    'input_type' => 'datetime-local',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'date_format:Y-m-d\TH:i', 'after_or_equal:interruption_datetime'],
                ],
                [
                    'field_key' => 'interruption_remarks',
                    'label' => 'Remarks',
                    'input_type' => 'textarea',
                    'is_required' => false,
                    'validation_rules' => ['nullable', 'string', 'max:2000'],
                ],
            ],

        ];

        foreach ($fields as $slug => $reportFields) {
            $reportTypeId = $reportTypes[$slug] ?? null;

            if (! $reportTypeId) {
                continue;
            }

            foreach ($reportFields as $index => $field) {
                DB::table('report_fields')->updateOrInsert(
                    [
                        'report_type_id' => $reportTypeId,
                        'field_key' => $field['field_key'],
                    ],
                    [
                        'label' => $field['label'],
                        'input_type' => $field['input_type'],
                        'options' => isset($field['options'])
                            ? json_encode($field['options'])
                            : null,
                        'validation_rules' => isset($field['validation_rules'])
                            ? json_encode($field['validation_rules'])
                            : null,
                        'unit' => $field['unit'] ?? null,
                        'is_required' => $field['is_required'] ?? false,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
