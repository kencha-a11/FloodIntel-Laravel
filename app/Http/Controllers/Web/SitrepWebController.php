<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sitreps\UpdateSitrepRequest;
use App\Models\DamageCost;
use App\Models\Sitrep;
use App\Services\Sitrep\SitrepUpdateService;
use App\Services\SitrepPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SitrepWebController extends Controller
{
    public function index(): View
    {
        $sitreps = Sitrep::with('creator')->latest('created_at')->paginate(15);
        return view('sitrep.index', compact('sitreps'));
    }

    public function show(Sitrep $sitrep): View
    {
        $sitrep->load(['creator','floods','stations','lifelines','evacuations','populations','casualties','houses','damageCosts','incidents','assistances','actions','photos','bdrrmoSitreps','fieldReports.reportType','fieldReports.photos']);
        return view('sitrep.show', compact('sitrep'));
    }

    public function edit(Sitrep $sitrep): View
    {
        $sitrep->load($this->editableRelations());
        return view('sitrep.edit', compact('sitrep'));
    }

    public function update(UpdateSitrepRequest $request, Sitrep $sitrep, SitrepUpdateService $service): RedirectResponse
    {
        $service->update($sitrep, $request->validated(), $request->file('photos', []));
        return redirect()->route('sitreps.show', $sitrep)->with('success', 'Municipal SitRep updated successfully.');
    }

    public function preview(Sitrep $sitrep): View
    {
        $sitrep->load($this->editableRelations());
        return view('sitrep.pdf', [
            'sitrep' => $sitrep, 'damageCategories' => DamageCost::CATEGORIES,
            'logos' => ['apalit' => asset('resources/sitrep/seal_apalit.png'), 'philippines' => asset('resources/sitrep/seal_philippines.png'), 'mdrrmo' => asset('resources/sitrep/seal_mdrrmo.png')],
            'preview' => true,
        ]);
    }

    public function previewInsideApp(Sitrep $sitrep): View
    {
        return view('sitrep.preview', compact('sitrep'));
    }

    public function pdf(Sitrep $sitrep)
    {
        return app(SitrepPdfService::class)->stream($sitrep);
    }

    public function downloadPdf(Sitrep $sitrep)
    {
        return app(SitrepPdfService::class)->download($sitrep);
    }

    public function doc(Sitrep $sitrep)
    {
        $sitrep->load($this->editableRelations());
        $html = view('sitrep.pdf', [
            'sitrep' => $sitrep, 'damageCategories' => DamageCost::CATEGORIES,
            'logos' => ['apalit' => $this->base64(public_path('resources/sitrep/seal_apalit.png')), 'philippines' => $this->base64(public_path('resources/sitrep/seal_philippines.png')), 'mdrrmo' => $this->base64(public_path('resources/sitrep/seal_mdrrmo.png'))],
            'preview' => false,
        ])->render();

        $filename = str_replace('/', '-', $sitrep->report_no) . '.doc';
        return response($html, 200, ['Content-Type' => 'application/msword', 'Content-Disposition' => 'attachment; filename="' . $filename . '"']);
    }

    private function editableRelations(): array
    {
        return ['floods','stations','lifelines','evacuations','populations','casualties','houses','damageCosts','incidents','assistances','actions','photos'];
    }

    private function base64(string $path): ?string
    {
        return is_file($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }
}
