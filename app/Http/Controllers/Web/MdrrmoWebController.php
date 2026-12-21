<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BdrrmoSitrep;
use App\Models\FieldReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MdrrmoWebController extends Controller
{
    public function index()
    {
        $reports = $this->getMunicipalReports();

        $priorityReports = $reports
            ->filter(
                fn ($report) => $report['evacuationNeeded']
                    || $report['vulnerableResidents'] === 'Present'
            )
            ->sortByDesc(fn ($report) => $report['waterLevelCm'] ?? -1)
            ->values();

        $deepestReports = $reports
            ->filter(fn ($report) => $report['waterLevelCm'] !== null)
            ->sortByDesc('waterLevelCm')
            ->take(5)
            ->values();

        $mapReports = $this->getMapReports($reports);

        $statistics = [
            'total' => $reports->count(),

            'today' => $reports->filter(
                fn ($report) => $report['submittedAt'] !== null
                    && Carbon::createFromTimestampMs(
                        $report['submittedAt']
                    )->isToday()
            )->count(),

            'evacuation' => $reports->where('evacuationNeeded', true)->count(),

            'vulnerable' => $reports
                ->where('vulnerableResidents', 'Present')
                ->count(),

            'mapped' => $mapReports->count(),

            'awaitingReview' => $reports
                ->where('bdrrmoStatus', 'awaiting_review')->count(),

            'accepted' => $reports
                ->where('bdrrmoStatus', 'accepted')->count(),

            'needsCorrection' => $reports
                ->where('bdrrmoStatus', 'needs_correction')->count(),
        ];

        return view('mdrrmo.index', compact(
            'reports',
            'statistics',
            'priorityReports',
            'deepestReports',
            'mapReports'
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

        return view('mdrrmo.show', compact('fieldReport', 'floodIntel'));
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
                'metadata' => [],
            ]);
        });

        return redirect()
            ->route('mdrrmo.show', $fieldReport)
            ->with('success', 'Field report successfully '.$validated['decision'].'.');
    }

    /**
     * Normalize JSON field values.
     *
     * The database column is JSON, but individual values may be
     * strings, numbers, booleans, or arrays.
     */
    private function normalizeFieldValue($value): mixed
    {
        if (is_array($value)) {
            return $value['value'] ?? $value;
        }

        return $value;
    }

    /**
     * Convert supported water-depth fields into centimeters.
     */
    private function getWaterLevelCm(FieldReport $report, $fields): ?float
    {
        $reportType = strtolower($report->reportType?->name ?? '');

        // Flood Situation Report: already recorded in centimeters.
        if (array_key_exists('water_level_cm', $fields->all())) {
            return $this->numericValue($fields->get('water_level_cm'));
        }

        // Water Level Monitoring: recorded in meters.
        if (array_key_exists('water_level_m', $fields->all())) {
            $value = $this->numericValue($fields->get('water_level_m'));

            return $value !== null ? $value * 100 : null;
        }

        // Flood Incident: recorded in meters.
        if (array_key_exists('flood_depth_m', $fields->all())) {
            $value = $this->numericValue($fields->get('flood_depth_m'));

            return $value !== null ? $value * 100 : null;
        }

        // Use the top-level field only as a fallback for supported depth reports.
        if (
            str_contains($reportType, 'water level')
            || str_contains($reportType, 'flood incident')
            || str_contains($reportType, 'flood situation')
        ) {
            $value = $this->numericValue($report->water_depth_m);

            return $value !== null ? $value * 100 : null;
        }

        return null;
    }

    /**
     * Safely convert a value into a numeric measurement.
     */
    private function numericValue($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * Interpret Yes/No values.
     */
    private function isYes($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return strtolower(trim((string) $value)) === 'yes';
    }

    /**
     * Determine whether vulnerable residents are present.
     */
    private function getVulnerableResidents($fields): string
    {
        $value = $fields->get('vulnerable_residents');

        if ($value !== null && $value !== '') {
            $normalized = strtolower(trim((string) $value));

            if ($normalized === 'present') {
                return 'Present';
            }

            if ($normalized === 'none') {
                return 'None';
            }

            if ($normalized === 'unknown') {
                return 'Unknown';
            }
        }

        // Evacuation and Rescue report.
        $vulnerablePersons = $fields->get('vulnerable_persons');

        if ($vulnerablePersons !== null && $vulnerablePersons !== '') {
            if (is_numeric($vulnerablePersons)) {
                return (float) $vulnerablePersons > 0 ? 'Present' : 'None';
            }

            if (strtolower(trim((string) $vulnerablePersons)) !== 'none') {
                return 'Present';
            }
        }

        // Affected Population Assessment report.
        $vulnerableCounts = [
            'children_count',
            'senior_citizens_count',
            'pwd_count',
            'bedridden_count',
        ];

        foreach ($vulnerableCounts as $key) {
            $count = $this->numericValue($fields->get($key));

            if ($count !== null && $count > 0) {
                return 'Present';
            }
        }

        return 'None';
    }

    /**
     * Prefer the dynamic affected-family field when the top-level
     * count is zero or unavailable.
     */
    private function getAffectedFamilies(FieldReport $report, $fields): int
    {
        $topLevel = (int) ($report->affected_families ?? 0);

        $dynamic = $this->numericValue(
            $fields->get('estimated_affected_families')
            ?? $fields->get('affected_families')
        );

        if ($topLevel > 0) {
            return $topLevel;
        }

        return $dynamic !== null ? (int) $dynamic : 0;
    }

    private function getMunicipalReports()
    {
        return FieldReport::with([
            'reportType',
            'reporter',
            'values.reportField',
            'photos',
        ])
            ->latest('submitted_at')
            ->get()
            ->map(function ($report) {
                $fields = $report->values->mapWithKeys(function ($fieldValue) {
                    $key = $fieldValue->reportField?->field_key;

                    if (! $key) {
                        return [];
                    }

                    return [
                        $key => $this->normalizeFieldValue($fieldValue->value),
                    ];
                });

                $waterLevelCm = $this->getWaterLevelCm($report, $fields);

                $submittedAt = $report->submitted_at ?: $report->observed_at;

                $reporterBarangay = $report->reporter_barangay
                    ?: $report->reporter?->barangay;

                $evacuationValue = $fields->get('evacuation_needed')
                    ?? $fields->get('assistance_needed');

                return [
                    'id' => $report->id,
                    'clientUuid' => $report->client_uuid,

                    'location' => $report->location_name
                        ?: $report->general_area
                        ?: 'Unknown location',

                    'landmark' => $report->location_description
                        ?: $fields->get('situation_description')
                        ?: $fields->get('affected_area_description')
                        ?: $fields->get('water_level_observation')
                        ?: '',

                    'barangay' => $report->barangay,

                    'reporter' => [
                        'name' => $report->reporter?->name ?? 'Unknown reporter',
                        'barangay' => $reporterBarangay,
                        'assignedBarangay' => $reporterBarangay,
                    ],

                    'reportType' => $report->reportType?->name
                        ?? 'Unknown report type',

                    'dateLabel' => $submittedAt
                        ? $submittedAt->format('M d, Y h:i A')
                        : 'Date unavailable',

                    'submittedAt' => $submittedAt
                        ? $submittedAt->getTimestamp() * 1000
                        : null,

                    'waterLevel' => $waterLevelCm !== null
                        ? number_format($waterLevelCm, 2).' cm'
                        : 'Not recorded',

                    'waterLevelCm' => $waterLevelCm,

                    'latitude' => $report->latitude !== null
                        ? (float) $report->latitude
                        : null,

                    'longitude' => $report->longitude !== null
                        ? (float) $report->longitude
                        : null,

                    'evacuationNeeded' => $this->isYes($evacuationValue),

                    'vulnerableResidents' => $this->getVulnerableResidents($fields),

                    'affectedFamilies' => $this->getAffectedFamilies(
                        $report,
                        $fields
                    ),

                    'waterFlow' => $fields->get('water_flow'),

                    'waterCondition' => $fields->get('water_condition')
                        ?? $fields->get('flood_condition'),

                    'bdrrmoStatus' => $report->bdrrmo_status,
                    'status' => $report->status,
                    'remarks' => $report->remarks,
                    'fields' => $fields->all(),
                    'photos' => $report->photos,
                ];
            });
    }

    private function getMapReports($reports)
    {
        return $reports->filter(function ($report) {

            $latitude = $report['latitude'] ?? null;
            $longitude = $report['longitude'] ?? null;
            $depth = $report['waterLevelCm'] ?? null;

            $bdrrmoStatus = $report['bdrrmoStatus'] ?? null;

            // Only include reports that are eligible for operational mapping.
            $allowedStatuses = [
                'awaiting_review',
                'accepted',
                'in_sitrep',
            ];

            if (! in_array($bdrrmoStatus, $allowedStatuses, true)) {
                return false;
            }

            // Map reports with valid GPS coordinates.
            // Flood depth is optional and only affects marker color/details.
            return is_numeric($latitude)
                && is_numeric($longitude)
                && is_finite((float) $latitude)
                && is_finite((float) $longitude)
                && (float) $latitude >= -90
                && (float) $latitude <= 90
                && (float) $longitude >= -180
                && (float) $longitude <= 180;

        })->values();
    }

    public function map()
    {
        $reports = $this->getMunicipalReports();
        $mapReports = $this->getMapReports($reports);

        $mapPoints = $mapReports->map(function ($report) {
            return [
                'id' => $report['id'],
                'location' => $report['location'],
                'landmark' => $report['landmark'],
                'barangay' => $report['barangay'],
                'bdrrmoStatus' => $report['bdrrmoStatus'] ?? null,
                'reporter' => $report['reporter']['name'] ?? 'Unknown',
                'reportType' => $report['reportType'],
                'waterLevel' => $report['waterLevel'],
                'waterLevelCm' => $report['waterLevelCm'] !== null ? (float) $report['waterLevelCm'] : null,
                'latitude' => (float) $report['latitude'],
                'longitude' => (float) $report['longitude'],
                'dateLabel' => $report['dateLabel'],
                'photos' => collect($report['photos'] ?? [])
                    ->map(fn ($photo) => $photo->photo_url)
                    ->filter()
                    ->values()
                    ->all(),
            ];
        })->values();

        // Unique barangays represented by mapped reports.
        $barangays = $mapPoints
            ->pluck('barangay')
            ->filter(fn ($value) => filled($value))
            ->unique()
            ->sort()
            ->values();

        // Unique report types represented by mapped reports.
        $reportTypes = $mapPoints
            ->pluck('reportType')
            ->filter(fn ($value) => filled($value))
            ->unique()
            ->sort()
            ->values();

        return view('mdrrmo.map', compact(
            'mapReports',
            'mapPoints',
            'barangays',
            'reportTypes'
        ));
    }

    public function sitreps()
    {
        $sitreps = BdrrmoSitrep::with([
            'creator',
            'reviewer',
            'fieldReports.reporter',
            'fieldReports.reportType',
        ])
            ->latest()
            ->paginate(15);

        return view('mdrrmo.sitreps', compact('sitreps'));
    }

    public function showSitrep(BdrrmoSitrep $bdrrmoSitrep)
    {
        $sitrep = BdrrmoSitrep::with([
            'creator',
            'reviewer',
            'fieldReports.reporter',
            'fieldReports.reportType',
            'fieldReports.values.reportField',
            'fieldReports.photos',
        ])->findOrFail($bdrrmoSitrep->id);

        return view('mdrrmo.sitreps.show', compact('sitrep'));
    }

    public function evacuations()
    {
        $reports = $this->getMunicipalReports()
            ->filter(fn ($report) => $report['evacuationNeeded'])
            ->sortByDesc('submittedAt')
            ->values();

        return view('mdrrmo.priority.evacuations', compact('reports'));
    }

    public function vulnerableResidents()
    {
        $reports = $this->getMunicipalReports()
            ->filter(
                fn ($report) => $report['vulnerableResidents'] === 'Present'
            )
            ->sortByDesc('submittedAt')
            ->values();

        return view(
            'mdrrmo.priority.vulnerable-residents',
            compact('reports')
        );
    }

    public function deepestLocations()
    {
        $reports = $this->getMunicipalReports()
            ->filter(fn ($report) => $report['waterLevelCm'] !== null)
            ->sortByDesc('waterLevelCm')
            ->values();

        return view(
            'mdrrmo.priority.deepest-locations',
            compact('reports')
        );
    }

    /**
     * Review a barangay SitRep submitted by BDRRMO.
     */
    public function reviewSitrep(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,needs_revision'],
            'remarks' => [
                'nullable',
                'required_if:decision,needs_revision',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use ($validated, $bdrrmoSitrep) {
            $sitrep = BdrrmoSitrep::whereKey($bdrrmoSitrep->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($sitrep->status, ['submitted', 'resubmitted'], true)) {
                abort(422, 'This barangay SitRep has already been reviewed.');
            }

            $sitrep->update([
                'status' => $validated['decision'],
                'review_remarks' => $validated['decision'] === 'needs_revision'
                    ? $validated['remarks']
                    : null,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('mdrrmo.sitreps')
            ->with(
                'success',
                $validated['decision'] === 'approved'
                ? 'Barangay SitRep approved successfully.'
                : 'Barangay SitRep returned for revision.'
            );
    }
}





