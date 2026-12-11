<?php

namespace App\Http\Controllers;

use App\Services\SitrepGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SitrepGenerationController extends Controller
{
    public function create()
    {
        return view('sitrep.generate');
    }

    public function store(
        Request $request,
        SitrepGenerationService $generator
    ) {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:500'],
            'start_at' => ['required', 'date'],
            'end_at' => [
                'required',
                'date',
                'after_or_equal:start_at',
            ],
        ]);

        try {
            $sitrep = $generator->generate($validated);

            return redirect()
                ->route('sitreps.preview', $sitrep)
                ->with('success', 'SitRep draft generated successfully.');
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['generation' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Log::error('SitRep generation failed.', [
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'generation' => 'SitRep generation failed. Check the Laravel log for details.',
                ]);
        }
    }
}