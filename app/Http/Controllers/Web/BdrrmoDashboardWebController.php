<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BdrrmoSitrep;
use App\Models\FieldReport;
use Illuminate\Http\Request;

class BdrrmoDashboardWebController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $barangay = trim((string) $user->barangay);

        $stats = [
            'sitreps_sent' => 0,
            'total_inbox' => 0,
            'awaiting_review' => 0,
            'accepted' => 0,
            'needs_correction' => 0,
        ];

        $recentReports = collect();

        if ($barangay !== '') {

            // Reports belonging only to the officer's barangay.
            $reportQuery = FieldReport::query()
                ->where('barangay', $barangay);

            // SitReps submitted for this barangay.
            $stats['sitreps_sent'] = BdrrmoSitrep::query()
                ->where('barangay', $barangay)
                ->whereNotNull('submitted_at')
                ->count();

            // Total incoming reports.
            $stats['total_inbox'] = (clone $reportQuery)->count();

            // Report status counts.
            $stats['awaiting_review'] = (clone $reportQuery)
                ->where('bdrrmo_status', 'awaiting_review')
                ->count();

            $stats['accepted'] = (clone $reportQuery)
                ->where('bdrrmo_status', 'accepted')
                ->count();

            $stats['needs_correction'] = (clone $reportQuery)
                ->where('bdrrmo_status', 'needs_correction')
                ->count();

            // Show incoming reports, prioritizing those awaiting review.
            $recentReports = (clone $reportQuery)
                ->with([
                    'reportType',
                    'reporter',
                ])
                ->orderByRaw("
                    CASE
                        WHEN bdrrmo_status = 'awaiting_review' THEN 0
                        ELSE 1
                    END
                ")
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('bdrrmo.dashboard', compact(
            'user',
            'barangay',
            'stats',
            'recentReports'
        ));
    }
}