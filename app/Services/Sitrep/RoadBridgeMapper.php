<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;
use RuntimeException;

class RoadBridgeMapper
{
    public function __construct(private FieldReportValueMapper $values) {}

    public function map(Sitrep $sitrep, FieldReport $report, array $data): void
    {
        $type = $this->values->text($data['infrastructure_type'] ?? null);
        $name = $this->values->text($data['infrastructure_name'] ?? null);
        $passability = $this->values->text($data['passability'] ?? null);

        if (!$type || !$name || !$passability) {
            throw new RuntimeException("Required road/bridge information is missing in field report #{$report->id}.");
        }

        $length = $this->values->number($data['estimated_affected_length_m'] ?? null, 'estimated_affected_length_m', $report->id);
        $remarks = [];

        foreach ([
            'Infrastructure Type' => $type,
            'Damage Condition' => $data['damage_condition'] ?? null,
            'Cause of Obstruction' => $data['obstruction_cause'] ?? null,
            'Estimated Affected Length' => $length !== null ? number_format($length, 2) . ' meters' : null,
            'Vehicle Accessibility' => $data['vehicle_access'] ?? null,
            'Additional Observations' => $data['road_bridge_observations'] ?? null,
            'Barangay' => $report->barangay,
            'General Area' => $report->general_area,
            'Location Description' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $sitrep->lifelines()->create([
            'category' => 'road',
            'name' => $name,
            'status' => $passability,
            'interrupted_at' => null,
            'restored_at' => null,
            'remarks' => implode("\n", $remarks),
        ]);
    }
}
