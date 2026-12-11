<?php

namespace App\Services;

use App\Models\Sitrep;
use Barryvdh\DomPDF\Facade\Pdf;

class SitrepPdfService
{
    public function stream(Sitrep $sitrep)
    {
        return $this->build($sitrep)->stream($this->filename($sitrep));
    }

    public function download(Sitrep $sitrep)
    {
        return $this->build($sitrep)->download($this->filename($sitrep));
    }

    private function build(Sitrep $sitrep)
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

        return Pdf::loadView('sitrep.pdf', [
            'sitrep' => $sitrep,
            'damageCategories' => \App\Models\DamageCost::CATEGORIES,
            'logos' => [
                'apalit' => $this->base64(public_path('resources/sitrep/seal_apalit.png')),
                'philippines' => $this->base64(public_path('resources/sitrep/seal_philippines.png')),
                'mdrrmo' => $this->base64(public_path('resources/sitrep/seal_mdrrmo.png')),
            ],
            'preview' => false,
        ])
            ->setPaper([0, 0, 612, 936], 'portrait')
            ->setOption('isRemoteEnabled', false)
            ->setOption('default_media_type', 'print')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'Times New Roman');
    }

    private function filename(Sitrep $sitrep): string
    {
        return str_replace('/', '-', $sitrep->report_no) . '.pdf';
    }

    private function base64(string $path): ?string
    {
        if (!is_file($path))
            return null;
        return 'data:image/png;base64,' . base64_encode(file_get_contents($path));
    }
}