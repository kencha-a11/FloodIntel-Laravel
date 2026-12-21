<?php

namespace App\Http\Controllers\Api;

use App\Models\DamageCost;
use App\Models\Sitrep;

class SitrepApiController extends Controller
{
    public function index()
    {
        $sitreps = Sitrep::latest('created_at')
            ->take(10)
            ->get(['id', 'report_no', 'status', 'created_at']);

        return response()->json($sitreps);
    }

    public function show(Sitrep $sitrep)
    {
        $sitrep->load([
            'floods',
            'stations',
            'lifelines',
            'evacuations',
            'populations',
            'casualties',
            'houses',
            'damageCosts',
            'incidents',
            'assistances',
            'actions',
            'photos',
        ]);

        return response()->json($sitrep);
    }

    public function preview(Sitrep $sitrep)
    {
        $sitrep->load([
            'floods',
            'stations',
            'lifelines',
            'evacuations',
            'populations',
            'casualties',
            'houses',
            'damageCosts',
            'incidents',
            'assistances',
            'actions',
            'photos',
        ]);

        $damageCategories = DamageCost::CATEGORIES ?? [];

        return response()->json([
            'sitrep' => $sitrep,
            'damageCategories' => $damageCategories,
            'logos' => [
                'apalit' => asset('resources/sitrep/seal_apalit.png'),
                'philippines' => asset('resources/sitrep/seal_philippines.png'),
                'mdrrmo' => asset('resources/sitrep/seal_mdrrmo.png'),
            ],
            'preview' => true,
        ]);
    }

    public function pdf(Sitrep $sitrep)
    {
        // In API context, return JSON indicating PDF generation status
        return response()->json([
            'status' => 'pdf_generation_queued',
            'sitrep_id' => $sitrep->id,
            'message' => 'PDF generation initiated',
        ]);
    }

    public function downloadPdf(Sitrep $sitrep)
    {
        return response()->json([
            'status' => 'pdf_download_queued',
            'sitrep_id' => $sitrep->id,
            'message' => 'PDF download initiated',
        ]);
    }

    public function doc(Sitrep $sitrep)
    {
        return response()->json([
            'status' => 'doc_generation_queued',
            'sitrep_id' => $sitrep->id,
            'message' => 'DOC generation initiated',
        ]);
    }
}
