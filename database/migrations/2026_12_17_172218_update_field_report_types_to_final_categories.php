<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            $now = now();

            /*
             * Update an existing report type or create a new one.
             * Existing report type IDs are preserved.
             */
            $saveType = function (string $oldSlug, string $name, string $slug, string $description) use ($now): int {
                $type = DB::table('report_types')
                    ->where('slug', $oldSlug)
                    ->first();

                if ($type) {
                    DB::table('report_types')
                        ->where('id', $type->id)
                        ->update([
                            'name' => $name,
                            'slug' => $slug,
                            'description' => $description,
                            'is_active' => true,
                            'updated_at' => $now,
                        ]);

                    return $type->id;
                }

                return DB::table('report_types')->insertGetId([
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $description,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            };

            /*
             * Field definition helper.
             */
            $field = function (string $key, string $label, string $type = 'text', bool $required = false, ?string $unit = null, ?array $options = null): array {
                $rules = $required ? ['required'] : ['nullable'];

                if ($type === 'number') {
                    $rules[] = 'numeric';
                    $rules[] = 'min:0';
                }

                if (in_array($type, ['text', 'textarea'])) {
                    $rules[] = 'string';
                }

                return [
                    'field_key' => $key,
                    'label' => $label,
                    'input_type' => $type,
                    'options' => $options,
                    'validation_rules' => $rules,
                    'unit' => $unit,
                    'is_required' => $required,
                    'is_active' => true,
                ];
            };

            /*
             * Save fields without deleting existing definitions.
             *
             * Old fields are deactivated, not deleted. This preserves
             * the relationship between historical field values and
             * their original report fields.
             */
            $saveFields = function (int $reportTypeId, array $fields) use ($now): void {
                DB::table('report_fields')
                    ->where('report_type_id', $reportTypeId)
                    ->update([
                        'is_active' => false,
                        'updated_at' => $now,
                    ]);
                foreach ($fields as $index => $definition) {
                    $definition['report_type_id'] = $reportTypeId;
                    $definition['sort_order'] = $index + 1;
                    $definition['updated_at'] = $now;

                    // Encode JSON columns for direct database queries.
                    $definition['options'] = $definition['options'] === null
                        ? null
                        : json_encode($definition['options'], JSON_THROW_ON_ERROR);

                    $definition['validation_rules'] = $definition['validation_rules'] === null
                        ? null
                        : json_encode($definition['validation_rules'], JSON_THROW_ON_ERROR);

                    $existing = DB::table('report_fields')
                        ->where('report_type_id', $reportTypeId)
                        ->where('field_key', $definition['field_key'])
                        ->first();

                    if ($existing) {
                        DB::table('report_fields')
                            ->where('id', $existing->id)
                            ->update($definition);
                    } else {
                        $definition['created_at'] = $now;

                        DB::table('report_fields')->insert($definition);
                    }
                }
            };

            /*
             * 1. FLOOD SITUATION REPORT
             * Existing type: flood-situation-report
             */
            $flood = $saveType(
                'flood-situation-report',
                'Flood Situation Report',
                'flood-situation-report',
                'Report flood conditions, affected areas, accessibility, and evacuation requirements.'
            );

            $saveFields($flood, [
                $field('flood_source', 'Flood Source', 'select', true, null, [
                    'River Overflow',
                    'Localized Ponding',
                    'Heavy Rainfall',
                    'Unknown',
                ]),
                $field('flood_depth_m', 'Flood Depth', 'number', true, 'meters'),
                $field('flood_condition', 'Flood Condition', 'select', true, null, [
                    'Increasing',
                    'Stable',
                    'Decreasing',
                ]),
                $field('affected_area_description', 'Affected Area Description', 'textarea', true),
                $field('estimated_affected_families', 'Estimated Affected Families', 'number', false, 'families'),
                $field('road_accessibility', 'Road Accessibility', 'select', true, null, [
                    'Passable',
                    'Partially Passable',
                    'Impassable',
                ]),
                $field('water_flow', 'Water Flow', 'select', true, null, [
                    'Still',
                    'Slow',
                    'Fast',
                ]),
                $field('evacuation_needed', 'Evacuation Needed', 'select', true, null, [
                    'Yes',
                    'No',
                ]),
                $field('accessible_by_rescue_boat', 'Accessible by Rescue Boat', 'select', true, null, [
                    'Yes',
                    'No',
                ]),
                $field('vulnerable_residents', 'Vulnerable Residents', 'select', true, null, [
                    'None',
                    'Present',
                    'Unknown',
                ]),
                $field('situation_description', 'Situation Description', 'textarea', true),
            ]);

            /*
             * 2. PAMPANGA RIVER MONITORING REPORT
             * Existing type: water-level-monitoring
             */
            $river = $saveType(
                'water-level-monitoring',
                'Pampanga River Monitoring Report',
                'pampanga-river-monitoring',
                'Monitor Pampanga River water levels, alert levels, and river conditions.'
            );

            $saveFields($river, [
                $field('river_station_name', 'River Station Name', 'text', true),
                $field('water_level_m', 'Water Level', 'number', true, 'meters'),
                $field('alert_level', 'Alert Level', 'select', true, null, [
                    'Level 1 Alert',
                    'Level 2 Get Ready',
                    'Level 3 Red Alert',
                ]),
                $field('water_condition', 'Water Condition', 'select', true, null, [
                    'Rising',
                    'Stable',
                    'Receding',
                ]),
                $field('marker_condition', 'Water-Level Marker Condition', 'select', true, null, [
                    'Clearly Visible',
                    'Partially Visible',
                    'Obstructed',
                    'Damaged',
                ]),
                $field('water_flow', 'Water Flow', 'select', true, null, [
                    'Still',
                    'Slow',
                    'Fast',
                ]),
                $field('monitoring_remarks', 'Monitoring Remarks', 'textarea'),
            ]);

            /*
             * 3. LIFELINES STATUS REPORT
             * New type.
             */
            $lifelines = $saveType(
                'lifelines-status',
                'Lifelines Status Report',
                'lifelines-status',
                'Report interruptions and restoration of essential lifeline services.'
            );

            $saveFields($lifelines, [
                $field('lifeline_category', 'Lifeline Category', 'select', true, null, [
                    'Power',
                    'Water Supply',
                    'Communications',
                ]),
                $field('service_provider', 'Service Provider or Affected Facility', 'text', true),
                $field('interruption_datetime', 'Interruption Date and Time', 'datetime-local', true),
                $field('restoration_datetime', 'Restoration Date and Time', 'datetime-local'),
                $field('interruption_status', 'Interruption Status', 'select', true, null, [
                    'Ongoing',
                    'Partially Restored',
                    'Restored',
                    'Unknown',
                ]),
                $field('affected_barangays', 'Affected Barangays or Areas', 'textarea', true),
                $field('estimated_affected_households', 'Estimated Affected Households', 'number', false, 'households'),
                $field('lifeline_remarks', 'Remarks', 'textarea'),
            ]);

            /*
             * 4. EVACUATION AND RESCUE REPORT
             * Existing type: evacuation-rescue
             */
            $evacuation = $saveType(
                'evacuation-rescue',
                'Evacuation and Rescue Report',
                'evacuation-rescue',
                'Report evacuation operations, rescue needs, and evacuation center conditions.'
            );

            $saveFields($evacuation, [
                $field('evacuation_center_name', 'Evacuation Center Name'),
                $field('evacuation_center_location', 'Evacuation Center Location'),
                $field('evacuation_centers_count', 'Number of Evacuation Centers', 'number', false, 'centers'),
                $field('families_evacuated', 'Families Evacuated', 'number', false, 'families'),
                $field('persons_evacuated', 'Persons Evacuated', 'number', false, 'persons'),
                $field('families_outside_centers', 'Families Remaining Outside Evacuation Centers', 'number', false, 'families'),
                $field('persons_outside_centers', 'Persons Remaining Outside Evacuation Centers', 'number', false, 'persons'),
                $field('persons_needing_rescue', 'Persons Needing Rescue', 'number', true, 'persons'),
                $field('vulnerable_persons', 'Vulnerable Persons', 'number', false, 'persons'),
                $field('assistance_needed', 'Assistance Needed', 'select', true, null, [
                    'Evacuation',
                    'Rescue',
                    'Medical Assistance',
                    'Relief Assistance',
                    'Other',
                ]),
                $field('accessibility_condition', 'Accessibility Condition', 'select', true, null, [
                    'Boat Accessible',
                    'Foot Access Only',
                    'Narrow Alley',
                    'Vehicle Accessible',
                    'Completely Inaccessible',
                ]),
                $field('rescue_evacuation_remarks', 'Rescue and Evacuation Remarks', 'textarea'),
            ]);

            /*
             * 5. AFFECTED POPULATION REPORT
             * Existing type: affected-population
             */
            $population = $saveType(
                'affected-population',
                'Affected Population Report',
                'affected-population',
                'Record affected families, individuals, and vulnerable population groups.'
            );

            $saveFields($population, [
                $field('affected_families', 'Affected Families', 'number', true, 'families'),
                $field('affected_individuals', 'Affected Individuals', 'number', true, 'individuals'),
                $field('children_count', 'Children', 'number', false, 'persons'),
                $field('senior_citizens_count', 'Senior Citizens', 'number', false, 'persons'),
                $field('pwd_count', 'Persons with Disabilities', 'number', false, 'persons'),
                $field('bedridden_count', 'Bedridden Individuals', 'number', false, 'persons'),
                $field('other_vulnerable_residents', 'Other Vulnerable Residents', 'textarea'),
                $field('population_notes', 'Population Assessment Remarks', 'textarea'),
            ]);

            /*
             * 6. CASUALTIES AND MISSING PERSONS REPORT
             * One submission represents one person.
             */
            $casualties = $saveType(
                'casualties-missing-persons',
                'Casualties and Missing Persons Report',
                'casualties-missing-persons',
                'Record individual deceased, injured, or missing persons.'
            );

            $saveFields($casualties, [
                $field('classification', 'Classification', 'select', true, null, [
                    'Deceased',
                    'Injured',
                    'Missing',
                ]),
                $field('person_name', 'Name', 'text', true),
                $field('age', 'Age', 'number', false, 'years'),
                $field('sex', 'Sex', 'select', true, null, [
                    'Male',
                    'Female',
                    'Unknown',
                ]),
                $field('person_address', 'Address', 'textarea', true),
                $field('incident_date', 'Incident Date', 'date', true),
                $field('cause_or_incident_details', 'Cause or Incident Details', 'textarea', true),
                $field('current_status', 'Current Status', 'select', true, null, [
                    'Confirmed',
                    'Under Verification',
                    'Located',
                    'Hospitalized',
                    'Under Treatment',
                    'Deceased',
                    'Other',
                ]),
                $field('casualty_remarks', 'Remarks', 'textarea'),
            ]);

            /*
             * 7. DAMAGED HOUSES ASSESSMENT REPORT
             */
            $houses = $saveType(
                'damaged-houses-assessment',
                'Damaged Houses Assessment Report',
                'damaged-houses-assessment',
                'Assess partially and totally damaged houses caused by flooding or related incidents.'
            );

            $saveFields($houses, [
                $field('partially_damaged_houses', 'Partially Damaged Houses', 'number', true, 'houses'),
                $field('totally_damaged_houses', 'Totally Damaged Houses', 'number', true, 'houses'),
                $field('damage_description', 'Damage Description', 'textarea', true),
                $field('house_assessment_remarks', 'Assessment Remarks', 'textarea'),
            ]);

            /*
             * 8. DAMAGE AND LOSS ASSESSMENT REPORT
             */
            $damage = $saveType(
                'damage-loss-assessment',
                'Damage and Loss Assessment Report',
                'damage-loss-assessment',
                'Document damage and estimated losses across affected properties and sectors.'
            );

            $saveFields($damage, [
                $field('damage_category', 'Damage Category', 'select', true, null, [
                    'Infrastructure (Roads, Bridges, and Other Structure)',
                    'School Facilities',
                    'Health Facilities',
                    'Agriculture',
                    'Crops',
                    'Livestock',
                    'HVCC',
                    'Fisheries',
                    'Other Agricultural Facilities / Equipment',
                    'Other Properties (Private Properties)',
                ]),
                $field('affected_property_sector', 'Affected Property or Sector', 'text', true),
                $field('estimated_damage_cost', 'Estimated Damage Cost', 'number', false, 'PHP'),
                $field('damage_assessment_description', 'Assessment Description', 'textarea', true),
                $field('damage_assessment_remarks', 'Assessment Remarks', 'textarea'),
            ]);

            /*
             * 9. OTHER INCIDENTS AND RESPONSE ACTIVITIES REPORT
             */
            $incidents = $saveType(
                'other-incidents-response',
                'Other Incidents and Response Activities Report',
                'other-incidents-response',
                'Document other disaster-related incidents and response activities.'
            );

            $saveFields($incidents, [
                $field('incident_activity_classification', 'Incident or Activity Classification', 'text', true),
                $field('incident_description', 'Incident Description', 'textarea', true),
                $field('incident_current_status', 'Current Status', 'select', true, null, [
                    'Ongoing',
                    'Completed',
                    'Resolved',
                    'Pending',
                    'Under Monitoring',
                ]),
                $field('response_agency', 'Response Agency', 'text', true),
                $field('actions_taken', 'Actions Taken', 'textarea', true),
                $field('response_outcome', 'Response Outcome', 'textarea'),
                $field('incident_remarks', 'Remarks', 'textarea'),
            ]);

            /*
             * 10. ASSISTANCE PROVIDED REPORT
             */
            $assistance = $saveType(
                'assistance-provided',
                'Assistance Provided Report',
                'assistance-provided',
                'Record assistance distributed to affected individuals and communities.'
            );

            $saveFields($assistance, [
                $field('providing_agency', 'Providing Agency', 'text', true),
                $field('kind_of_assistance', 'Kind of Assistance', 'text', true),
                $field('quantity_distributed', 'Quantity Distributed', 'number', true),
                $field('number_of_beneficiaries', 'Number of Beneficiaries', 'number', true, 'persons'),
                $field('estimated_monetary_value', 'Estimated Monetary Value', 'number', false, 'PHP'),
                $field('distribution_date', 'Distribution Date', 'date', true),
                $field('beneficiary_location', 'Beneficiary Barangay or Location', 'text', true),
                $field('distribution_remarks', 'Distribution Remarks', 'textarea'),
            ]);

            /*
             * Deactivate legacy categories.
             *
             * Their reports and field values remain intact.
             */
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
                    'updated_at' => $now,
                ]);
        });
    }

    public function down(): void
    {
        /*
         * Do not delete report types or fields here.
         *
         * This migration updates existing records and creates new
         * definitions that may already have historical submissions.
         * Deleting them during rollback could destroy report history.
         *
         * Restore the previous category configuration manually
         * through a separately reviewed rollback migration if needed.
         */
    }
};
