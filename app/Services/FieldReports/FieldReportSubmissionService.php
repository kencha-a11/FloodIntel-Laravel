<?php

namespace App\Services\FieldReports;

use App\Models\FieldReport;
use App\Models\Location;
use App\Models\ReportType;
use App\Services\FloodCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FieldReportSubmissionService
{
    public function __construct(
        protected FloodCalculationService $floodService,
        protected FieldReportPhotoService $photoService,
        protected FieldReportValueService $valueService,
        protected FieldReportActivityService $activityService
    ) {
    }

    public function submit(
        Request $request,
        array $validated,
    ): FieldReport {
        $user = $request->user();

        if (!$user || $user->role !== 'field_reporter') {
            abort(403, 'Only field reporters can submit field reports.');
        }

        $reporterBarangay = $user->barangay;

        if (!filled($reporterBarangay)) {
            abort(
                422,
                'Your account has no assigned barangay. Contact your BDRRMO officer.'
            );
        }

        $assignmentExists = Location::query()
            ->where('barangay', $reporterBarangay)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->where('is_active', true)
            ->exists();

        if (!$assignmentExists) {
            abort(
                422,
                'Your assigned barangay is invalid or inactive. Contact your BDRRMO officer.'
            );
        }

        $incidentBarangay = filled($validated['barangay'] ?? null)
            ? $validated['barangay']
            : $reporterBarangay;

        $incidentLocationExists = Location::query()
            ->where('barangay', $incidentBarangay)
            ->where('municipality', 'Apalit')
            ->where('province', 'Pampanga')
            ->where('is_active', true)
            ->exists();

        if (!$incidentLocationExists) {
            abort(422, 'The selected incident barangay is invalid or inactive.');
        }

        $reportType = ReportType::query()
            ->where('is_active', true)
            ->with([
                'fields' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->findOrFail($validated['report_type_id']);

        $fieldValues = $validated['field_values'] ?? [];

        $storedPhotos = [];

        try {
            return DB::transaction(function () use ($request, $validated, $reportType, $fieldValues, $reporterBarangay, $incidentBarangay, $user, &$storedPhotos) {
                /*
                 * Only Flood Situation Report has a flood-depth
                 * measurement used by the flood risk calculation.
                 *
                 * The new field is already expressed in meters.
                 */
                $waterDepthMeters = null;

                if (
                    $reportType->slug === 'flood-situation-report'
                    && isset($fieldValues['flood_depth_m'])
                ) {
                    $waterDepthMeters = (float) $fieldValues['flood_depth_m'];
                }

                $report = FieldReport::create([
                    'client_uuid' => $validated['client_uuid'],
                    'report_type_id' => $reportType->id,
                    'reporter_id' => $user->id,

                    'reporter_barangay' => $reporterBarangay,
                    'barangay' => $incidentBarangay,

                    'location_name' => $validated['location_name'] ?? null,
                    'location_description' => $validated['location_description'] ?? null,

                    'general_area' => $validated['general_area'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'gps_accuracy_m' => $validated['gps_accuracy_m'] ?? null,

                    'water_depth_m' => $waterDepthMeters,

                    'remarks' => $validated['remarks'] ?? null,
                    'observed_at' => $validated['observed_at'],
                    'submitted_at' => now(),

                    'status' => 'pending',
                    'is_offline_submission' => false,
                ]);

                /*
                 * A missing water depth produces an unknown risk
                 * instead of incorrectly calculating a zero-depth risk.
                 */
                $riskData = $this->floodService->calculateRisk($report);

                $this->valueService->store(
                    $report,
                    $reportType,
                    $fieldValues
                );

                $storedPhotos = $this->photoService->store(
                    $report,
                    $request
                );

                $this->activityService->recordSubmission(
                    $report,
                    $user->id,
                    count($storedPhotos),
                    $riskData
                );

                return $report;
            });
        } catch (\Throwable $exception) {
            $this->photoService->cleanup($storedPhotos);

            throw $exception;
        }
    }
}