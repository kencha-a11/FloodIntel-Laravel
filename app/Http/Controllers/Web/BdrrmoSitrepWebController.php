<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BdrrmoSitrep;
use App\Models\FieldReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BdrrmoSitrepWebController extends Controller
{
    /**
     * Display SitReps belonging to the officer's barangay.
     */
    public function index(Request $request)
    {
        $barangay = $request->user()->barangay;

        abort_if(! $barangay, 403, 'Your account has no assigned barangay.');

        $sitreps = BdrrmoSitrep::query()
            ->where('barangay', $barangay)
            ->with('creator:id,name')
            ->withCount('fieldReports')
            ->latest()
            ->paginate(15);

        return view('bdrrmo.sitreps.index', compact('sitreps'));
    }

    /**
     * Display accepted field reports available for a new SitRep.
     */
    public function create(Request $request)
    {
        $barangay = $request->user()->barangay;

        abort_if(! $barangay, 403, 'Your account has no assigned barangay.');

        $reports = FieldReport::query()
            ->where('barangay', $barangay)
            ->where('bdrrmo_status', 'accepted')
            ->whereDoesntHave('bdrrmoSitreps')
            ->with(['reportType', 'reporter'])
            ->latest('observed_at')
            ->get();

        return view('bdrrmo.sitreps.create', compact('reports'));
    }

    /**
     * Create and submit a barangay SitRep.
     */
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

        abort_if(! $user->barangay, 403, 'Your account has no assigned barangay.');

        $sitrep = DB::transaction(function () use ($validated, $user) {

            // Lock selected reports to prevent concurrent submissions.
            $reports = FieldReport::query()
                ->whereIn('id', $validated['report_ids'])
                ->lockForUpdate()
                ->get();

            if ($reports->count() !== count($validated['report_ids'])) {
                throw ValidationException::withMessages([
                    'report_ids' => 'One or more selected reports could not be found.',
                ]);
            }

            foreach ($reports as $report) {

                // Prevent cross-barangay reporting.
                if ($report->barangay !== $user->barangay) {
                    abort(403, 'You cannot include reports from another barangay.');
                }

                // Only accepted reports may be included.
                if ($report->bdrrmo_status !== 'accepted') {
                    throw ValidationException::withMessages([
                        'report_ids' => 'Only accepted field reports can be included in a SitRep.',
                    ]);
                }

                // Prevent reports from being included more than once.
                if ($report->bdrrmoSitreps()->exists()) {
                    throw ValidationException::withMessages([
                        'report_ids' => 'One or more selected reports are already included in a SitRep.',
                    ]);
                }
            }

            $reference = 'BDRRMO-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));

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

            // Attach the selected field reports.
            $sitrep->fieldReports()->attach($reports->modelKeys());

            // Mark the reports as already included in a SitRep.
            FieldReport::whereIn('id', $reports->modelKeys())
                ->update(['bdrrmo_status' => 'in_sitrep']);

            return $sitrep;
        });

        return redirect()
            ->route('bdrrmo.sitreps.show', $sitrep)
            ->with('success', 'Barangay SitRep submitted successfully.');
    }

    /**
     * Display one SitRep and its attached field reports.
     */
    public function show(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        abort_unless(
            $bdrrmoSitrep->barangay === $request->user()->barangay,
            403,
            'You cannot access another barangay SitRep.'
        );

        $bdrrmoSitrep->load([
            'creator:id,name',
            'fieldReports.reportType',
            'fieldReports.reporter',
            'fieldReports.photos',
        ]);

        return view('bdrrmo.sitreps.show', [
            'sitrep' => $bdrrmoSitrep,
        ]);
    }

    /**
     * Display the revision form for a returned SitRep.
     */
    public function edit(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        abort_unless(
            $bdrrmoSitrep->barangay === $request->user()->barangay,
            403,
            'You cannot edit another barangay SitRep.'
        );

        abort_unless(
            $bdrrmoSitrep->status === 'needs_revision',
            403,
            'Only SitReps returned for revision can be edited.'
        );

        return view('bdrrmo.sitreps.edit', [
            'sitrep' => $bdrrmoSitrep,
        ]);
    }

    /**
     * Update and resubmit an existing SitRep.
     */
    public function update(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        $validated = $request->validate([
            'families' => ['nullable', 'integer', 'min:0'],
            'worst_level' => ['nullable', 'string', 'max:100'],
            'evacuation_needed' => ['required', 'boolean'],
            'evacuation_status' => ['nullable', 'string', 'max:100'],
            'vulnerable_residents' => ['nullable', 'integer', 'min:0'],
            'narrative' => ['required', 'string', 'min:20', 'max:10000'],
        ]);

        DB::transaction(function () use ($request, $bdrrmoSitrep, $validated) {

            $sitrep = BdrrmoSitrep::query()
                ->whereKey($bdrrmoSitrep->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $sitrep->barangay === $request->user()->barangay,
                403,
                'You cannot edit another barangay SitRep.'
            );

            abort_unless(
                $sitrep->status === 'needs_revision',
                403,
                'This SitRep is no longer awaiting revision.'
            );

            $sitrep->update([
                'families' => $validated['families'] ?? 0,
                'worst_level' => $validated['worst_level'] ?? null,
                'evacuation_needed' => $validated['evacuation_needed'],
                'evacuation_status' => $validated['evacuation_status'] ?? null,
                'vulnerable_residents' => $validated['vulnerable_residents'] ?? 0,
                'narrative' => $validated['narrative'],

                'status' => 'resubmitted',
                'resubmitted_at' => now(),
                'submitted_at' => now(),
            ]);
        });

        return redirect()
            ->route('bdrrmo.sitreps.show', $bdrrmoSitrep)
            ->with('success', 'SitRep revised and resubmitted successfully.');
    }

    /**
     * Soft-delete a barangay SitRep.
     *
     * Approved SitReps cannot be deleted.
     * Attached field reports are released back to accepted status.
     */
    public function destroy(Request $request, BdrrmoSitrep $bdrrmoSitrep)
    {
        DB::transaction(function () use ($request, $bdrrmoSitrep) {

            $sitrep = BdrrmoSitrep::query()
                ->whereKey($bdrrmoSitrep->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent deleting another barangay's SitRep.
            abort_unless(
                $sitrep->barangay === $request->user()->barangay,
                403,
                'You cannot delete another barangay SitRep.'
            );

            // Approved SitReps are protected.
            abort_if(
                $sitrep->status === 'approved',
                403,
                'Approved SitReps cannot be deleted.'
            );

            // Lock attached reports before releasing them.
            $reports = $sitrep->fieldReports()
                ->lockForUpdate()
                ->get();

            // Soft-delete the SitRep.
            $sitrep->delete();

            // Release reports so they can be used in another SitRep.
            foreach ($reports as $report) {
                if ($report->bdrrmo_status === 'in_sitrep') {
                    $report->update([
                        'bdrrmo_status' => 'accepted',
                    ]);
                }
            }
        });

        return redirect()
            ->route('bdrrmo.sitreps.index')
            ->with('success', 'SitRep deleted successfully. Its field reports are available for a new SitRep.');
    }
}