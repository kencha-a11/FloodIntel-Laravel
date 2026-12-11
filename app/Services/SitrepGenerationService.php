<?php

namespace App\Services;

use App\Models\FieldReport;
use App\Models\Sitrep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class SitrepGenerationService
{
    public function generate(array $data): Sitrep
    {
        $reports = FieldReport::query()
            ->with([
                'reportType',
                'photos',
                'values.reportField',
            ])
            ->where('status', 'verified')
            ->where(function ($query) use ($data) {
                $query->whereBetween('observed_at', [
                    $data['start_at'],
                    $data['end_at'],
                ])->orWhere(function ($fallback) use ($data) {
                    $fallback->whereNull('observed_at')
                        ->whereBetween('submitted_at', [
                            $data['start_at'],
                            $data['end_at'],
                        ]);
                });
            })
            ->orderBy('observed_at')
            ->orderBy('submitted_at')
            ->get();

        if ($reports->isEmpty()) {
            throw new RuntimeException(
                'No verified field reports were found within the selected period.'
            );
        }

        $copiedFiles = [];

        try {
            return DB::transaction(function () use ($data, $reports, &$copiedFiles) {
                $sitrep = Sitrep::create([
                    'report_no' => Sitrep::generateReportNo(),
                    'subject' => $data['subject'],
                    'as_of' => $data['end_at'],
                    'status' => 'draft',
                ]);

                $sitrep->fieldReports()->attach(
                    $reports->modelKeys()
                );

                foreach ($reports as $report) {
                    $values = $this->getFieldValues($report);

                    $type = $report->reportType?->slug;

                    switch ($type) {
                        case 'water-level-monitoring':
                            $this->createWaterLevelEntry(
                                $sitrep,
                                $report,
                                $values
                            );
                            break;

                        case 'flood-incident':
                            $this->createFloodEntry(
                                $sitrep,
                                $report,
                                $values
                            );
                            break;

                        case 'affected-population':
                            $this->createPopulationEntry(
                                $sitrep,
                                $report,
                                $values
                            );
                            break;

                        case 'evacuation-rescue':
                            $this->createIncidentEntry(
                                $sitrep,
                                $report,
                                $values
                            );
                            break;
                    }
                }

                $this->copyPhotos(
                    $sitrep,
                    $reports,
                    $copiedFiles
                );

                return $sitrep;
            });
        } catch (Throwable $exception) {
            foreach ($copiedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }
    }

    private function getFieldValues(FieldReport $report): array
    {
        return $report->values
            ->filter(fn($value) => $value->reportField !== null)
            ->mapWithKeys(function ($value) {
                $storedValue = $value->value;

                if (is_string($storedValue)) {
                    $decoded = json_decode($storedValue, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        $storedValue = $decoded;
                    }
                }

                return [
                    $value->reportField->field_key => $storedValue,
                ];
            })
            ->all();
    }

    private function numericValue(
        mixed $value,
        string $field,
        int $reportId,
        bool $required = false
    ): ?float {
        if ($value === null || $value === '') {
            if ($required) {
                throw new RuntimeException(
                    "Field '{$field}' is missing in field report #{$reportId}."
                );
            }

            return null;
        }

        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
            throw new RuntimeException(
                "Field '{$field}' has an invalid value in field report #{$reportId}."
            );
        }

        return (float) $value;
    }

    private function integerValue(
        mixed $value,
        string $field,
        int $reportId,
        bool $required = false
    ): ?int {
        $number = $this->numericValue(
            $value,
            $field,
            $reportId,
            $required
        );

        if ($number === null) {
            return null;
        }

        if (!is_finite($number) || floor($number) !== $number) {
            throw new RuntimeException(
                "Field '{$field}' must be a whole number in field report #{$reportId}."
            );
        }

        if ($number > 4294967295) {
            throw new RuntimeException(
                "Field '{$field}' exceeds the supported range in field report #{$reportId}."
            );
        }

        return (int) $number;
    }

    private function textValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return implode(', ', array_map('strval', $value));
        }

        return trim((string) $value) ?: null;
    }

    private function createWaterLevelEntry(
        Sitrep $sitrep,
        FieldReport $report,
        array $values
    ): void {
        $waterLevel = $this->numericValue(
            $values['water_level_m'] ?? null,
            'water_level_m',
            $report->id,
            true
        );

        $stationName = trim($report->location_name ?? '');

        $sitrep->stations()->create([
            'field_report_id' => $report->id,
            'station' => $stationName !== ''
                ? $stationName
                : ($report->barangay ?: 'Unspecified'),
            'water_level' => $waterLevel,
            'alert_level' => null,
            'alarm_level' => null,
            'critical_level' => null,
        ]);
    }

    private function createFloodEntry(
        Sitrep $sitrep,
        FieldReport $report,
        array $values
    ): void {
        $depth = $this->numericValue(
            $values['flood_depth_m'] ?? null,
            'flood_depth_m',
            $report->id
        );

        $remarks = [];

        $this->appendRemark(
            $remarks,
            'Flood Source',
            $values['flood_source'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Flood Condition',
            $values['flood_condition'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Affected Area',
            $values['affected_area_description'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Road Accessibility',
            $values['road_access_condition'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Location Description',
            $report->location_description
        );

        $this->appendRemark(
            $remarks,
            'Reporter Remarks',
            $report->remarks
        );

        $sitrep->floods()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',
            'depth' => $depth !== null
                ? number_format($depth, 2) . ' m'
                : 'Not reported',
            'remarks' => $remarks
                ? implode("\n", $remarks)
                : null,
        ]);
    }

    private function createPopulationEntry(
        Sitrep $sitrep,
        FieldReport $report,
        array $values
    ): void {
        $sitrep->populations()->create([
            'field_report_id' => $report->id,
            'barangay' => $report->barangay ?: 'Unspecified',

            'centers' => 0,
            'inside_families' => 0,
            'inside_persons' => 0,
            'outside_families' => 0,
            'outside_persons' => 0,
            'households' => 0,

            'affected_families' => $this->integerValue(
                $values['affected_families'] ?? null,
                'affected_families',
                $report->id,
                true
            ),

            'affected_individuals' => $this->integerValue(
                $values['affected_individuals'] ?? null,
                'affected_individuals',
                $report->id,
                true
            ),

            'children_count' => $this->integerValue(
                $values['children_count'] ?? null,
                'children_count',
                $report->id
            ),

            'senior_citizens_count' => $this->integerValue(
                $values['senior_citizens_count'] ?? null,
                'senior_citizens_count',
                $report->id
            ),

            'pwd_count' => $this->integerValue(
                $values['pwd_count'] ?? null,
                'pwd_count',
                $report->id
            ),

            'bedridden_count' => $this->integerValue(
                $values['bedridden_count'] ?? null,
                'bedridden_count',
                $report->id
            ),

            'remarks' => $this->textValue(
                $values['population_notes'] ?? null
            ),
        ]);
    }

    private function createIncidentEntry(
        Sitrep $sitrep,
        FieldReport $report,
        array $values
    ): void {
        $remarks = [];

        $this->appendRemark(
            $remarks,
            'Persons Needing Rescue',
            $values['persons_needing_rescue'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Vulnerable Persons',
            $values['vulnerable_persons'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Accessibility',
            $values['accessibility_condition'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Rescue Details',
            $values['rescue_details'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Assistance Needed',
            $values['assistance_needed'] ?? null
        );

        $this->appendRemark(
            $remarks,
            'Reporter Remarks',
            $report->remarks
        );

        $personsNeedingRescue = $this->integerValue(
            $values['persons_needing_rescue'] ?? null,
            'persons_needing_rescue',
            $report->id,
            true
        );

        $sitrep->incidents()->create([
            'field_report_id' => $report->id,
            'incident' => $values['assistance_needed'] ?? 'Evacuation / Rescue Request',
            'status' => 'Pending / Reported',
            'remarks' => implode("\n", $remarks),
        ]);
    }

    private function appendRemark(
        array &$remarks,
        string $label,
        mixed $value
    ): void {
        $value = $this->textValue($value);

        if ($value === null) {
            return;
        }

        $remarks[] = $label . ': ' . $value;
    }

    private function copyPhotos(
        Sitrep $sitrep,
        $reports,
        array &$copiedFiles
    ): void {
        $sortOrder = 0;

        foreach ($reports as $report) {
            foreach ($report->photos as $photo) {
                $sourcePath = $photo->file_path;

                if (
                    !$sourcePath ||
                    !Storage::disk('public')->exists($sourcePath)
                ) {
                    continue;
                }

                $filename = basename($sourcePath);

                $destination = 'sitreps/' . $sitrep->id
                    . '/field-report-' . $report->id
                    . '-' . $sortOrder . '-' . $filename;

                if (
                    !Storage::disk('public')->copy(
                        $sourcePath,
                        $destination
                    )
                ) {
                    throw new RuntimeException(
                        "Unable to copy photo from field report #{$report->id}."
                    );
                }

                $copiedFiles[] = $destination;

                $sitrep->photos()->create([
                    'path' => $destination,
                    'caption' => 'Field Report #' . $report->id
                        . ' - ' . ($report->barangay ?: 'Unspecified'),
                    'sort_order' => $sortOrder,
                ]);

                $sortOrder++;
            }
        }
    }
}
