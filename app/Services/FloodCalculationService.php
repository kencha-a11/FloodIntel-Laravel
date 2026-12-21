<?php

namespace App\Services;

use App\Models\FieldReport;

class FloodCalculationService
{
    public function __construct(
        protected DemElevationService $demService
    ) {
    }

    public function calculateRisk(FieldReport $report): array
    {
        if ($report->reportType?->slug !== 'flood-situation-report') {
            return [
                'barangay' => $report->barangay,
                'base_elevation' => null,
                'reported_depth' => null,
                'absolute_water_level' => null,
                'risk_level' => 'not_applicable',
                'color' => 'gray',
                'error' => null,
            ];
        }

        if (empty($report->barangay)) {
            return $this->unknownRisk(
                null,
                $report->water_depth_m,
                'Barangay information is unavailable.'
            );
        }

        if ($report->water_depth_m === null) {
            return $this->unknownRisk(
                $report->barangay,
                null,
                'Flood depth is not available for this report.'
            );
        }

        if (
            $report->latitude === null ||
            $report->longitude === null
        ) {
            return $this->unknownRisk(
                $report->barangay,
                $report->water_depth_m,
                'GPS coordinates are unavailable. Ground elevation cannot be determined.'
            );
        }

        $groundElevation = $this->demService->getElevation(
            (float) $report->latitude,
            (float) $report->longitude
        );

        if ($groundElevation === null) {
            return $this->unknownRisk(
                $report->barangay,
                $report->water_depth_m,
                'DEM elevation data is unavailable at the reported GPS coordinates.'
            );
        }

        $reportedDepth = (float) $report->water_depth_m;

        /*
         * Absolute water level is ground elevation plus
         * the reported flood depth.
         */
        $absoluteWaterLevel = $groundElevation + $reportedDepth;

        /*
         * Flood risk thresholds are applied to flood depth,
         * not absolute ground elevation.
         */
        $riskLevel = 'low';
        $color = 'green';

        if ($reportedDepth >= 3.5) {
            $riskLevel = 'severe';
            $color = 'red';
        } elseif ($reportedDepth >= 2.0) {
            $riskLevel = 'high';
            $color = 'orange';
        } elseif ($reportedDepth >= 1.0) {
            $riskLevel = 'moderate';
            $color = 'yellow';
        }

        return [
            'barangay' => $report->barangay,

            // Retain this key for compatibility with existing code.
            'base_elevation' => $groundElevation,

            'reported_depth' => $reportedDepth,

            'absolute_water_level' => round(
                $absoluteWaterLevel,
                2
            ),

            'risk_level' => $riskLevel,
            'color' => $color,
            'error' => null,
        ];
    }

    private function unknownRisk(
        ?string $barangay,
        mixed $reportedDepth,
        string $error
    ): array {
        return [
            'barangay' => $barangay,
            'base_elevation' => null,
            'reported_depth' => $reportedDepth,
            'absolute_water_level' => null,
            'risk_level' => 'unknown',
            'color' => 'gray',
            'error' => $error,
        ];
    }
}