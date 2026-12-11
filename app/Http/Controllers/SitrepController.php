<?php

namespace App\Http\Controllers;

use App\Models\DamageCost;
use App\Models\Sitrep;

class SitrepController extends Controller
{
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

        return view('sitrep.pdf', [
            'sitrep' => $sitrep,
            'damageCategories' => DamageCost::CATEGORIES,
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
        return app(\App\Services\SitrepPdfService::class)->stream($sitrep);
    }

    public function downloadPdf(Sitrep $sitrep)
    {
        return app(\App\Services\SitrepPdfService::class)->download($sitrep);
    }

    public function doc(Sitrep $sitrep)
    {
        $sitrep->load([
            'floods', 'stations', 'lifelines', 'evacuations', 'populations',
            'casualties', 'houses', 'damageCosts', 'incidents', 'assistances',
            'actions', 'photos',
        ]);

        $html = view('sitrep.pdf', [
            'sitrep' => $sitrep,
            'damageCategories' => \App\Models\DamageCost::CATEGORIES,
            'logos' => [
                'apalit' => $this->base64(public_path('resources/sitrep/seal_apalit.png')),
                'philippines' => $this->base64(public_path('resources/sitrep/seal_philippines.png')),
                'mdrrmo' => $this->base64(public_path('resources/sitrep/seal_mdrrmo.png')),
            ],
            'preview' => false,
        ])->render();

        $filename = str_replace('/', '-', $sitrep->report_no) . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/msword',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function base64(string $path): ?string
    {
        if (!is_file($path)) {
            return null;
        }
        return 'data:image/png;base64,' . base64_encode(file_get_contents($path));
    }
}