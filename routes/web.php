<?php

use App\Http\Controllers\FieldReportController;
use App\Http\Controllers\SitrepController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\SitrepGenerationController;

Route::get('/sitreps/generate', [
    SitrepGenerationController::class,
    'create',
])->name('sitrep.generate');

Route::post('/sitreps/generate', [
    SitrepGenerationController::class,
    'store',
])->name('sitrep.generate.store');



Route::get('/sitreps/{sitrep}/preview', [SitrepController::class, 'preview'])->name('sitreps.preview');
Route::get('/sitreps/{sitrep}/pdf', [SitrepController::class, 'pdf'])->name('sitreps.pdf');
Route::get('/sitreps/{sitrep}/pdf/download', [SitrepController::class, 'downloadPdf'])->name('sitreps.pdf.download');
Route::get('/sitreps/{sitrep}/doc', [SitrepController::class, 'doc'])->name('sitreps.doc');


Route::get('/field-reports', [FieldReportController::class, 'index'])
    ->name('field-reports.index');

Route::get('/field-reports/create/{reportType}', [FieldReportController::class, 'create'])
    ->name('field-reports.create');

Route::post('/field-reports', [FieldReportController::class, 'store'])
    ->name('field-reports.store');

Route::get('/field-reports/{fieldReport}', [FieldReportController::class, 'show'])
    ->name('field-reports.show');



use App\Http\Controllers\CommandCenterController;

Route::prefix('command-center')
    ->name('command-center.')
    ->controller(CommandCenterController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/reports/{fieldReport}', 'show')->name('show');
        Route::post('/reports/{fieldReport}/review', 'review')->name('review'); // <-- THIS IS THE ROUTE
    });


use App\Models\Location;
use Illuminate\Http\Request;

Route::get('/locations/search', function (Request $request) {
    return Location::query()
        ->where('is_active', true)
        ->where('municipality', 'Apalit')
        ->where('province', 'Pampanga')
        ->when($request->filled('q'), function ($query) use ($request) {
            $query->where(
                'barangay',
                'like',
                '%' . $request->q . '%'
            );
        })
        ->orderBy('barangay')
        ->limit(12)
        ->get(['id', 'psgc_code', 'barangay', 'municipality', 'province']);
})->name('locations.search');


use App\Http\Controllers\ReverseGeocodeController;

Route::get('/locations/reverse', ReverseGeocodeController::class)
    ->middleware('throttle:1,1')
    ->name('locations.reverse');


use App\Http\Controllers\MapController;

Route::get('/map/data', [MapController::class, 'data'])->name('map.data');
Route::get('/map', [MapController::class, 'index'])->name('map.index');


use App\Http\Controllers\WeatherDashboardController;
Route::get('/weather-history', [WeatherDashboardController::class, 'index'])
    ->name('weather-history.index');







