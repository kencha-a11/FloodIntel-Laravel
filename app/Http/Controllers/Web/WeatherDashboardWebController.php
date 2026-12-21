<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\WeatherObservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WeatherDashboardWebController extends Controller
{
    private const TIMEZONE = 'Asia/Manila';

    public function index(Request $request)
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $timezone = self::TIMEZONE;

        // Get the latest imported weather observation.
        $latestObservation = WeatherObservation::query()
            ->where('source', 'open-meteo')
            ->latest('observed_at')
            ->first();

        // Use the latest available data instead of today's date.
        $defaultEndDate = $latestObservation
            ? $latestObservation->observed_at
                ->copy()
                ->setTimezone($timezone)
            : Carbon::now($timezone);

        $endDate = isset($validated['end_date'])
            ? Carbon::createFromFormat('Y-m-d', $validated['end_date'], $timezone)
            : $defaultEndDate->copy();

        $startDate = isset($validated['start_date'])
            ? Carbon::createFromFormat('Y-m-d', $validated['start_date'], $timezone)
            : $endDate->copy()->subDays(29);

        $startUtc = $startDate->copy()->startOfDay()->utc();
        $endUtc = $endDate->copy()->endOfDay()->utc();

        $baseQuery = WeatherObservation::query()
            ->where('source', 'open-meteo')
            ->whereBetween('observed_at', [$startUtc, $endUtc]);

        $statistics = (clone $baseQuery)
            ->selectRaw('
                COUNT(*) as total_observations,
                COALESCE(SUM(rainfall_mm), 0) as total_rainfall,
                AVG(rainfall_mm) as average_rainfall,
                MAX(rainfall_mm) as maximum_rainfall,
                AVG(temperature_celsius) as average_temperature,
                AVG(relative_humidity_percent) as average_humidity
            ')
            ->first();

        // Keep the hourly chart manageable for long date ranges.
        // It displays the latest 744 observations (approximately 31 days).
        $hourlyRows = (clone $baseQuery)
            ->orderByDesc('observed_at')
            ->limit(744)
            ->get([
                'observed_at',
                'rainfall_mm',
                'temperature_celsius',
                'relative_humidity_percent',
            ])
            ->reverse()
            ->values();

        $hourlyLabels = $hourlyRows->map(
            fn ($row) => $row->observed_at
                ->copy()
                ->setTimezone($timezone)
                ->format('M d, h:i A')
        );

        $hourlyRainfall = $hourlyRows->pluck('rainfall_mm');
        $hourlyTemperature = $hourlyRows->pluck('temperature_celsius');
        $hourlyHumidity = $hourlyRows->pluck('relative_humidity_percent');

        // SQLite date grouping, shifted from UTC to Philippine time.
        $dailyRows = (clone $baseQuery)
            ->selectRaw("
                strftime('%Y-%m-%d', datetime(observed_at, '+8 hours')) as period,
                SUM(rainfall_mm) as rainfall
            ")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $monthlyRows = (clone $baseQuery)
            ->selectRaw("
                strftime('%Y-%m', datetime(observed_at, '+8 hours')) as period,
                SUM(rainfall_mm) as rainfall
            ")
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        return view('weather-history.index', [
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'timezone' => $timezone,

            'statistics' => $statistics,

            'hourlyLabels' => $hourlyLabels,
            'hourlyRainfall' => $hourlyRainfall,
            'hourlyTemperature' => $hourlyTemperature,
            'hourlyHumidity' => $hourlyHumidity,

            'dailyLabels' => $dailyRows->pluck('period'),
            'dailyRainfall' => $dailyRows->pluck('rainfall'),

            'monthlyLabels' => $monthlyRows->pluck('period'),
            'monthlyRainfall' => $monthlyRows->pluck('rainfall'),

            'hourlyChartStart' => $hourlyRows->first()?->observed_at
                ?->copy()->setTimezone($timezone)->format('M d, Y h:i A'),

            'hourlyChartEnd' => $hourlyRows->last()?->observed_at
                ?->copy()->setTimezone($timezone)->format('M d, Y h:i A'),

            'latestObservation' => $latestObservation,
        ]);
    }
}
