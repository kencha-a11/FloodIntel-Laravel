<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class OtherIncidentMapper
{
    public function __construct(
        private FieldReportValueMapper $values
    ) {
    }

    /**
     * Map other incidents and response activities into the SitRep.
     */
    public function map(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $classification = trim(
            (string) ($data['incident_activity_classification'] ?? '')
        );

        $description = $data['incident_description'] ?? null;
        $currentStatus = $data['incident_current_status'] ?? null;
        $responseAgency = $data['response_agency'] ?? null;
        $actionsTaken = $data['actions_taken'] ?? null;
        $responseOutcome = $data['response_outcome'] ?? null;
        $incidentRemarks = $data['incident_remarks'] ?? null;

        $remarks = [];

        foreach ([
            'Incident Classification' => $classification ?: null,
            'Incident Description' => $description,
            'Current Status' => $currentStatus,
            'Response Agency' => $responseAgency,
            'Actions Taken' => $actionsTaken,
            'Response Outcome' => $responseOutcome,
            'Additional Remarks' => $incidentRemarks,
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
            'incident' => $classification ?: 'Other Incident / Response Activity',
            'status' => $currentStatus ?: 'Reported',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);

        $actionTaken = trim(
            (string) ($data['actions_taken'] ?? '')
        );

        if ($actionTaken !== '') {
            $sitrep->actions()->create([
                'description' => $report->barangay
                    . ' - '
                . $actionTaken,
                'sort_order' => ($sitrep->actions()->max('sort_order') ?? -1) + 1,
            ]);
        }
    }
}