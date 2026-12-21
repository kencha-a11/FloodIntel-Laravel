<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReverseGeocodeService;
use Illuminate\Http\Request;

class ReverseGeocodeWebController extends Controller
{
    public function __invoke(
        Request $request,
        ReverseGeocodeService $geocoder
    ) {
        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lon' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $result = $geocoder->lookup(
            (float) $validated['lat'],
            (float) $validated['lon']
        );

        $location = $geocoder->findApalitLocation($result);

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
