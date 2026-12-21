<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;
use RuntimeException;

class DamageLossMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map damage and loss assessment into the SitRep.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $category = trim((string) ($data['damage_category'] ?? ''));
        $sector = trim((string) ($data['affected_property_sector'] ?? ''));

        $amount = $this->values->number(
            $data['estimated_damage_cost'] ?? null,
            'estimated_damage_cost',
            $report->id
        );

        if ($amount !== null && $amount < 0) {
            throw new RuntimeException(
                "Negative damage cost found in field report #{$report->id}."
            );
        }

        $description = $data['damage_assessment_description'] ?? null;
        $assessmentRemarks = $data['damage_assessment_remarks'] ?? null;

        $remarks = [];

        foreach ([
            'Affected Property Sector' => $sector,
            'Damage Description' => $description,
            'Assessment Remarks' => $assessmentRemarks,
            'Location' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark(
                $remarks,
                $label,
                $value
            );
        }

        $remarksText = $remarks
            ? implode("\n", $remarks)
            : null;

        /*
         * Store financial estimate and assessment details
         * in the dedicated damage costs table.
         */
        if ($amount !== null) {
            $sitrep->damageCosts()->create([
                'category' => $category,
                'amount' => $amount,
                'remarks' => $remarksText,
            ]);
        }

        /*
         * Preserve incident-level record for other
         * SitRep sections and report traceability.
         */
        $sitrep->incidents()->create([
            'field_report_id' => $report->id,
            'incident' => 'Damage and Loss Assessment',
            'status' => 'Reported',
            'remarks' => $remarksText,
        ]);
    }
}