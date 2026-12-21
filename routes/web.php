<?php

use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\BdrrmoDashboardWebController;
use App\Http\Controllers\Web\BdrrmoReportWebController;
use App\Http\Controllers\Web\BdrrmoSitrepWebController;
use App\Http\Controllers\Web\BdrrmoTeamWebController;
use App\Http\Controllers\Web\FieldReportWebController;
use App\Http\Controllers\Web\MapWebController;
use App\Http\Controllers\Web\MdrrmoOfficerWebController;
use App\Http\Controllers\Web\MdrrmoWebController;
use App\Http\Controllers\Web\ProfileWebController;
use App\Http\Controllers\Web\ReverseGeocodeWebController;
use App\Http\Controllers\Web\SitrepGenerationWebController;
use App\Http\Controllers\Web\SitrepWebController;
use App\Http\Controllers\Web\WeatherDashboardWebController;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Welcome page - redirect to login or dashboard based on auth
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        return match ($user->role) {
            'field_reporter' => redirect()->route('field-reports.index'),
            'bdrrmo_officer' => redirect()->route('bdrrmo.dashboard'),
            'mdrrmo_officer', 'administrator' => redirect()->route('mdrrmo.index'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

// Login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthWebController::class, 'loginPage'])
        ->name('login');

    Route::post('/login', [AuthWebController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

});

// Logout
Route::post('/logout', [AuthWebController::class, 'logout'])
    ->middleware(['auth', 'active'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {

    /*
 |--------------------------------------------------------------------------
 | BDRRMO OFFICER MODULE
 |--------------------------------------------------------------------------
 */

    Route::middleware('role:bdrrmo_officer')
        ->prefix('bdrrmo')
        ->name('bdrrmo.')
        ->group(function () {

            Route::get('/dashboard', [BdrrmoDashboardWebController::class, 'index'])
                ->name('dashboard');

            // Report inbox
            Route::get('/inbox', [BdrrmoReportWebController::class, 'index'])
                ->name('inbox');

            // SitRep placeholder
            Route::get('/sitreps', [BdrrmoSitrepWebController::class, 'index'])
                ->name('sitreps.index');

            Route::get('/sitreps/create', [BdrrmoSitrepWebController::class, 'create'])
                ->name('sitreps.create');

            Route::post('/sitreps', [BdrrmoSitrepWebController::class, 'store'])
                ->name('sitreps.store');

            Route::get('/sitreps/{bdrrmoSitrep}', [BdrrmoSitrepWebController::class, 'show'])
                ->name('sitreps.show');

            Route::get('/sitreps/{bdrrmoSitrep}/edit', [BdrrmoSitrepWebController::class, 'edit'])
                ->name('sitreps.edit');

            Route::put('/sitreps/{bdrrmoSitrep}', [BdrrmoSitrepWebController::class, 'update'])
                ->name('sitreps.update');

            Route::delete('/sitreps/{bdrrmoSitrep}', [
                BdrrmoSitrepWebController::class,
                'destroy',
            ])->name('sitreps.destroy');

            // Team Management
            Route::get('/team', [BdrrmoTeamWebController::class, 'index'])
                ->name('team.index');

            Route::get('/team/create', [BdrrmoTeamWebController::class, 'create'])
                ->name('team.create');

            Route::post('/team', [BdrrmoTeamWebController::class, 'store'])
                ->name('team.store');

            Route::get('/team/{user}/edit', [BdrrmoTeamWebController::class, 'edit'])
                ->name('team.edit');

            Route::put('/team/{user}', [BdrrmoTeamWebController::class, 'update'])
                ->name('team.update');

            Route::patch('/team/{user}/status', [BdrrmoTeamWebController::class, 'updateStatus'])
                ->name('team.status');

            // BDRRMO Profile
            Route::get('/profile', [ProfileWebController::class, 'bdrrmoIndex'])
                ->name('profile.index');

            Route::put('/profile', [ProfileWebController::class, 'updateBdrrmo'])
                ->name('profile.update');

            Route::put('/profile/password', [ProfileWebController::class, 'updateBdrrmoPassword'])
                ->name('profile.password.update');

            // Report details and review
            Route::get('/reports/{fieldReport}', [BdrrmoReportWebController::class, 'show'])
                ->name('reports.show');

            Route::post('/reports/{fieldReport}/review', [BdrrmoReportWebController::class, 'review'])
                ->name('reports.review');
            // Bulk review selected field reports
            Route::post('/reports/bulk-review', [
                BdrrmoReportWebController::class,
                'bulkReview',
            ])->name('reports.bulk-review');
        });

    /*
    |--------------------------------------------------------------------------
    | PROFILE MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:field_reporter')
        ->prefix('profile')
        ->name('profile.')
        ->controller(ProfileWebController::class)
        ->group(function () {
            Route::put('/', 'update')->name('update');
            Route::put('/password', 'updatePassword')->name('password.update');
        });

    /*
    |--------------------------------------------------------------------------
    | FIELD REPORTS
    |--------------------------------------------------------------------------
    */

    Route::prefix('field-reports')
        ->name('field-reports.')
        ->group(function () {

            // Field Reporter Dashboard
            Route::get('/', [FieldReportWebController::class, 'index'])
                ->middleware('role:field_reporter,mdrrmo_officer,administrator')
                ->name('index');

            // Create a report
            Route::get('/create/{reportType}', [FieldReportWebController::class, 'create'])
                ->middleware('role:field_reporter')
                ->name('create');

            // Submit a report
            Route::post('/', [FieldReportWebController::class, 'store'])
                ->middleware('role:field_reporter')
                ->name('store');

            // View a report
            // Ownership is checked inside FieldReportWebController.
            Route::get('/{fieldReport}', [FieldReportWebController::class, 'show'])
                ->middleware('role:field_reporter,mdrrmo_officer,administrator')
                ->name('show');

            Route::get('/{fieldReport}/edit', [FieldReportWebController::class, 'edit'])
                ->middleware('role:field_reporter')
                ->name('edit');

            Route::put('/{fieldReport}', [FieldReportWebController::class, 'update'])
                ->middleware('role:field_reporter')
                ->name('update');

            Route::delete('/{fieldReport}', [FieldReportWebController::class, 'destroy'])
                ->middleware('role:field_reporter')
                ->name('destroy');

        });

    /*
    |--------------------------------------------------------------------------
    | MDRRMO MODULE
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mdrrmo_officer,administrator')
        ->prefix('mdrrmo')
        ->name('mdrrmo.')
        ->controller(MdrrmoWebController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            // Municipal monitoring pages
            Route::get('/map', 'map')->name('map');
            Route::get('/sitreps', 'sitreps')->name('sitreps');
            Route::get('/sitreps/{bdrrmoSitrep}', 'showSitrep')
                ->name('sitreps.show');
            Route::post('/sitreps/{bdrrmoSitrep}/review', 'reviewSitrep')
                ->name('sitreps.review');

            // Priority monitoring pages
            Route::get('/priority/evacuations', 'evacuations')
                ->name('priority.evacuations');

            Route::get('/priority/vulnerable-residents', 'vulnerableResidents')
                ->name('priority.vulnerable-residents');

            Route::get('/priority/deepest-locations', 'deepestLocations')
                ->name('priority.deepest-locations');

            Route::get('/reports/{fieldReport}', 'show')
                ->name('show');

            Route::post('/reports/{fieldReport}/review', 'review')
                ->name('review');

            // BDRRMO Officer Management
            Route::get('/officers', [MdrrmoOfficerWebController::class, 'index'])
                ->name('officers.index');

            Route::get('/officers/create', [MdrrmoOfficerWebController::class, 'create'])
                ->name('officers.create');

            Route::post('/officers', [MdrrmoOfficerWebController::class, 'store'])
                ->name('officers.store');

            Route::get('/officers/{user}/edit', [MdrrmoOfficerWebController::class, 'edit'])
                ->name('officers.edit');

            Route::put('/officers/{user}', [MdrrmoOfficerWebController::class, 'update'])
                ->name('officers.update');

            Route::patch('/officers/{user}/status', [MdrrmoOfficerWebController::class, 'updateStatus'])
                ->name('officers.status');

            // MDRRMO Profile
            Route::get('/profile', [ProfileWebController::class, 'mdrrmoIndex'])
                ->name('profile.index');

            Route::put('/profile', [ProfileWebController::class, 'updateMdrrmo'])
                ->name('profile.update');

            Route::put('/profile/password', [ProfileWebController::class, 'updateMdrrmoPassword'])
                ->name('profile.password.update');

            Route::get('/officers/{user}', [MdrrmoOfficerWebController::class, 'show'])
                ->name('officers.show');

        });

    /*
    |--------------------------------------------------------------------------
    | MUNICIPAL SITUATIONAL REPORTS (SITREP)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:mdrrmo_officer,administrator')->group(function () {

        // Generate SitRep
        Route::get('/sitreps', [SitrepWebController::class, 'index'])
            ->name('sitreps.index');

        Route::get('/sitreps/generate', [SitrepGenerationWebController::class, 'create'])
            ->name('sitrep.generate');

        Route::post('/sitreps/generate', [SitrepGenerationWebController::class, 'store'])
            ->name('sitrep.generate.store');

        // Edit and update municipal SitRep
        Route::get('/sitreps/{sitrep}/edit', [SitrepWebController::class, 'edit'])
            ->name('sitreps.edit');

        Route::put('/sitreps/{sitrep}', [SitrepWebController::class, 'update'])
            ->name('sitreps.update');

        // SitRep documents
        Route::get('/sitreps/{sitrep}', [SitrepWebController::class, 'show'])
            ->name('sitreps.show');

        Route::get('/sitreps/{sitrep}/preview', [SitrepWebController::class, 'preview'])
            ->name('sitreps.preview');

        Route::get('/sitreps/{sitrep}/app-preview', [SitrepWebController::class, 'previewInsideApp'])
            ->name('sitreps.app-preview');

        Route::get('/sitreps/{sitrep}/pdf', [SitrepWebController::class, 'pdf'])
            ->name('sitreps.pdf');

        Route::get('/sitreps/{sitrep}/pdf/download', [SitrepWebController::class, 'downloadPdf'])
            ->name('sitreps.pdf.download');

        Route::get('/sitreps/{sitrep}/doc', [SitrepWebController::class, 'doc'])
            ->name('sitreps.doc');

    });

    /*
    |--------------------------------------------------------------------------
    | MAP, WEATHER AND LOCATION SERVICES
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:field_reporter,bdrrmo_officer,mdrrmo_officer,administrator')
        ->group(function () {

            // Map
            Route::get('/map', [MapWebController::class, 'index'])
                ->name('map.index');

            Route::get('/map/data', [MapWebController::class, 'data'])
                ->name('map.data');

            // Weather history
            Route::get('/weather-history', [WeatherDashboardWebController::class, 'index'])
                ->name('weather-history.index');

            // Barangay search
            Route::get('/locations/search', function (Request $request) {

                return Location::query()
                    ->where('is_active', true)
                    ->where('municipality', 'Apalit')
                    ->where('province', 'Pampanga')
                    ->when($request->filled('q'), function ($query) use ($request) {
                        $query->where(
                            'barangay',
                            'like',
                            '%'.$request->q.'%'
                        );
                    })
                    ->orderBy('barangay')
                    ->limit(12)
                    ->get([
                        'id',
                        'psgc_code',
                        'barangay',
                        'municipality',
                        'province',
                    ]);

            })->name('locations.search');

            // Reverse geocoding
            Route::get('/locations/reverse', [ReverseGeocodeWebController::class, '__invoke'])
                ->middleware('throttle:1,1')
                ->name('locations.reverse');

        });

});

