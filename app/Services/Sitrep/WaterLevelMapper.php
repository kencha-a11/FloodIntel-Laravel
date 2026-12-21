<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class WaterLevelMapper
{
    public function __construct(
        private FieldReportValueMapper $values,
    ) {
    }

    public function map(Sitrep $sitrep, FieldReport $report, array $data): void
    {
        $waterLevel = $this->values->number(
            $data['water_level_m'] ?? null,
            'water_level_m',
            $report->id,
            true
        );

        $alertLevel = $this->values->text(
            $data['alert_level'] ?? null
        );

        $observations = collect([
            'Water Condition' => $data['water_condition'] ?? null,
            'Marker Condition' => $data['marker_condition'] ?? null,
            'Water Level Observation' => $data['water_level_observation'] ?? null,
            'Reporter Remarks' => $report->remarks,
            'Location Description' => $report->location_description,
        ])
            ->filter(fn($value) => filled($value))
            ->map(fn($value, $key) => "{$key}: {$value}")
            ->implode("\n");

        $sitrep->stations()->create([
            'field_report_id' => $report->id,
            'station' => $report->location_name
                ?: $report->barangay
                ?: 'Unspecified',
            'water_level' => $waterLevel,
            'alert_level' => $alertLevel,
            'alarm_level' => null,
            'critical_level' => null,
            'observations' => $observations,
        ]);
    }
}

