<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FieldReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BdrrmoReportWebController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $barangay = trim((string) $user->barangay);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                'in:awaiting_review,accepted,needs_correction',
            ],
        ]);

        $reports = collect();

        if ($barangay !== '') {
            $query = FieldReport::query()
                ->where('barangay', $barangay)
                ->with(['reportType', 'reporter']);

            if (! empty($filters['status'])) {
                $query->where('bdrrmo_status', $filters['status']);
            }

            if (! empty($filters['search'])) {
                $search = $filters['search'];

                $query->where(function ($q) use ($search) {
                    $q->where('location_name', 'like', "%{$search}%")
                        ->orWhere('general_area', 'like', "%{$search}%")
                        ->orWhere('location_description', 'like', "%{$search}%")
                        ->orWhereHas('reportType', function ($typeQuery) use ($search) {
                            $typeQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('reporter', function ($reporterQuery) use ($search) {
                            $reporterQuery->where('name', 'like', "%{$search}%");
                        });
                });
            }

            $reports = $query
                ->orderByRaw("
                    CASE
                        WHEN bdrrmo_status = 'awaiting_review' THEN 0
                        WHEN bdrrmo_status = 'needs_correction' THEN 1
                        WHEN bdrrmo_status = 'accepted' THEN 2
                        ELSE 3
                    END
                ")
                ->latest('created_at')
                ->paginate(15)
                ->withQueryString();
        }

        return view('bdrrmo.reports.index', [
            'user' => $user,
            'barangay' => $barangay,
            'reports' => $reports,
            'filters' => $filters,
        ]);
    }

    /**
     * Display one field report belonging to the officer's barangay.
     */
    public function show(Request $request, FieldReport $fieldReport)
    {
        $barangay = trim((string) $request->user()->barangay);

        abort_if($barangay === '', 403, 'Your account has no assigned barangay.');

        // Enforce barangay ownership before loading report details.
        $report = FieldReport::query()
            ->where('barangay', $barangay)
            ->with([
                'reportType.fields',
                'reporter',
                'values.reportField',
                'photos',
                'bdrrmoReviews.reviewer',
            ])
            ->findOrFail($fieldReport->id);

        return view('bdrrmo.reports.show', [
            'report' => $report,
            'barangay' => $barangay,
        ]);
    }

    /**
     * Accept a report or return it for correction.
     */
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

        $barangay = trim((string) $request->user()->barangay);

        abort_if($barangay === '', 403, 'Your account has no assigned barangay.');

        DB::transaction(function () use ($fieldReport, $barangay, $request, $validated) {
            // Lock the report to prevent simultaneous reviews.
            $report = FieldReport::query()
                ->where('barangay', $barangay)
                ->lockForUpdate()
                ->findOrFail($fieldReport->id);

            if ($report->bdrrmo_status !== 'awaiting_review') {
                throw ValidationException::withMessages([
                    'decision' => 'This report has already been reviewed.',
                ]);
            }

            $report->update([
                'bdrrmo_status' => $validated['decision'],
            ]);

            $report->bdrrmoReviews()->create([
                'reviewer_id' => $request->user()->id,
                'decision' => $validated['decision'],
                'remarks' => $validated['remarks'] ?? null,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('bdrrmo.reports.show', $fieldReport)
            ->with(
                'success',
                $validated['decision'] === 'accepted'
                ? 'The field report has been accepted.'
                : 'The field report has been returned for correction.'
            );
    }

    /**
     * Review multiple field reports in one action.
     */
    public function bulkReview(Request $request)
    {
        $validated = $request->validate([
            'report_ids' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'report_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:field_reports,id',
            ],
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

        $barangay = trim((string) $request->user()->barangay);

        abort_if(
            $barangay === '',
            403,
            'Your account has no assigned barangay.'
        );

        $reportIds = array_map('intval', $validated['report_ids']);

        DB::transaction(function () use ($reportIds, $barangay, $request, $validated) {
            // Lock only reports belonging to this officer's barangay.
            $reports = FieldReport::query()
                ->where('barangay', $barangay)
                ->whereIn('id', $reportIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Do not partially review a selection containing unauthorized
            // or nonexistent reports.
            if ($reports->count() !== count($reportIds)) {
                throw ValidationException::withMessages([
                    'report_ids' => 'One or more selected reports do not belong to your barangay.',
                ]);
            }

            // All selected reports must still be awaiting review.
            if (
                $reports->contains(
                    fn($report) => $report->bdrrmo_status !== 'awaiting_review'
                )
            ) {
                throw ValidationException::withMessages([
                    'report_ids' => 'Some selected reports have already been reviewed. Refresh the inbox and select reports awaiting review.',
                ]);
            }

            foreach ($reports as $report) {
                $report->update([
                    'bdrrmo_status' => $validated['decision'],
                ]);

                $report->bdrrmoReviews()->create([
                    'reviewer_id' => $request->user()->id,
                    'decision' => $validated['decision'],
                    'remarks' => $validated['remarks'] ?? null,
                    'reviewed_at' => now(),
                ]);
            }
        });

        $count = count($reportIds);

        $message = $validated['decision'] === 'accepted'
            ? "{$count} field report(s) accepted successfully."
            : "{$count} field report(s) returned for correction.";

        return redirect()
            ->route('bdrrmo.inbox')
            ->with('success', $message);
    }
}