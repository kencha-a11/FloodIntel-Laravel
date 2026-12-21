<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class EvacuationMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    public function mapPopulationStatistics(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $centers = $this->values->integer(
            $data['evacuation_centers_count'] ?? null,
            'evacuation_centers_count',
            $report->id
        ) ?? 0;

        $insideFamilies = $this->values->integer(
            $data['families_evacuated'] ?? null,
            'families_evacuated',
            $report->id
        ) ?? 0;

        $insidePersons = $this->values->integer(
            $data['persons_evacuated'] ?? null,
            'persons_evacuated',
            $report->id
        ) ?? 0;

        $outsideFamilies = $this->values->integer(
            $data['families_outside_centers'] ?? null,
            'families_outside_centers',
            $report->id
        ) ?? 0;

        $outsidePersons = $this->values->integer(
            $data['persons_outside_centers'] ?? null,
            'persons_outside_centers',
            $report->id
        ) ?? 0;

        $hasEvacuationData = collect([
            'evacuation_centers_count',
            'families_evacuated',
            'persons_evacuated',
            'families_outside_centers',
            'persons_outside_centers',
            'evacuation_center_name',
            'evacuation_center_location',
        ])->contains(fn($key) => array_key_exists($key, $data)
                && $data[$key] !== null
                && $data[$key] !== '');

        if (!$hasEvacuationData) {
            return;
        }

        $sitrep->populations()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',
            'centers' => $centers,
            'inside_families' => $insideFamilies,
            'inside_persons' => $insidePersons,
            'outside_families' => $outsideFamilies,
            'outside_persons' => $outsidePersons,
            'households' => 0,
            'affected_families' => 0,
            'affected_individuals' => 0,
        ]);

        $remarks = [];

        foreach ([
            'Evacuation Center' => $data['evacuation_center_name'] ?? null,
            'Center Location' => $data['evacuation_center_location'] ?? null,
            'Vulnerable Persons' => $data['vulnerable_persons'] ?? null,
            'Persons Needing Rescue' => $data['persons_needing_rescue'] ?? null,
            'Assistance Needed' => $data['assistance_needed'] ?? null,
            'Accessibility' => $data['accessibility_condition'] ?? null,
            'Evacuation Remarks' => $data['rescue_evacuation_remarks'] ?? null,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $sitrep->evacuations()->create([
            'barangay' => $report->barangay ?: 'Unspecified',
            'no_barangays' => 1,
            'families' => $insideFamilies + $outsideFamilies,
            'persons' => $insidePersons + $outsidePersons,
            'centers' => $centers,
            'evacuation_date' => $report->observed_at
                ? $report->observed_at->toDateString()
                : $report->created_at->toDateString(),
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }
}