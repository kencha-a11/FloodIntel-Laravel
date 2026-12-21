<?php

namespace App\Http\Controllers\Api;

use App\Models\FieldReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;

class MapApiController extends Controller
{
    private const OBSERVATION_WINDOW_HOURS = 24;

    private const DEM_SOUTH = 14.9241666667;

    private const DEM_NORTH = 14.9847222222;

    private const DEM_WEST = 120.7272222222;

    private const DEM_EAST = 120.8730555556;

    public function data(): JsonResponse
    {
        $now = now();
        $observationCutoff = $now->copy()->subHours(
            self::OBSERVATION_WINDOW_HOURS
        );

        $fieldReports = FieldReport::query()
            ->where('status', 'verified')
            ->whereHas('reportType', function ($query) {
                $query->where('slug', 'flood-situation-report');
            })
            ->whereBetween('observed_at', [$observationCutoff, $now])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [self::DEM_SOUTH, self::DEM_NORTH])
            ->whereBetween('longitude', [self::DEM_WEST, self::DEM_EAST])
            ->with(['values.reportField'])
            ->latest('observed_at')
            ->latest('id')
            ->get()
            ->map(function (FieldReport $report) {
                $fieldValues = $report->values
                    ->filter(fn ($value) => $value->reportField)
                    ->mapWithKeys(fn ($value) => [
                        $value->reportField->field_key => $value->value,
                    ]);

                return [
                    'id' => $report->id,
                    'barangay' => $report->barangay,
                    'location_name' => $report->location_name,
                    'latitude' => (float) $report->latitude,
                    'longitude' => (float) $report->longitude,
                    'gps_accuracy_m' => $report->gps_accuracy_m !== null
                        ? (float) $report->gps_accuracy_m
                        : null,
                    'observed_at' => $report->observed_at?->toIso8601String(),
                    'water_depth_m' => $this->getWaterDepth($report, $report->values),
                    'field_values' => $fieldValues->all(),
                ];
            });

        $barangaySummaries = $fieldReports
            ->groupBy(fn ($report) => $report->barangay)
            ->map(function (Collection $reports) {
                $latestReport = $reports->first();

                $depths = $reports
                    ->map(fn ($report) => $this->getWaterDepth($report, $report->values)
                    )
                    ->filter(fn (?float $depth) => $depth !== null);

                $maximumDepth = $depths->max();

                return [
                    'verified_report_count' => $reports->count(),
                    'latest_observed_depth_m' => is_numeric($this->getWaterDepth($latestReport, $latestReport->values))
                        ? (float) $this->getWaterDepth($latestReport, $latestReport->values)
                        : null,
                    'maximum_observed_depth_m' => is_numeric($maximumDepth) ? (float) $maximumDepth : null,
                    'last_observed_at' => $latestReport->observed_at?->toIso8601String(),
                    'condition' => $this->depthCondition(is_numeric($maximumDepth) ? (float) $maximumDepth : null),
                ];
            })
            ->all();

        return response()->json([
            'fieldReports' => $fieldReports,
            'barangaySummaries' => $barangaySummaries,
        ]);
    }

    private function getWaterDepth(FieldReport $report, $values): ?float
    {
        $floodDepth = is_numeric($values->get('flood_depth_m')) ? $values->get('flood_depth_m') : null;
        $waterDepth = is_numeric($values->get('water_depth_m')) ? $values->get('water_depth_m') : null;
        $reportDepth = is_numeric($report->water_depth_m) ? $report->water_depth_m : null;

        $depths = array_filter([$floodDepth, $waterDepth, $reportDepth]);
        $depths = array_values($depths);

        return count($depths) > 0 ? array_values($depths)[0] : null;
    }

    private function depthCondition(?float $depth): array
    {
        if ($depth === null || $depth < 0) {
            return ['key' => 'no_depth_recorded', 'label' => 'No Depth Recorded', 'color' => '#9c27b0', 'fill_color' => '#f3e8ff'];
        }

        if ($depth === 0.0) {
            return ['key' => 'no_standing_floodwater', 'label' => 'No Standing Floodwater', 'color' => '#9ca3af', 'fill_color' => '#d1d5db'];
        }

        if ($depth <= 0.30) {
            return ['key' => 'shallow_flooding', 'label' => 'Shallow Flooding', 'color' => '#facc15', 'fill_color' => '#fef9c3'];
        }

        if ($depth <= 0.60) {
            return ['key' => 'moderate_flooding', 'label' => 'Moderate Flooding', 'color' => '#f97316', 'fill_color' => '#ffedd5'];
        }

        if ($depth <= 1.00) {
            return ['key' => 'deep_flooding', 'label' => 'Deep Flooding', 'color' => '#ef4444', 'fill_color' => '#fee2e2'];
        }

        return ['key' => 'very_deep_flooding', 'label' => 'Very Deep Flooding', 'color' => '#991b1b', 'fill_color' => '#fecaca'];
    }
}

