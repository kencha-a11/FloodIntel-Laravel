<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;

class PopulationMapper
{
    public function __construct(private FieldReportValueMapper $values) {}

    public function map(Sitrep $sitrep, FieldReport $report, array $data): void
    {
        $sitrep->populations()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',
            'centers' => 0,
            'inside_families' => 0,
            'inside_persons' => 0,
            'outside_families' => 0,
            'outside_persons' => 0,
            'households' => 0,
            'affected_families' => $this->values->integer($data['affected_families'] ?? null, 'affected_families', $report->id, true),
            'affected_individuals' => $this->values->integer($data['affected_individuals'] ?? null, 'affected_individuals', $report->id, true),
            'children_count' => $this->values->integer($data['children_count'] ?? null, 'children_count', $report->id),
            'senior_citizens_count' => $this->values->integer($data['senior_citizens_count'] ?? null, 'senior_citizens_count', $report->id),
            'pwd_count' => $this->values->integer($data['pwd_count'] ?? null, 'pwd_count', $report->id),
            'bedridden_count' => $this->values->integer($data['bedridden_count'] ?? null, 'bedridden_count', $report->id),
            'remarks' => $this->values->text($data['population_notes'] ?? null),
        ]);
    }
}
