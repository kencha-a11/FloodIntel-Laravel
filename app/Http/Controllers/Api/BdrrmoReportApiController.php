<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BdrrmoReportApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->barangay) {
            return response()->json([
                'message' => 'Your account has no barangay assigned.',
            ], 422);
        }

        $reports = FieldReport::query()
            ->where('barangay', $user->barangay)
            ->with([
                'reportType',
                'reporter',
                'values.reportField',
                'photos',
            ])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('bdrrmo_status', $request->status);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('location_name', 'like', "%{$search}%")
                        ->orWhere('general_area', 'like', "%{$search}%")
                        ->orWhere('location_description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15);

        return response()->json($reports);
    }

    public function show(Request $request, FieldReport $fieldReport)
    {
        if ($fieldReport->barangay !== $request->user()->barangay) {
            return response()->json([
                'message' => 'This report does not belong to your barangay.',
            ], 403);
        }

        $fieldReport->load([
            'reportType',
            'reporter',
            'values.reportField',
            'photos',
            'bdrrmoReviews.reviewer',
        ]);

        return response()->json([
            'report' => $fieldReport,
            'bdrrmo_status' => $fieldReport->bdrrmo_status,
        ]);
    }

    public function review(Request $request, FieldReport $fieldReport)
    {
        $validated = $request->validate([
            'decision' => [
                'required',
                'in:accepted,needs_correction',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:5000',
                'required_if:decision,needs_correction',
            ],
        ]);

        $user = $request->user();

        if ($fieldReport->barangay !== $user->barangay) {
            return response()->json([
                'message' => 'You cannot review reports from another barangay.',
            ], 403);
        }

        $result = DB::transaction(function () use ($fieldReport, $validated, $user) {
            $report = FieldReport::whereKey($fieldReport->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($report->barangay !== $user->barangay) {
                return 'forbidden';
            }

            if ($report->bdrrmo_status !== 'awaiting_review') {
                return 'already_reviewed';
            }

            $report->update([
                'bdrrmo_status' => $validated['decision'],
            ]);

            $report->bdrrmoReviews()->create([
                'reviewer_id' => $user->id,
                'decision' => $validated['decision'],
                'remarks' => $validated['remarks'] ?? null,
                'reviewed_at' => now(),
            ]);

            return 'success';
        });

        if ($result === 'forbidden') {
            return response()->json([
                'message' => 'You cannot review reports from another barangay.',
            ], 403);
        }

        if ($result === 'already_reviewed') {
            return response()->json([
                'message' => 'This report has already been reviewed.',
            ], 409);
        }

        return response()->json([
            'message' => 'Report review saved successfully.',
            'bdrrmo_status' => $validated['decision'],
        ]);
    }
}
