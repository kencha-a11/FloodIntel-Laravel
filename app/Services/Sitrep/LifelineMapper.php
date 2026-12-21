<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class LifelineMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    public function map(Sitrep $sitrep, FieldReport $report, array $data): void
    {
        $rawCategory = strtolower(trim(
            (string) ($data['lifeline_category'] ?? '')
        ));

        $category = match (true) {
            str_contains($rawCategory, 'power'),
            str_contains($rawCategory, 'electric') => 'power',

            str_contains($rawCategory, 'communication'),
            str_contains($rawCategory, 'telecommunication') => 'comms',

            str_contains($rawCategory, 'water') => 'water',

            default => null,
        };

        if ($category === null) {
            return;
        }

        $interruptedAt = $this->values->text(
            $data['interruption_datetime'] ?? null
        );

        $restoredAt = $this->values->text(
            $data['restoration_datetime'] ?? null
        );

        $reportedStatus = $this->values->text(
            $data['interruption_status'] ?? null
        );

        $affectedBarangays = $this->values->text(
            $data['affected_barangays'] ?? null
        );

        $households = $this->values->integer(
            $data['estimated_affected_households'] ?? null,
            'estimated_affected_households',
            $report->id
        );

        $remarks = [];

        foreach ([
            'Service Provider' => $data['service_provider'] ?? null,
            'Affected Barangays' => $affectedBarangays,
            'Estimated Affected Households' => $households,
            'Interruption Details' => $data['lifeline_remarks'] ?? null,
            'Location Description' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark($remarks, $label, $value);
        }

        $name = $affectedBarangays
            ?: ($report->barangay ?: 'Unspecified');

        $status = $restoredAt
            ? 'Restored'
            : ($reportedStatus ?: 'Ongoing Interruption');

        $sitrep->lifelines()->create([
            'category' => $category,
            'name' => $name,
            'status' => $status,
            'interrupted_at' => $interruptedAt,
            'restored_at' => $restoredAt,
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }
}