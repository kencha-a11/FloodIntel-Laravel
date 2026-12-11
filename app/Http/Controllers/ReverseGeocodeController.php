<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ReverseGeocodeController extends Controller
{
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $latitude = (float) $validated['lat'];
        $longitude = (float) $validated['lon'];

        $cacheKey = 'reverse-geocode:' .
            round($latitude, 5) . ':' .
            round($longitude, 5);

        $result = Cache::remember(
            $cacheKey,
            now()->addDays(7),
            function () use ($latitude, $longitude) {
                $response = Http::withHeaders([
                    'User-Agent' => config(
                        'services.nominatim.user_agent',
                        'FloodIntel/1.0'
                    ),
                ])->timeout(10)->get(
                        'https://nominatim.openstreetmap.org/reverse',
                        [
                            'lat' => $latitude,
                            'lon' => $longitude,
                            'format' => 'jsonv2',
                            'addressdetails' => 1,
                            'zoom' => 18,
                        ]
                    );

                if (!$response->successful()) {
                    throw new \RuntimeException(
                        'The address lookup service is unavailable.'
                    );
                }

                return $response->json();
            }
        );

        $address = $result['address'] ?? [];

        $detectedBarangay =
            $address['suburb']
            ?? $address['village']
            ?? $address['neighbourhood']
            ?? $address['quarter']
            ?? $address['hamlet']
            ?? null;

        $municipality =
            $address['municipality']
            ?? $address['town']
            ?? $address['city']
            ?? null;

        $province =
            $address['province']
            ?? $address['county']
            ?? $address['state_district']
            ?? null;

        $location = null;

        // Only match when the geocoder identifies Apalit and Pampanga.
        if (
            $detectedBarangay &&
            $municipality &&
            $province &&
            mb_strtolower($municipality) === 'apalit' &&
            mb_strtolower($province) === 'pampanga'
        ) {
            $location = Location::query()
                ->where('is_active', true)
                ->where('municipality', 'Apalit')
                ->where('province', 'Pampanga')
                ->whereRaw(
                    'LOWER(barangay) = ?',
                    [mb_strtolower($detectedBarangay)]
                )
                ->first();
        }

        return response()->json([
            'display_name' => $result['display_name'] ?? null,

            'location' => $location ? [
                'id' => $location->id,
                'barangay' => $location->barangay,
                'municipality' => $location->municipality,
                'province' => $location->province,
            ] : null,
        ]);
    }
}