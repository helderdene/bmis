<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\MapController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Global Search API Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/search', [SearchController::class, 'globalSearch'])->name('api.search');
    Route::get('/search/suggestions', [SearchController::class, 'suggestions'])->name('api.search.suggestions');
});

// Map API Routes for AJAX consumption
Route::middleware(['auth'])->prefix('map')->group(function () {
    Route::get('/barangay-map-data', [MapController::class, 'getMapData'])->name('api.map.barangay-data');
    Route::post('/progressive-data', [MapController::class, 'getProgressiveData'])->name('api.map.progressive');
    Route::post('/search-barangays', [MapController::class, 'searchBarangays'])->name('api.map.search');
    Route::get('/search-suggestions', [MapController::class, 'getSearchSuggestions'])->name('api.map.suggestions');
    Route::get('/barangay/{barangayId}', [MapController::class, 'getBarangayStats'])->name('api.map.barangay');
    Route::get('/district/{district}', [MapController::class, 'getDistrictSummary'])->name('api.map.district');
    Route::post('/compare-barangays', [MapController::class, 'getComparativeStats'])->name('api.map.compare');
});
