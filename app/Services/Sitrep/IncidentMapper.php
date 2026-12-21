<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class IncidentMapper
{
    public function __construct(
        private FieldReportValueMapper $values,
        private EvacuationMapper $evacuations
    ) {
    }

    /**
     * Evacuation and rescue.
     */
    public function map(Sitrep $sitrep, FieldReport $report, array $data): void
    {
        $remarks = [];

        foreach ([
            'Persons Needing Rescue' => $data['persons_needing_rescue'] ?? null,
            'Vulnerable Persons' => $data['vulnerable_persons'] ?? null,
            'Accessibility' => $data['accessibility_condition'] ?? null,
            'Rescue Details' => $data['rescue_details'] ?? null,
            'Assistance Needed' => $data['assistance_needed'] ?? null,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $this->values->integer(
            $data['persons_needing_rescue'] ?? null,
            'persons_needing_rescue',
            $report->id,
            true
        );

        $this->create(
            $sitrep,
            $report,
            'Evacuation / Rescue',
            'Pending / Reported',
            $remarks
        );

        $this->evacuations->mapPopulationStatistics(
            $sitrep,
            $report,
            $data
        );
    }

    /**
     * Flood incident.
     */
    public function mapFlood(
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
            'Flood Depth' => $depth !== null
                ? number_format($depth, 2) . ' meters'
                : null,
            'Flood Condition' => $data['flood_condition'] ?? null,
            'Affected Area' => $data['affected_area_description'] ?? null,
            'Road Accessibility' => $data['road_access_condition'] ?? null,
            'Location' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $this->create(
            $sitrep,
            $report,
            'Flood Incident',
            $data['flood_condition'] ?? 'Reported',
            $remarks
        );
    }

    /**
     * Flood situation report.
     */
    public function mapFloodSituation(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $remarks = [];

        foreach ([
            'Flood Level' => isset($data['water_level_cm'])
                ? $data['water_level_cm'] . ' cm'
                : null,
            'Water Flow' => $data['water_flow'] ?? null,
            'Evacuation Needed' => $data['evacuation_needed'] ?? null,
            'Accessible by Rescue Boat' => $data['accessible_by_rescue_boat'] ?? null,
            'Vulnerable Residents' => $data['vulnerable_residents'] ?? null,
            'Situation Description' => $data['situation_description'] ?? null,
            'Location' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $this->create(
            $sitrep,
            $report,
            'Flood Situation',
            'Reported',
            $remarks
        );
    }

    /**
     * Road and bridge incident.
     */
    public function mapRoadBridge(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $remarks = [];

        foreach ([
            'Infrastructure Type' => $data['infrastructure_type'] ?? null,
            'Infrastructure Name' => $data['infrastructure_name'] ?? null,
            'Damage Condition' => $data['damage_condition'] ?? null,
            'Passability' => $data['passability'] ?? null,
            'Obstruction Cause' => $data['obstruction_cause'] ?? null,
            'Affected Length' => isset($data['estimated_affected_length_m'])
                ? $data['estimated_affected_length_m'] . ' meters'
                : null,
            'Vehicle Accessibility' => $data['vehicle_access'] ?? null,
            'Additional Observations' => $data['road_bridge_observations'] ?? null,
            'Location' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $this->create(
            $sitrep,
            $report,
            'Road / Bridge Incident',
            $data['passability'] ?? 'Reported',
            $remarks
        );
    }

    /**
     * Utility interruption.
     */
    public function mapLifeline(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $slug = $report->reportType?->slug;

        $category = match ($slug) {
            'power-interruption' => 'Power',
            'communications-interruption' => 'Communications',
            'water-supply-interruption' => 'Water Supply',
            default => 'Utility',
        };

        $interruptedAt = $data['interruption_datetime'] ?? null;
        $restoredAt = $data['restoration_datetime'] ?? null;

        $remarks = [];

        foreach ([
            'Barangay' => $report->barangay,
            'Location' => $report->location_description,
            'Date and Time of Interruption' => $interruptedAt,
            'Date and Time Restored' => $restoredAt,
            'Additional Remarks' => $data['interruption_remarks'] ?? null,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $status = $restoredAt
            ? 'Restored'
            : 'Ongoing Interruption';

        $this->create(
            $sitrep,
            $report,
            "{$category} Interruption",
            $status,
            $remarks
        );
    }

    /**
     * Create a traceable incident record.
     */
    private function create(
        Sitrep $sitrep,
        FieldReport $report,
        string $incident,
        ?string $status,
        array $remarks
    ): void {
        $sitrep->incidents()->create([
            'field_report_id' => $report->id,
            'incident' => $incident,
            'status' => $status,
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }
}
