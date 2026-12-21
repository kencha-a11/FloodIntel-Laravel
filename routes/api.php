<?php

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\Api\BdrrmoAuthApiController;
// use App\Http\Controllers\Api\BdrrmoReportApiController;
// use App\Http\Controllers\Api\BdrrmoSitrepApiController;

// // Default authenticated user route.
// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// // BDRRMO login.
// Route::post('/bdrrmo/login', [BdrrmoAuthApiController::class, 'login'])
//     ->middleware('throttle:5,1');

// // Protected BDRRMO endpoints.
// Route::middleware(['auth:sanctum', 'role:bdrrmo_officer'])
//     ->prefix('bdrrmo')
//     ->group(function () {

//         // Authentication.
//         Route::get('/me', [BdrrmoAuthApiController::class, 'me']);
//         Route::post('/logout', [BdrrmoAuthApiController::class, 'logout']);

//         // Field report inbox and review.
//         Route::get('/reports', [BdrrmoReportApiController::class, 'index']);
//         Route::get('/reports/{fieldReport}', [BdrrmoReportApiController::class, 'show']);
//         Route::post('/reports/{fieldReport}/review', [BdrrmoReportApiController::class, 'review']);

//         // SitRep management.
//         Route::get('/sitreps', [BdrrmoSitrepApiController::class, 'index']);
//         Route::post('/sitreps', [BdrrmoSitrepApiController::class, 'store']);
//         Route::get('/sitreps/{bdrrmoSitrep}', [BdrrmoSitrepApiController::class, 'show']);
//     });
