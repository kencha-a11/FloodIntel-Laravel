<?php

namespace App\Http\Controllers\Api;

use App\Models\FieldReport;
use App\Models\Location;
use App\Models\ReportType;
use App\Services\FloodCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FieldReportApiController extends Controller
{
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

        return response()->json($reportTypes);
    }

    public function create(ReportType $reportType)
    {
        abort_unless($reportType->is_active, 404);

        return response()->json([
            'reportType' => $reportType,
            'locations' => Location::query()
                ->where('is_active', true)
                ->where('municipality', 'Apalit')
                ->where('province', 'Pampanga')
                ->orderBy('barangay')
                ->get(['id', 'barangay']),
        ]);
    }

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
                    ->where('province', 'Pampanga'),
            ],
            'location_name' => ['nullable', 'string', 'max:255'],
            'location_description' => ['nullable', 'string', 'max:2000'],
            'general_area' => ['required', 'string', 'max:255'],
            'latitude' => [
                'nullable',
                'required_with:longitude',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'nullable',
                'required_with:latitude',
                'numeric',
                'between:-180,180',
            ],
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

        if (! $reportType->is_active) {
            return response()->json(['error' => 'This report type is inactive.'], 422);
        }

        $dynamicRules = [];

        foreach ($reportType->fields as $field) {
            if (! $field->is_active) {
                continue;
            }

            $rules = $field->validation_rules;

            if (is_string($rules)) {
                $rules = json_decode($rules, true);
            }

            $dynamicRules['field_values.'.$field->field_key] =
                is_array($rules) ? $rules : ['nullable'];
        }

        $request->validate($dynamicRules);

        $allowedKeys = $reportType->fields
            ->where('is_active', true)
            ->pluck('field_key')
            ->all();

        $submittedKeys = array_keys(
            $request->input('field_values', []) ?? []
        );

        $unknownKeys = array_diff($submittedKeys, $allowedKeys);

        if (! empty($unknownKeys)) {
            return response()->json(['error' => 'The submitted form contains invalid fields.'], 422);
        }

        $storedPhotos = [];

        try {
            DB::beginTransaction();

            $report = FieldReport::create([
                'client_uuid' => $validated['client_uuid'],
                'report_type_id' => $validated['report_type_id'],
                'reporter_id' => auth()->id(),
                'barangay' => $validated['barangay'] ?? null,
                'location_name' => $validated['location_name'] ?? null,
                'location_description' => $validated['location_description'] ?? null,
                'general_area' => $validated['general_area'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'gps_accuracy_m' => $validated['gps_accuracy_m'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'observed_at' => $validated['observed_at'],
                'submitted_at' => now(),
                'status' => 'pending',
                'is_offline_submission' => false,
            ]);

            $riskData = $floodService->calculateRisk($report);

            foreach ($allowedKeys as $key) {
                if (! $request->has("field_values.$key")) {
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

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store(
                        'field-reports/'.$report->id,
                        'supabase'
                    );

                    if (! $path) {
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

            return response()->json([
                'success' => 'Field report submitted successfully.',
                'reportId' => $report->id,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            foreach ($storedPhotos as $storedPhoto) {
                Storage::disk($storedPhoto['disk'])
                    ->delete($storedPhoto['path']);
            }

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(FieldReport $fieldReport)
    {
        $fieldReport->load([
            'reportType.fields',
            'values.field',
            'photos',
        ]);

        return response()->json($fieldReport);
    }
}
