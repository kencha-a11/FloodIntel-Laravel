<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class AssistanceMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map assistance provided into the SitRep.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $agency = $data['providing_agency'] ?? null;
        $kind = $data['kind_of_assistance'] ?? null;

        $remarks = [];

        foreach ([
            'Quantity Distributed' => $data['quantity_distributed'] ?? null,
            'Number of Beneficiaries' => $data['number_of_beneficiaries'] ?? null,
            'Estimated Monetary Value' => isset($data['estimated_monetary_value'])
                ? 'PHP ' . number_format(
                    (float) $data['estimated_monetary_value'],
                    2
                )
                : null,
            'Distribution Date' => $data['distribution_date'] ?? null,
            'Beneficiary Location' => $data['beneficiary_location'] ?? null,
            'Barangay' => $report->barangay,
            'Location Description' => $report->location_description,
            'Distribution Remarks' => $data['distribution_remarks'] ?? null,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark(
                $remarks,
                $label,
                $value
            );
        }

        $sitrep->assistances()->create([
            'agency' => $agency ?: 'Unspecified',
            'kind_of_assistance' => $kind ?: 'Assistance Provided',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }
}