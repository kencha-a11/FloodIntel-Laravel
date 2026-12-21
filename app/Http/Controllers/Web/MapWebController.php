<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class MapWebController extends Controller
{
    private const OBSERVATION_WINDOW_HOURS = 24;

    private const DEM_SOUTH = 14.9241666667;

    private const DEM_NORTH = 14.9847222222;

    private const DEM_WEST = 120.7272222222;

    private const DEM_EAST = 120.8730555556;

    public function index(): View
    {
        return view('map.index', $this->mapData());
    }

    public function data(): JsonResponse
    {
        return response()->json($this->mapData())
            ->header('Cache-Control', 'no-store');
    }

    /**
     * @return array{
     *     fieldReports: Collection,
     *     barangaySummaries: array,
     *     lastUpdatedAt: string
     * }
     */
    private function mapData(): array
    {
        $now = now();
        $observationCutoff = $now->copy()->subHours(
            self::OBSERVATION_WINDOW_HOURS
        );

        return [
            'fieldReports' => $this->fieldReports(
                $observationCutoff,
                $now
            ),
            'barangaySummaries' => $this->buildBarangaySummaries(
                $observationCutoff,
                $now
            ),
            'lastUpdatedAt' => $now->toIso8601String(),
        ];
    }

    private function fieldReports(Carbon $cutoff, Carbon $now): Collection
    {
        // Only verified flood-incident reports observed in the rolling
        // 24-hour window and mapped inside the DEM become markers.
        return FieldReport::query()
            ->where('status', 'verified')
            ->whereHas('reportType', function ($query) {
                $query->where('slug', 'flood-situation-report');
            })
            ->whereBetween('observed_at', [$cutoff, $now])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [self::DEM_SOUTH, self::DEM_NORTH])
            ->whereBetween('longitude', [self::DEM_WEST, self::DEM_EAST])
            ->with(['values.reportField'])
            ->latest('observed_at')
            ->latest('id')
            ->get()
            ->map(function (FieldReport $report) {
                $fieldValues = $this->fieldValues($report);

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
                    'water_depth_m' => $this->waterDepth(
                        $report,
                        $fieldValues
                    ),
                    'field_values' => $fieldValues,
                ];
            });
    }

    private function fieldValues(FieldReport $report): Collection
    {
        return $report->values
            ->filter(fn ($value) => $value->reportField)
            ->mapWithKeys(fn ($value) => [
                $value->reportField->field_key => $value->value,
            ]);
    }

    private function waterDepth(
        FieldReport $report,
        Collection $fieldValues
    ): ?float {
        // Support current dynamic fields and older stored reports.
        $waterDepth = $fieldValues->get('flood_depth_m')
            ?? $fieldValues->get('water_depth_m')
            ?? $report->water_depth_m;

        return is_numeric($waterDepth)
            ? (float) $waterDepth
            : null;
    }

    /**
     * GeoJSON names may contain suffixes such as "(Pob.)".
     */
    private function normalizeBarangayName(?string $barangay): string
    {
        $normalized = mb_strtolower(trim((string) $barangay));

        return (string) preg_replace(
            '/\s*\([^)]*\)\s*$/u',
            '',
            $normalized
        );
    }

    private function buildBarangaySummaries(Carbon $cutoff, Carbon $now): array
    {
        $incidents = FieldReport::query()
            ->where('status', 'verified')
            ->whereHas('reportType', function ($query) {
                $query->where('slug', 'flood-situation-report');
            })
            ->whereBetween('observed_at', [$cutoff, $now])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [self::DEM_SOUTH, self::DEM_NORTH])
            ->whereBetween('longitude', [self::DEM_WEST, self::DEM_EAST])
            ->with(['values.reportField'])
            ->latest('observed_at')
            ->latest('id')
            ->get();

        return $incidents
            ->groupBy(
                fn (FieldReport $report) => $this->normalizeBarangayName(
                    $report->barangay
                )
            )
            ->map(function (Collection $reports) {
                $latestReport = $reports->first();

                $depths = $reports
                    ->map(fn (FieldReport $report) => $this->waterDepth(
                        $report,
                        $this->fieldValues($report)
                    )
                    )
                    ->filter(fn (?float $depth) => $depth !== null);

                $maximumDepth = $depths->max();

                return [
                    'verified_report_count' => $reports->count(),

                    'latest_observed_depth_m' => $this->waterDepth(
                        $latestReport,
                        $this->fieldValues($latestReport)
                    ),

                    'maximum_observed_depth_m' => $maximumDepth,

                    'last_observed_at' => $latestReport
                        ->observed_at
                        ?->toIso8601String(),

                    'condition' => $this->depthCondition(
                        $maximumDepth !== null ? (float) $maximumDepth : null
                    ),
                ];
            })
            ->all();
    }

    /**
     * @return array{key: string, label: string, color: string, fill_color: string}
     */
    private function depthCondition(?float $depth): array
    {
        if ($depth === null || $depth < 0) {
            return [
                'key' => 'no_depth_recorded',
                'label' => 'No Depth Recorded',
                'color' => '#9c27b0',
                'fill_color' => '#f3e8ff',
            ];
        }

        if ($depth === 0.0) {
            return [
                'key' => 'no_standing_floodwater',
                'label' => 'No Standing Floodwater',
                'color' => '#9ca3af',
                'fill_color' => '#d1d5db',
            ];
        }

        if ($depth <= 0.30) {
            return [
                'key' => 'shallow_flooding',
                'label' => 'Shallow Flooding',
                'color' => '#facc15',
                'fill_color' => '#fef9c3',
            ];
        }

        if ($depth <= 0.60) {
            return [
                'key' => 'moderate_flooding',
                'label' => 'Moderate Flooding',
                'color' => '#f97316',
                'fill_color' => '#ffedd5',
            ];
        }

        if ($depth <= 1.00) {
            return [
                'key' => 'deep_flooding',
                'label' => 'Deep Flooding',
                'color' => '#ef4444',
                'fill_color' => '#fee2e2',
            ];
        }

        return [
            'key' => 'very_deep_flooding',
            'label' => 'Very Deep Flooding',
            'color' => '#991b1b',
            'fill_color' => '#fecaca',
        ];
    }
}

