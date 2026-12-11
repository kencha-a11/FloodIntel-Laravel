<?php

namespace App\Http\Controllers;

use App\Models\FieldReport;
use App\Models\Location;
use App\Models\ReportType;
use App\Services\FloodCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FieldReportController extends Controller
{
    /**
     * Display all available report types.
     */
    public function index()
    {
        $reportTypes = ReportType::where('is_active', true)
            ->with([
                'fields' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->get();

        return view('field-reports.index', compact('reportTypes'));
    }

    /**
     * Display the reporting form for a selected report type.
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

    public function store(Request $request, FloodCalculationService $floodService)
    {
        $validated = $request->validate([
            'client_uuid' => ['required', 'uuid', 'unique:field_reports,client_uuid'],
            'report_type_id' => ['required', 'exists:report_types,id'],
            'barangay' => [
                'required',
                'string',
                Rule::exists('locations', 'barangay')
                    ->where('municipality', 'Apalit')
                    ->where('province', 'Pampanga')
                    ->where('is_active', true),
            ],
            'location_name' => ['nullable', 'string', 'max:255'],
            'location_description' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'gps_accuracy_m' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'observed_at' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
            'field_values' => ['nullable', 'array'],
        ]);

        $reportType = ReportType::with('fields')
            ->findOrFail($validated['report_type_id']);

        if (!$reportType->is_active) {
            abort(422, 'This report type is inactive.');
        }

        // Validate dynamic fields belonging to this report type.
        $dynamicRules = [];

        foreach ($reportType->fields as $field) {
            if (!$field->is_active) {
                continue;
            }

            $rules = $field->validation_rules;

            if (is_string($rules)) {
                $rules = json_decode($rules, true);
            }

            $dynamicRules['field_values.' . $field->field_key] =
                is_array($rules) ? $rules : ['nullable'];
        }

        $request->validate($dynamicRules);

        // Reject field keys that do not belong to this report type.
        $allowedKeys = $reportType->fields
            ->where('is_active', true)
            ->pluck('field_key')
            ->all();

        $submittedKeys = array_keys(
            $request->input('field_values', []) ?? []
        );

        $unknownKeys = array_diff($submittedKeys, $allowedKeys);

        if (!empty($unknownKeys)) {
            throw ValidationException::withMessages([
                'field_values' => 'The submitted form contains invalid fields.',
            ]);
        }

        // Track uploaded Supabase files for cleanup if the transaction fails.
        $storedPhotos = [];

        try {
            DB::beginTransaction();

            $report = FieldReport::create([
                'client_uuid' => $validated['client_uuid'],
                'report_type_id' => $validated['report_type_id'],
                'reporter_id' => auth()->id(),
                'barangay' => $validated['barangay'],
                'location_name' => $validated['location_name'] ?? null,
                'location_description' => $validated['location_description'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'gps_accuracy_m' => $validated['gps_accuracy_m'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'observed_at' => $validated['observed_at'],
                'submitted_at' => now(),
                'status' => 'pending',
                'is_offline_submission' => false,
            ]);

            // Calculate flood risk.
            $riskData = $floodService->calculateRisk($report);

            // Save dynamic field values.
            foreach ($allowedKeys as $key) {
                if (!$request->has("field_values.$key")) {
                    continue;
                }

                DB::table('report_field_values')->insert([
                    'field_report_id' => $report->id,
                    'report_field_id' => $reportType->fields
                        ->firstWhere('field_key', $key)->id,
                    'value' => json_encode(
                        $request->input("field_values.$key")
                    ),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Upload photographs to private Supabase Storage.
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store(
                        'field-reports/' . $report->id,
                        'supabase'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Failed to upload a photograph to Supabase Storage.'
                        );
                    }

                    $storedPhotos[] = [
                        'disk' => 'supabase',
                        'path' => $path,
                    ];

                    DB::table('field_report_photos')->insert([
                        'field_report_id' => $report->id,
                        'disk' => 'supabase',
                        'file_path' => $path,
                        'original_filename' => $photo->getClientOriginalName(),
                        'mime_type' => $photo->getMimeType(),
                        'file_size' => $photo->getSize(),
                        'latitude' => null,
                        'longitude' => null,
                        'captured_at' => null,
                        'is_primary' => $index === 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Record report submission activity.
            DB::table('field_report_updates')->insert([
                'field_report_id' => $report->id,
                'updated_by' => auth()->id(),
                'update_type' => 'submitted',
                'previous_status' => null,
                'new_status' => 'pending',
                'remarks' => 'Report submitted for verification.',
                'metadata' => json_encode([
                    'photo_count' => count($storedPhotos),
                    'flood_intel' => $riskData,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('field-reports.show', $report->id)
                ->with('success', 'Field report submitted successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();

            // Remove uploaded files if database operations fail.
            foreach ($storedPhotos as $storedPhoto) {
                Storage::disk($storedPhoto['disk'])
                    ->delete($storedPhoto['path']);
            }

            throw $e;
        }
    }


    /**
     * Display a submitted report.
     */
    public function show(FieldReport $fieldReport)
    {
        $fieldReport->load([
            'reportType.fields',
            'values.field',
            'photos',
        ]);

        return view('field-reports.show', compact('fieldReport'));
    }
}
