<?php

namespace App\Http\Controllers;

use App\Models\FieldReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommandCenterController extends Controller
{
    public function index()
    {
        $statistics = [
            'total' => FieldReport::count(),
            'pending' => FieldReport::where('status', 'pending')->count(),
            'verified' => FieldReport::where('status', 'verified')->count(),
            'rejected' => FieldReport::where('status', 'rejected')->count(),
        ];

        // Your existing pagination for the sidebar
        $pendingReports = FieldReport::with([
            'reportType',
            'reporter',
            'photos',
        ])
            ->where('status', 'pending')
            ->latest('submitted_at')
            ->paginate(10);

        // NEW: Fetch all reports that have coordinates to plot on the map
        // We pull both pending and verified so the officer sees the full picture
        $mapReports = FieldReport::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('id', 'latitude', 'longitude', 'barangay', 'status', 'water_depth_m')
            ->latest('submitted_at')
            ->get();

        return view('command-center.index', compact(
            'statistics',
            'pendingReports',
            'mapReports' // <-- Pass this to the view
        ));
    }

    public function show(FieldReport $fieldReport)
    {
        $fieldReport->load([
            'reportType',
            'reporter',
            'values.reportField', // Ensures we see the dynamic form data
            'photos',
            'reviews.reviewer',
            'updates.updater',
        ]);

        // Support both array-cast metadata and legacy JSON strings.
        $latestUpdate = $fieldReport->updates
            ->sortByDesc('created_at')
            ->first();

        $metadata = $latestUpdate?->metadata ?? [];

        if (is_string($metadata)) {
            $metadata = json_decode($metadata, true);
        }

        if (! is_array($metadata)) {
            $metadata = [];
        }

        $floodIntel = $metadata['flood_intel'] ?? null;

        return view('command-center.show', compact('fieldReport', 'floodIntel'));
    }

    public function review(Request $request, FieldReport $fieldReport)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:verified,rejected'],
            'remarks' => [
                'nullable',
                'string',
                'required_if:decision,rejected',
                'max:5000',
            ],
        ]);

        if ($fieldReport->status !== 'pending') {
            return back()->with(
                'error',
                'This report has already been reviewed.'
            );
        }

        DB::transaction(function () use ($fieldReport, $validated) {
            $previousStatus = $fieldReport->status;
            $newStatus = $validated['decision'];

            $fieldReport->update([
                'status' => $newStatus,
            ]);

            $fieldReport->reviews()->create([
                'reviewer_id' => null,
                'decision' => $newStatus,
                'remarks' => $validated['remarks'] ?? null,
                'reviewed_at' => now(),
            ]);

            $fieldReport->updates()->create([
                'updated_by' => null,
                'update_type' => 'status_change',
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'remarks' => $validated['remarks'] ?? null,
                'metadata' => [
                    'source' => 'command_center',
                ],
            ]);
        });

        return redirect()
            ->route('command-center.show', $fieldReport)
            ->with('success', 'Field report successfully '.$validated['decision'].'.');
    }
}
