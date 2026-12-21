<?php

namespace App\Http\Controllers\Api;

use App\Models\WeatherObservation;

class WeatherApiController extends Controller
{
    public function index()
    {
        $latestObservation = WeatherObservation::query()
            ->where('source', 'open-meteo')
            ->latest('observed_at')
            ->first();

        if (! $latestObservation) {
            return response()->json([
                'status' => 'no_data',
                'message' => 'No weather observations found',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'latest_observation' => [
                'observed_at' => $latestObservation->observed_at,
                'temperature_celsius' => $latestObservation->temperature_celsius,
                'rainfall_mm' => $latestObservation->rainfall_mm,
                'relative_humidity_percent' => $latestObservation->relative_humidity_percent,
            ],
        ]);
    }

    public function range(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = WeatherObservation::query()
            ->where('source', 'open-meteo');

        if ($startDate) {
            $query->where('observed_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('observed_at', '<=', $endDate);
        }

        $observations = $query->latest('observed_at')
            ->take(100)
            ->get(['observed_at', 'temperature_celsius', 'rainfall_mm', 'relative_humidity_percent']);

        return response()->json([
            'status' => 'success',
            'observations' => $observations,
        ]);
    }
}
