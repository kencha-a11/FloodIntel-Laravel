<?php

namespace App\Services;

use App\Models\Location;
use App\Models\FieldReport;

class FloodCalculationService
{
    /**
     * Calculate the absolute water level and determine the risk status.
     */
    public function calculateRisk(FieldReport $report): array
    {
        // 1. Get the location (barangay) where the report was submitted
        $location = Location::where('barangay', $report->barangay)
            ->where('municipality', 'Apalit')
            ->first();

        // If we don't have elevation data for this barangay, we can't calculate.
        if (!$location || $location->base_elevation_m === null) {
            return [
                'error' => 'Missing elevation data for ' . $report->barangay,
                'risk_level' => 'unknown'
            ];
        }

        // 2. Absolute Water Level = Ground Elevation + Reported Water Depth
        $baseElevation = (float) $location->base_elevation_m;
        $reportedDepth = (float) $report->water_depth_m; // Assuming this is required in your form

        $absoluteWaterLevel = $baseElevation + $reportedDepth;

        // 3. Determine Risk Level based on the absolute water level
        // You can adjust these thresholds based on your local government's standards.
        $riskLevel = 'low';
        $color = 'green';

        if ($absoluteWaterLevel >= 3.5) {
            $riskLevel = 'severe';
            $color = 'red';
        } elseif ($absoluteWaterLevel >= 2.0) {
            $riskLevel = 'high';
            $color = 'orange';
        } elseif ($absoluteWaterLevel >= 1.0) {
            $riskLevel = 'moderate';
            $color = 'yellow';
        }

        return [
            'barangay' => $location->barangay,
            'base_elevation' => $baseElevation,
            'reported_depth' => $reportedDepth,
            'absolute_water_level' => round($absoluteWaterLevel, 2),
            'risk_level' => $riskLevel,
            'color' => $color,
            'error' => null
        ];
    }
}
