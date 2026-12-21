<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class CasualtyMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map casualties and missing persons into the SitRep.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $name = trim((string) ($data['person_name'] ?? ''));
        $sex = trim((string) ($data['sex'] ?? ''));
        $age = $this->values->integer(
            $data['age'] ?? null,
            'age',
            $report->id,
            true
        );

        $address = trim((string) ($data['person_address'] ?? ''));

        $details = [];

        foreach ([
            'Classification' => $data['classification'] ?? null,
            'Incident Date' => $data['incident_date'] ?? null,
            'Cause / Incident Details' => $data['cause_or_incident_details'] ?? null,
            'Current Status' => $data['current_status'] ?? null,
            'Casualty Remarks' => $data['casualty_remarks'] ?? null,
            'Location Description' => $report->location_description,
            'Reporter Remarks' => $report->remarks,
        ] as $label => $value) {
            $this->values->appendRemark(
                $details,
                $label,
                $value
            );
        }

        $sitrep->casualties()->create([
            'barangay' => $report->barangay ?: 'Unspecified',
            'name' => $name ?: 'Unknown',
            'gender' => in_array($sex, ['Male', 'Female', 'Other'], true)
                ? $sex
                : 'Other',
            'age' => $age ?? 0,
            'address' => $address ?: 'Unspecified',
            'cause_date_remark' => $details
                ? implode("\n", $details)
                : 'No additional details reported',
        ]);
    }
}  