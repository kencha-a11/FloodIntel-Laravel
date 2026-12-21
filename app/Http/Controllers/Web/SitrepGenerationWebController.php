<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BdrrmoSitrep;
use App\Services\Sitrep\SitrepGenerationService;
use Illuminate\Http\Request;
use Throwable;

class SitrepGenerationWebController extends Controller
{
    public function create()
    {
        $barangaySitreps = BdrrmoSitrep::query()
            ->where('status', 'approved')
            ->with('creator')
            ->withCount('fieldReports')
            ->orderBy('barangay')
            ->orderByDesc('submitted_at')
            ->get();

        return view('sitrep.generate', compact('barangaySitreps'));
    }

    public function store(
        Request $request,
        SitrepGenerationService $generationService
    ) {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:500'],

            'as_of' => ['required', 'date'],

            'bdrrmo_sitrep_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'bdrrmo_sitrep_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:bdrrmo_sitreps,id',
            ],
        ]);

        try {
            $sitrep = $generationService->generate($validated);

            return redirect()
                ->route('sitreps.show', $sitrep)
                ->with('success', 'Municipal SitRep generated successfully.');

        } catch (\RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'generation' => $exception->getMessage(),
                ]);

        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'generation' => 'SitRep generation failed. Please check the application logs.',
                ]);
        }
    }
}
