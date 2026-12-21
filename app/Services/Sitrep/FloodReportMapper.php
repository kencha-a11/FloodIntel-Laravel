<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class FloodReportMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map a general flood report into the SitRep flood section.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $depth = $this->values->number(
            $data['flood_depth_m'] ?? null,
            'flood_depth_m',
            $report->id
        );

        $remarks = [];

        foreach ([
            'Flood Source' => $data['flood_source'] ?? null,
            'Flood Condition' => $data['flood_condition'] ?? null,
            'Affected Area' => $data['affected_area_description'] ?? null,
            'Road Accessibility' => $data['road_accessibility'] ?? null,
            'Estimated Affected Families' => $data['estimated_affected_families'] ?? null,
            'Water Flow' => $data['water_flow'] ?? null,
            'Evacuation Needed' => $data['evacuation_needed'] ?? null,
            'Accessible by Rescue Boat' => $data['accessible_by_rescue_boat'] ?? null,
            'Vulnerable Residents' => $data['vulnerable_residents'] ?? null,
            'Situation Description' => $data['situation_description'] ?? null,
            'Location Description' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $sitrep->floods()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',
            'depth' => $depth !== null
                ? number_format($depth, 2) . ' m'
                : 'Not reported',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }

    /**
     * Map a Flood Situation Report into the SitRep.
     *
     * Flood depth is measured in meters and is not a river
     * station water-level measurement.
     */
    public function mapSituation(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $depth = $this->values->number(
            $data['flood_depth_m'] ?? null,
            'flood_depth_m',
            $report->id
        );

        $remarks = [];

        foreach ([
            'Flood Source' => $data['flood_source'] ?? null,
            'Flood Condition' => $data['flood_condition'] ?? null,
            'Affected Area' => $data['affected_area_description'] ?? null,
            'Road Accessibility' => $data['road_accessibility'] ?? null,
            'Water Flow' => $data['water_flow'] ?? null,
            'Evacuation Needed' => $data['evacuation_needed'] ?? null,
            'Accessible by Rescue Boat' => $data['accessible_by_rescue_boat'] ?? null,
            'Vulnerable Residents' => $data['vulnerable_residents'] ?? null,
            'Situation Description' => $data['situation_description'] ?? null,
            'Location Description' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark(
                $remarks,
                $label,
                $value
            );
        }

        $sitrep->floods()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',
            'depth' => $depth !== null
                ? number_format($depth, 2) . ' m'
                : 'Not reported',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);

        $families = $this->values->integer(
            $data['estimated_affected_families'] ?? null,
            'estimated_affected_families',
            $report->id
        );

        if ($families !== null) {
            $sitrep->populations()->create([
                'field_report_id' => $report->id,
                'barangay' => $report->barangay ?: 'Unspecified',
                'centers' => 0,
                'inside_families' => 0,
                'inside_persons' => 0,
                'outside_families' => 0,
                'outside_persons' => 0,
                'households' => null,
                'affected_families' => $families,
                'affected_individuals' => null,
                'children_count' => null,
                'senior_citizens_count' => null,
                'pwd_count' => null,
                'bedridden_count' => null,
                'remarks' => 'Estimated families from Flood Situation Report.',
            ]);
        }
    }
}