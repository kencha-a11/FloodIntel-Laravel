<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use RuntimeException;

class FieldReportValueMapper
{
    public function extract(FieldReport $report): array
    {
        return $report->values
            ->filter(fn ($value) => $value->reportField !== null)
            ->mapWithKeys(function ($value) {
                $storedValue = $value->value;

                if (is_string($storedValue)) {
                    $decoded = json_decode($storedValue, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        $storedValue = $decoded;
                    }
                }

                return [$value->reportField->field_key => $storedValue];
            })
            ->all();
    }

    public function number(mixed $value, string $field, int $reportId, bool $required = false): ?float
    {
        if ($value === null || $value === '') {
            if ($required) {
                throw new RuntimeException("Field '{$field}' is missing in field report #{$reportId}.");
            }

            return null;
        }

        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
            throw new RuntimeException("Field '{$field}' has an invalid value in field report #{$reportId}.");
        }

        return (float) $value;
    }

    public function integer(mixed $value, string $field, int $reportId, bool $required = false): ?int
    {
        $number = $this->number($value, $field, $reportId, $required);

        if ($number === null) {
            return null;
        }

        if (floor($number) !== $number) {
            throw new RuntimeException("Field '{$field}' must be a whole number in field report #{$reportId}.");
        }

        if ($number > 4294967295) {
            throw new RuntimeException("Field '{$field}' exceeds the supported range in field report #{$reportId}.");
        }

        return (int) $number;
    }

    public function text(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return implode(', ', array_map('strval', $value));
        }

        return trim((string) $value) ?: null;
    }

    public function appendRemark(array &$remarks, string $label, mixed $value): void
    {
        $value = $this->text($value);

        if ($value !== null) {
            $remarks[] = $label . ': ' . $value;
        }
    }
}
