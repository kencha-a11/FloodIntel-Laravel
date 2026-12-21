<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class DamagedHousesMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map damaged houses assessment into the SitRep.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $partiallyDamaged = $this->values->integer(
            $data['partially_damaged_houses'] ?? null,
            'partially_damaged_houses',
            $report->id
        );

        $totallyDamaged = $this->values->integer(
            $data['totally_damaged_houses'] ?? null,
            'totally_damaged_houses',
            $report->id
        );

        $partiallyDamaged ??= 0;
        $totallyDamaged ??= 0;

        $sitrep->houses()->create([
            'barangay' => $report->barangay ?: 'Unspecified',
            'partially_damaged' => $partiallyDamaged,
            'totally_damaged' => $totallyDamaged,
        ]);

        $remarks = [];

        foreach ([
            'Partially Damaged Houses' => $partiallyDamaged,
            'Totally Damaged Houses' => $totallyDamaged,
            'Damage Description' => $data['damage_description'] ?? null,
            'Assessment Remarks' => $data['house_assessment_remarks'] ?? null,
            'Location' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark(
                $remarks,
                $label,
                $value
            );
        }

        $sitrep->incidents()->create([
            'field_report_id' => $report->id,
            'incident' => 'Damaged Houses Assessment',
            'status' => 'Reported',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }
}