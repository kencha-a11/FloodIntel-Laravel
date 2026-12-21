<?php

namespace App\Services;

use App\Models\Location;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ReverseGeocodeService
{
    public function lookup(float $latitude, float $longitude): array
    {
        $cacheKey = 'reverse-geocode:'.
            round($latitude, 5).':'.
            round($longitude, 5);

        return Cache::remember(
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

                if (! $response->successful()) {
                    throw new \RuntimeException(
                        'The address lookup service is unavailable.'
                    );
                }

                return $response->json() ?? [];
            }
        );
    }

    public function findApalitLocation(array $result): ?Location
    {
        $address = $result['address'] ?? [];

        $barangay =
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

        if (
            ! $barangay ||
            ! $municipality ||
            ! $province ||
            mb_strtolower($municipality) !== 'apalit' ||
            mb_strtolower($province) !== 'pampanga'
        ) {
            return null;
        }

        return Location::query()
            ->where('is_active', true)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->whereRaw(
                'LOWER(barangay) = ?',
                [mb_strtolower($barangay)]
            )
            ->first();
    }
}
