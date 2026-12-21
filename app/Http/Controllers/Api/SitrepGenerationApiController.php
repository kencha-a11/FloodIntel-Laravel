<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class SitrepGenerationApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'available',
            'message' => 'SitRep generation endpoint available',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:500'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
        ]);

        return response()->json([
            'status' => 'validation_passed',
            'validated_data' => $validated,
            'message' => 'Request validated successfully',
        ]);
    }
}
