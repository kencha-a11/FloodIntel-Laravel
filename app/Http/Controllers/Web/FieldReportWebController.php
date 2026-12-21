<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\FieldReports\StoreFieldReportRequest;
use App\Models\FieldReport;
use App\Models\Location;
use App\Models\ReportType;
use App\Services\FieldReports\FieldReportSubmissionService;
use App\Services\FieldReports\FieldReportValueService;
use App\Services\FieldReports\FieldReportPhotoService;
use App\Services\FloodCalculationService;
use App\Services\FieldReports\FieldReportActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class FieldReportWebController extends Controller
{
    /**
     * Display the field reporting dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        $reportsQuery = FieldReport::query();

        if ($user->role === 'field_reporter') {
            $reportsQuery->where('reporter_id', $user->id);
        }

        $totalReports = (clone $reportsQuery)->count();

        $awaitingReview = (clone $reportsQuery)
            ->where('status', 'pending')
            ->count();

        $acceptedReports = (clone $reportsQuery)
            ->where('status', 'verified')
            ->count();

        $reportsThisWeek = (clone $reportsQuery)
            ->where('submitted_at', '>=', now()->startOfWeek())
            ->count();

        $recentReports = (clone $reportsQuery)
            ->with('reportType')
            ->latest('submitted_at')
            ->latest('id')
            ->take(8)
            ->get();

        $reportTypes = ReportType::where('is_active', true)
            ->with([
                'fields' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->get();


        return view('field-reports.index', compact(
            'reportTypes',
            'totalReports',
            'awaitingReview',
            'acceptedReports',
            'reportsThisWeek',
            'recentReports'
        ));
    }

    /**
     * Display the reporting form.
     */
    public function create(ReportType $reportType)
    {
        abort_unless($reportType->is_active, 404);

        $reportType->load([
            'fields' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            },
        ]);

        $locations = Location::query()
            ->where('is_active', true)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->orderBy('barangay')
            ->get();

        return view('field-reports.create', compact(
            'reportType',
            'locations'
        ));
    }

    /**
     * Save a submitted field report.
     */
    public function store(
        StoreFieldReportRequest $request,
        FieldReportSubmissionService $submissionService
    ) {
        $report = $submissionService->submit(
            $request,
            $request->validated()
        );

        return redirect()
            ->route('field-reports.show', $report->id)
            ->with('success', 'Field report submitted successfully.');
    }

    /**
     * Display a submitted report.
     */
    public function show(FieldReport $fieldReport)
    {
        if (
            auth()->user()->role === 'field_reporter' &&
            $fieldReport->reporter_id !== auth()->id()
        ) {
            abort(403, 'You are not authorized to view this report.');
        }

        $fieldReport->load([
            'reportType.fields',
            'values.reportField',
            'photos',
        ]);

        return view('field-reports.show', compact('fieldReport'));
    }

    /**
     * Display the edit form for a field report.
     */
    public function edit(FieldReport $fieldReport)
    {
        $this->ensureReportEditable($fieldReport);

        $fieldReport->load([
            'reportType.fields' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            },
            'values.reportField',
            'photos',
        ]);

        $reportType = $fieldReport->reportType;

        abort_unless($reportType && $reportType->is_active, 404);

        $locations = Location::query()
            ->where('is_active', true)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->orderBy('barangay')
            ->get();

        // Convert saved dynamic field values into a field_key => value array.
        $existingFieldValues = $fieldReport->values
            ->filter(fn ($value) => $value->reportField !== null)
            ->mapWithKeys(fn ($value) => [
                $value->reportField->field_key => $value->value,
            ])
            ->all();

        return view('field-reports.edit', compact(
            'fieldReport',
            'reportType',
            'locations',
            'existingFieldValues'
        ));
    }

    /**
     * Ensure the authenticated reporter owns the report
     * and that BDRRMO has not approved it.
     */
    private function ensureReportEditable(FieldReport $fieldReport): void
    {
        abort_unless(
            auth()->user()->role === 'field_reporter'
                && $fieldReport->reporter_id === auth()->id(),
            403,
            'You are not authorized to modify this report.'
        );

        abort_if(
            in_array(
                $fieldReport->bdrrmo_status,
                ['accepted', 'approved', 'in_sitrep'],
                true
            ),
            403,
            'This report has been approved by BDRRMO and can no longer be edited or deleted.'
        );
    }

    /**
     * Delete a field report owned by the authenticated reporter.
     */
    public function destroy(FieldReport $fieldReport)
    {
        $this->ensureReportEditable($fieldReport);

        DB::transaction(function () use ($fieldReport) {
            $report = FieldReport::query()
                ->whereKey($fieldReport->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureReportEditable($report);

            $report->delete();
        });

        return redirect()
            ->route('field-reports.index')
            ->with('success', 'Field report deleted successfully.');
    }

    public function update(
        StoreFieldReportRequest $request,
        FieldReport $fieldReport,
        FieldReportValueService $valueService,
        FieldReportPhotoService $photoService
    ) {
        $this->ensureReportEditable($fieldReport);

        $validated = $request->validated();

        $newPhotos = [];
        $oldPhotos = [];

        try {
            DB::transaction(function () use (
                $fieldReport,
                $validated,
                $request,
                $valueService,
                $photoService,
                &$newPhotos,
                &$oldPhotos
            ) {
                $fieldReport = FieldReport::query()
                    ->lockForUpdate()
                    ->findOrFail($fieldReport->id);

                $this->ensureReportEditable($fieldReport);

                $reportType = ReportType::with('fields')
                    ->where('is_active', true)
                    ->findOrFail($validated['report_type_id']);

                $fieldReport->update([
                    'report_type_id' => $reportType->id,
                    'barangay' => $validated['barangay'] ?? null,
                    'location_name' => $validated['location_name'] ?? null,
                    'location_description' =>
                        $validated['location_description'] ?? null,
                    'general_area' => $validated['general_area'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'gps_accuracy_m' => $validated['gps_accuracy_m'] ?? null,
                    'observed_at' => $validated['observed_at'],
                    'remarks' => $validated['remarks'] ?? null,
                    'client_uuid' => $validated['client_uuid'],
                ]);

                $valueService->replace(
                    $fieldReport,
                    $reportType,
                    $validated['field_values'] ?? []
                );

                // Replace photos only when new photos are uploaded.
                if ($request->hasFile('photos')) {
                    $oldPhotos = $fieldReport->photos
                        ->map(fn ($photo) => [
                            'disk' => $photo->disk,
                            'path' => $photo->file_path,
                        ])
                        ->all();

                    $fieldReport->photos()->delete();

                    $newPhotos = $photoService->store(
                        $fieldReport,
                        $request
                    );
                }
            });

            // Delete old Supabase objects only after the DB transaction succeeds.
            foreach ($oldPhotos as $photo) {
                Storage::disk($photo['disk'])->delete($photo['path']);
            }

            return redirect()
                ->route('field-reports.show', $fieldReport->id)
                ->with('success', 'Field report updated successfully.');
        } catch (\Throwable $exception) {
            // Remove newly uploaded files if the DB update fails.
            if (!empty($newPhotos)) {
                $photoService->cleanup($newPhotos);
            }

            throw $exception;
        }
    }
}