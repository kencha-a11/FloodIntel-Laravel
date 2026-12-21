<?php

namespace App\Services\FieldReports;

use App\Models\FieldReport;
use App\Models\ReportType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FieldReportValueService
{
    public function store(
        FieldReport $report,
        ReportType $reportType,
        array $values
    ): void {
        $allowedFields = $reportType->fields
            ->where('is_active', true)
            ->keyBy('field_key');

        $records = [];

        foreach ($values as $key => $value) {
            $field = $allowedFields->get($key);

            if (!$field) {
                throw ValidationException::withMessages([
                    "field_values.{$key}" =>
                        "The field '{$key}' is not valid for this report type.",
                ]);
            }

            if ($value === null || $value === '') {
                continue;
            }

            $normalizedValue = $this->normalizeValue(
                $field->input_type,
                $value,
                $key
            );

            $records[] = [
                'field_report_id' => $report->id,
                'report_field_id' => $field->id,
                'value' => json_encode(
                    $normalizedValue,
                    JSON_THROW_ON_ERROR
                ),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($records)) {
            DB::table('report_field_values')->insert($records);
        }
    }

    /**
     * Normalize submitted values according to their field type.
     */
    private function normalizeValue(
        string $inputType,
        mixed $value,
        string $fieldKey
    ): mixed {
        switch ($inputType) {
            case 'number':
                if (!is_numeric($value)) {
                    throw ValidationException::withMessages([
                        "field_values.{$fieldKey}" =>
                            'This field must contain a valid number.',
                    ]);
                }

                return (float) $value;

            case 'checkbox':
                return filter_var(
                    $value,
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                ) ?? false;

            case 'text':
            case 'textarea':
            case 'select':
            case 'email':
            case 'tel':
            case 'date':
            case 'time':
            case 'datetime-local':
            default:
                return (string) $value;
        }
    }

    /**
     * Replace all submitted values for an existing field report.
     */
    public function replace(
        FieldReport $report,
        ReportType $reportType,
        array $values
    ): void {
        DB::table('report_field_values')
            ->where('field_report_id', $report->id)
            ->delete();

        $this->store($report, $reportType, $values);
    }
}