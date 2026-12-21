<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BdrrmoSitrep;
use App\Models\FieldReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BdrrmoSitrepApiController extends Controller
{
    public function index(Request $request)
    {
        $sitreps = BdrrmoSitrep::query()
            ->where('barangay', $request->user()->barangay)
            ->with('creator:id,name')
            ->withCount('fieldReports')
            ->latest()
            ->paginate(15);

        return response()->json($sitreps);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_ids' => ['required', 'array', 'min:1'],
            'report_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:field_reports,id',
            ],
            'families' => ['nullable', 'integer', 'min:0'],
            'worst_level' => ['nullable', 'string', 'max:100'],
            'evacuation_needed' => ['required', 'boolean'],
            'evacuation_status' => ['nullable', 'string', 'max:100'],
            'vulnerable_residents' => ['nullable', 'integer', 'min:0'],
            'narrative' => ['required', 'string', 'min:20', 'max:10000'],
        ]);

        $user = $request->user();

        if (! $user->barangay) {
            return response()->json([
                'message' => 'Your account has no barangay assigned.',
            ], 422);
        }

        $sitrep = DB::transaction(function () use ($validated, $user) {
            $reports = FieldReport::query()
                ->whereIn('id', $validated['report_ids'])
                ->lockForUpdate()
                ->get();

            if ($reports->count() !== count($validated['report_ids'])) {
                abort(422, 'One or more selected reports could not be found.');
            }

            foreach ($reports as $report) {
                if ($report->barangay !== $user->barangay) {
                    abort(403, 'All reports must belong to your barangay.');
                }

                if ($report->bdrrmo_status !== 'accepted') {
                    abort(422, 'Only accepted reports can be included in a SitRep.');
                }
            }

            $reference = 'BDRRMO-'.now()->format('Ymd').'-'.
                Str::upper(Str::random(6));

            $sitrep = BdrrmoSitrep::create([
                'reference' => $reference,
                'barangay' => $user->barangay,
                'created_by' => $user->id,
                'report_count' => $reports->count(),
                'families' => $validated['families']
                    ?? $reports->sum('affected_families'),
                'worst_level' => $validated['worst_level'] ?? null,
                'evacuation_needed' => $validated['evacuation_needed'],
                'evacuation_status' => $validated['evacuation_status'] ?? null,
                'vulnerable_residents' => $validated['vulnerable_residents'] ?? 0,
                'narrative' => $validated['narrative'],
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            $sitrep->fieldReports()->attach($reports->modelKeys());

            FieldReport::whereIn('id', $reports->modelKeys())
                ->update([
                    'bdrrmo_status' => 'in_sitrep',
                ]);

            return $sitrep;
        });

        return response()->json([
            'message' => 'BDRRMO SitRep endorsed successfully.',
            'sitrep' => $sitrep->load('fieldReports'),
        ], 201);
    }

    public function show(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        if ($bdrrmoSitrep->barangay !== $request->user()->barangay) {
            return response()->json([
                'message' => 'You cannot access another barangay SitRep.',
            ], 403);
        }

        return response()->json([
            'sitrep' => $bdrrmoSitrep->load([
                'creator:id,name',
                'fieldReports.reportType',
                'fieldReports.reporter',
                'fieldReports.photos',
            ]),
        ]);
    }
}
