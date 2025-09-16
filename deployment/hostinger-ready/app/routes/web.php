<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InhabitantController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public ID card verification route (no authentication required)
Route::get('inhabitants/{id}/verify', [InhabitantController::class, 'verify'])->name('inhabitants.verify');

// Public emergency SOS routes (no authentication required for emergency situations)
Route::post('emergency/sos', [\App\Http\Controllers\EmergencyController::class, 'sendSOS'])->name('emergency.sos');
Route::post('emergency/info', [\App\Http\Controllers\EmergencyController::class, 'getEmergencyInfo'])->name('emergency.info');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Dashboard API routes for AJAX data
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'getDetailedStats'])->name('dashboard.stats');
    Route::get('/dashboard/charts/{type}', [DashboardController::class, 'getChartData'])->name('dashboard.charts');
    Route::get('/dashboard/activities', [DashboardController::class, 'getAllActivities'])->name('dashboard.activities');
    
    // Dashboard Widgets API routes
    Route::prefix('dashboard/widgets')->group(function () {
        Route::get('/', [\App\Http\Controllers\DashboardWidgetController::class, 'index'])->name('dashboard.widgets.index');
        Route::get('/available', [\App\Http\Controllers\DashboardWidgetController::class, 'available'])->name('dashboard.widgets.available');
        Route::post('/update', [\App\Http\Controllers\DashboardWidgetController::class, 'update'])->name('dashboard.widgets.update');
        Route::post('/reset', [\App\Http\Controllers\DashboardWidgetController::class, 'reset'])->name('dashboard.widgets.reset');
        Route::get('/{widgetId}/data', [\App\Http\Controllers\DashboardWidgetController::class, 'data'])->name('dashboard.widgets.data');
        Route::post('/{widgetId}/toggle', [\App\Http\Controllers\DashboardWidgetController::class, 'toggle'])->name('dashboard.widgets.toggle');
        Route::post('/reorder', [\App\Http\Controllers\DashboardWidgetController::class, 'reorder'])->name('dashboard.widgets.reorder');
        Route::get('/export', [\App\Http\Controllers\DashboardWidgetController::class, 'export'])->name('dashboard.widgets.export');
        Route::post('/import', [\App\Http\Controllers\DashboardWidgetController::class, 'import'])->name('dashboard.widgets.import');
    });
    
                // Reports routes
                Route::prefix('reports')->group(function () {
                    Route::get('/', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
                    Route::get('/population-summary', [\App\Http\Controllers\ReportController::class, 'populationSummary'])->name('reports.population-summary');
                    Route::get('/population-summary/pdf', [\App\Http\Controllers\ReportController::class, 'exportPopulationSummaryPdf'])->name('reports.population-summary.pdf');
                    Route::get('/population-summary/excel', [\App\Http\Controllers\ReportController::class, 'exportPopulationSummaryExcel'])->name('reports.population-summary.excel');
                    Route::get('/household-distribution', [\App\Http\Controllers\ReportController::class, 'householdDistribution'])->name('reports.household-distribution');
                    Route::get('/household-distribution/pdf', [\App\Http\Controllers\ReportController::class, 'exportHouseholdDistributionPdf'])->name('reports.household-distribution.pdf');
                    Route::get('/household-distribution/excel', [\App\Http\Controllers\ReportController::class, 'exportHouseholdDistributionExcel'])->name('reports.household-distribution.excel');
                    Route::get('/demographic-data', [\App\Http\Controllers\ReportController::class, 'getDemographicData'])->name('reports.demographic-data');
                });
    
    // Map routes
    Route::prefix('map')->group(function () {
        Route::get('/', [MapController::class, 'index'])->name('map.index');
        Route::get('/data', [MapController::class, 'getMapData'])->name('map.data');
        Route::get('/barangay/{barangayId}/stats', [MapController::class, 'getBarangayStats'])->name('map.barangay.stats');
        Route::get('/district/{district}/summary', [MapController::class, 'getDistrictSummary'])->name('map.district.summary');
        Route::get('/search', [MapController::class, 'searchBarangays'])->name('map.search');
        Route::get('/search-suggestions', [MapController::class, 'getSearchSuggestions'])->name('map.search.suggestions');
        Route::post('/compare', [MapController::class, 'getComparativeStats'])->name('map.compare');
        Route::get('/export', [MapController::class, 'exportMapData'])->name('map.export');
        
        // Widget demo page
        Route::get('/widget-demo', function () {
            return view('demo.map-widget-demo');
        })->name('map.widget.demo');
        
        // Admin-only routes
        Route::middleware('role:admin|super_admin')->group(function () {
            Route::delete('/cache', [MapController::class, 'clearCache'])->name('map.cache.clear');
            Route::get('/system-stats', [MapController::class, 'getSystemStats'])->name('map.system.stats');
        });
    });
});


Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inhabitant management routes with permission-based middleware
    Route::middleware('can:inhabitants.view')->group(function () {
        Route::get('inhabitants', [InhabitantController::class, 'index'])->name('inhabitants.index');
        Route::get('inhabitants-search', [InhabitantController::class, 'search'])->name('inhabitants.search');
        Route::get('inhabitants/id-cards', [InhabitantController::class, 'idCardIndex'])->name('inhabitants.id-cards');
        Route::get('inhabitants/id-card-statistics', [InhabitantController::class, 'idCardStatistics'])->name('inhabitants.id-card-statistics');
        Route::post('inhabitants/batch-id-cards', [InhabitantController::class, 'generateBatchIDCards'])->name('inhabitants.batch-id-cards');
        Route::post('inhabitants/verify-id-card', [InhabitantController::class, 'verifyIDCard'])->name('inhabitants.verify-id-card');
    });
    
    Route::middleware('can:inhabitants.create')->group(function () {
        Route::get('inhabitants/create', [InhabitantController::class, 'create'])->name('inhabitants.create');
        Route::post('inhabitants', [InhabitantController::class, 'store'])->name('inhabitants.store');
    });
    
    Route::middleware('can:inhabitants.view')->group(function () {
        Route::get('inhabitants/{inhabitant}', [InhabitantController::class, 'show'])->name('inhabitants.show');
        Route::get('inhabitants/{inhabitant}/qr-code', [InhabitantController::class, 'downloadQRCode'])->name('inhabitants.qr-code');
    });
    
    Route::middleware('can:inhabitants.edit')->group(function () {
        Route::get('inhabitants/{inhabitant}/edit', [InhabitantController::class, 'edit'])->name('inhabitants.edit');
        Route::put('inhabitants/{inhabitant}', [InhabitantController::class, 'update'])->name('inhabitants.update');
        Route::patch('inhabitants/{inhabitant}', [InhabitantController::class, 'update']);
    });
    
    Route::middleware('can:inhabitants.delete')->group(function () {
        Route::delete('inhabitants/{inhabitant}', [InhabitantController::class, 'destroy'])->name('inhabitants.destroy');
        Route::get('inhabitants-trashed', [InhabitantController::class, 'trashed'])->name('inhabitants.trashed');
        Route::post('inhabitants/{id}/restore', [InhabitantController::class, 'restore'])->name('inhabitants.restore');
        Route::delete('inhabitants/{id}/force-delete', [InhabitantController::class, 'forceDestroy'])->name('inhabitants.force-delete');
        Route::post('inhabitants/bulk-restore', [InhabitantController::class, 'bulkRestore'])->name('inhabitants.bulk-restore');
        Route::post('inhabitants/bulk-force-delete', [InhabitantController::class, 'bulkForceDestroy'])->name('inhabitants.bulk-force-delete');
    });
    
    Route::middleware('can:inhabitants.export')->group(function () {
        Route::get('inhabitants-export', [InhabitantController::class, 'export'])->name('inhabitants.export');
        
        // Advanced export functionality
        Route::get('exports', [App\Http\Controllers\ExportController::class, 'index'])->name('exports.index');
        Route::get('exports/history', [App\Http\Controllers\ExportController::class, 'history'])->name('exports.history');
        Route::post('exports/inhabitants', [App\Http\Controllers\ExportController::class, 'exportInhabitants'])->name('exports.inhabitants');
        Route::post('exports/preview', [App\Http\Controllers\ExportController::class, 'preview'])->name('exports.preview');
        Route::get('exports/download/{filename}', [App\Http\Controllers\ExportController::class, 'download'])->name('exports.download');
        Route::post('exports/cleanup', [App\Http\Controllers\ExportController::class, 'cleanup'])->name('exports.cleanup');
    });
    
    Route::middleware('can:households.export')->group(function () {
        Route::post('exports/households', [App\Http\Controllers\ExportController::class, 'exportHouseholds'])->name('exports.households');
        Route::get('households/{household}/export-tree', [HouseholdController::class, 'exportTree'])->name('households.export-tree');
    });
    
    // Individual record exports
    Route::middleware('can:inhabitants.view')->group(function () {
        Route::get('inhabitants/{inhabitant}/export-profile', [App\Http\Controllers\ExportController::class, 'exportResidentProfile'])->name('inhabitants.export-profile');
        Route::get('inhabitants/{inhabitant}/generate-id-card', [InhabitantController::class, 'generateIDCard'])->name('inhabitants.generate-id-card');
        Route::get('inhabitants/{inhabitant}/generate-id-card-png', [InhabitantController::class, 'generateIDCardPNG'])->name('inhabitants.generate-id-card-png');
        Route::get('inhabitants/{inhabitant}/show-id-card', [InhabitantController::class, 'showIDCard'])->name('inhabitants.show-id-card');
        Route::get('inhabitants/{inhabitant}/id-card-data', [InhabitantController::class, 'getIDCardData'])->name('inhabitants.id-card-data');
    });
    
    Route::middleware('can:households.view')->group(function () {
        Route::get('households/{household}/export-card', [App\Http\Controllers\ExportController::class, 'exportHouseholdCard'])->name('households.export-card');
    });

    // Import routes for inhabitants
    Route::middleware('can:inhabitants.view')->group(function () {
        Route::get('imports', [App\Http\Controllers\ImportController::class, 'index'])->name('imports.index');
        Route::get('imports/history', [App\Http\Controllers\ImportController::class, 'history'])->name('imports.history');
        Route::get('imports/status', [App\Http\Controllers\ImportController::class, 'status'])->name('imports.status');
    });
    
    Route::middleware('can:inhabitants.import')->group(function () {
        Route::post('imports/upload', [App\Http\Controllers\ImportController::class, 'upload'])->name('imports.upload');
        Route::post('imports/validate', [App\Http\Controllers\ImportController::class, 'validateFile'])->name('imports.validate');
        Route::get('imports/download-template', [App\Http\Controllers\ImportController::class, 'downloadTemplate'])->name('imports.download-template');
    });

    // Household Management Routes
    Route::middleware('can:households.view')->group(function () {
        Route::get('households', [HouseholdController::class, 'index'])->name('households.index');
    });
    
    Route::middleware('can:households.create')->group(function () {
        Route::get('households/create', [HouseholdController::class, 'create'])->name('households.create');
        Route::post('households', [HouseholdController::class, 'store'])->name('households.store');
    });
    
    Route::middleware('can:households.view')->group(function () {
        Route::get('households/{household}', [HouseholdController::class, 'show'])->name('households.show');
        Route::get('households/{household}/tree', [HouseholdController::class, 'tree'])->name('households.tree');
        Route::get('households/{household}/tree-data', [HouseholdController::class, 'treeData'])->name('households.tree-data');
        Route::get('households/{household}/family-summary', [HouseholdController::class, 'familySummary'])->name('households.family-summary');
        Route::get('households/{household}/validate-relationships', [HouseholdController::class, 'validateRelationships'])->name('households.validate-relationships');
    });
    
    Route::middleware('can:households.edit')->group(function () {
        Route::get('households/{household}/edit', [HouseholdController::class, 'edit'])->name('households.edit');
        Route::put('households/{household}', [HouseholdController::class, 'update'])->name('households.update');
        Route::patch('households/{household}', [HouseholdController::class, 'update']);
        Route::post('households/{household}/add-member', [HouseholdController::class, 'addMember'])->name('households.add-member');
        Route::delete('households/{household}/remove-member/{householdMember}', [HouseholdController::class, 'removeMember'])->name('households.remove-member');
    });
    
    Route::middleware('can:households.delete')->group(function () {
        Route::delete('households/{household}', [HouseholdController::class, 'destroy'])->name('households.destroy');
        Route::get('households-trashed', [HouseholdController::class, 'trashed'])->name('households.trashed');
        Route::post('households/{id}/restore', [HouseholdController::class, 'restore'])->name('households.restore');
        Route::delete('households/{id}/force-delete', [HouseholdController::class, 'forceDestroy'])->name('households.force-delete');
        Route::post('households/bulk-restore', [HouseholdController::class, 'bulkRestore'])->name('households.bulk-restore');
        Route::post('households/bulk-force-delete', [HouseholdController::class, 'bulkForceDestroy'])->name('households.bulk-force-delete');
    });

    // Program/Benefits Management Routes
    
    // Program routes - Admin access required for creation/editing
    Route::middleware('can:programs.view')->group(function () {
        Route::get('programs', [ProgramController::class, 'index'])->name('programs.index');
        Route::get('programs/api', [ProgramController::class, 'apiIndex'])->name('programs.api');
    });
    
    Route::middleware('can:programs.create')->group(function () {
        Route::get('programs/create', [ProgramController::class, 'create'])->name('programs.create');
    });
    
    Route::middleware('can:programs.view')->group(function () {
        Route::get('programs/{program}', [ProgramController::class, 'show'])->name('programs.show');
        Route::get('programs/{program}/analytics', [ProgramController::class, 'analytics'])->name('programs.analytics');
    });
    Route::post('programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::post('programs/{program}/duplicate', [ProgramController::class, 'duplicate'])->name('programs.duplicate');
    
    Route::middleware('can:programs.edit')->group(function () {
        Route::get('programs/{program}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
        Route::put('programs/{program}', [ProgramController::class, 'update'])->name('programs.update');
        Route::patch('programs/{program}', [ProgramController::class, 'update']);
    });
    
    Route::middleware('can:programs.delete')->group(function () {
        Route::delete('programs/{program}', [ProgramController::class, 'destroy'])->name('programs.destroy');
    });
    
    Route::middleware('can:programs.view')->group(function () {
        Route::get('programs/{program}/export', [ProgramController::class, 'export'])->name('programs.export');
    });

    // Beneficiary routes - Encoder and above access
    Route::middleware('can:beneficiaries.view')->group(function () {
        Route::get('beneficiaries', [BeneficiaryController::class, 'index'])->name('beneficiaries.index');
        Route::get('beneficiaries/check-eligibility', [BeneficiaryController::class, 'checkEligibility'])->name('beneficiaries.check-eligibility');
    });
    
    Route::middleware('can:beneficiaries.register')->group(function () {
        Route::get('beneficiaries/create', [BeneficiaryController::class, 'create'])->name('beneficiaries.create');
        Route::post('beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
        Route::post('beneficiaries/bulk-store', [BeneficiaryController::class, 'bulkStore'])->name('beneficiaries.bulk-store');
        Route::post('beneficiaries/csv-import', [BeneficiaryController::class, 'csvImport'])->name('beneficiaries.csv-import');
        Route::get('beneficiaries/download-template', [BeneficiaryController::class, 'downloadTemplate'])->name('beneficiaries.download-template');
    });
    
    Route::middleware('can:beneficiaries.view')->group(function () {
        Route::get('beneficiaries/{beneficiary}', [BeneficiaryController::class, 'show'])->name('beneficiaries.show');
    });
    
    Route::middleware('can:beneficiaries.edit')->group(function () {
        Route::get('beneficiaries/{beneficiary}/edit', [BeneficiaryController::class, 'edit'])->name('beneficiaries.edit');
        Route::put('beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update'])->name('beneficiaries.update');
        Route::patch('beneficiaries/{beneficiary}', [BeneficiaryController::class, 'update']);
        Route::post('beneficiaries/{beneficiary}/verify-eligibility', [BeneficiaryController::class, 'verifyEligibility'])->name('beneficiaries.verify-eligibility');
        Route::post('beneficiaries/{beneficiary}/submit-document', [BeneficiaryController::class, 'submitDocument'])->name('beneficiaries.submit-document');
    });
    
    Route::middleware('can:beneficiaries.approve')->group(function () {
        Route::post('beneficiaries/{beneficiary}/approve', [BeneficiaryController::class, 'approve'])->name('beneficiaries.approve');
        Route::post('beneficiaries/bulk-approve', [BeneficiaryController::class, 'bulkApprove'])->name('beneficiaries.bulk-approve');
    });
    
    Route::middleware('can:beneficiaries.reject')->group(function () {
        Route::post('beneficiaries/{beneficiary}/reject', [BeneficiaryController::class, 'reject'])->name('beneficiaries.reject');
    });
    
    Route::middleware('can:beneficiaries.export')->group(function () {
        Route::get('beneficiaries/export', [BeneficiaryController::class, 'export'])->name('beneficiaries.export');
    });

    // Distribution routes - Encoder and above access with verification permissions
    Route::middleware('can:distributions.view')->group(function () {
        Route::get('distributions', [DistributionController::class, 'index'])->name('distributions.index');
        Route::get('distributions/batch/{batchId}', [DistributionController::class, 'batch'])->name('distributions.batch');
    });
    
    Route::middleware('can:distributions.create')->group(function () {
        Route::get('distributions/create', [DistributionController::class, 'create'])->name('distributions.create');
        Route::post('distributions', [DistributionController::class, 'store'])->name('distributions.store');
    });
    
    Route::middleware('can:distributions.view')->group(function () {
        Route::get('distributions/{distribution}', [DistributionController::class, 'show'])->name('distributions.show');
    });
    
    Route::middleware('can:distributions.create')->group(function () {
        Route::post('distributions/{distribution}/cancel', [DistributionController::class, 'cancel'])->name('distributions.cancel');
    });
    
    Route::middleware('can:distributions.mark_distributed')->group(function () {
        Route::post('distributions/{distribution}/mark-distributed', [DistributionController::class, 'markDistributed'])->name('distributions.mark-distributed');
    });
    
    Route::middleware('can:distributions.mark_received')->group(function () {
        Route::post('distributions/{distribution}/mark-received', [DistributionController::class, 'markReceived'])->name('distributions.mark-received');
    });
    
    Route::middleware('can:distributions.verify')->group(function () {
        Route::post('distributions/{distribution}/verify', [DistributionController::class, 'verify'])->name('distributions.verify');
        Route::post('distributions/{distribution}/complete', [DistributionController::class, 'complete'])->name('distributions.complete');
        Route::post('distributions/{distribution}/resolve-issues', [DistributionController::class, 'resolveIssues'])->name('distributions.resolve-issues');
    });
    
    Route::middleware('can:distributions.view')->group(function () {
        Route::post('distributions/{distribution}/report-issues', [DistributionController::class, 'reportIssues'])->name('distributions.report-issues');
    });
    
    Route::middleware('can:distributions.manage_batch')->group(function () {
        Route::post('distributions/bulk-action', [DistributionController::class, 'bulkAction'])->name('distributions.bulk-action');
    });
    
    Route::middleware('can:distributions.export')->group(function () {
        Route::get('distributions/export', [DistributionController::class, 'export'])->name('distributions.export');
    });

    // Reports routes with authentication
    Route::prefix('reports')->group(function () {
        Route::get('/', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/population-summary', [\App\Http\Controllers\ReportController::class, 'populationSummary'])->name('reports.population-summary');
        Route::get('/population-summary/pdf', [\App\Http\Controllers\ReportController::class, 'exportPopulationSummaryPdf'])->name('reports.population-summary.pdf');
        Route::get('/population-summary/excel', [\App\Http\Controllers\ReportController::class, 'exportPopulationSummaryExcel'])->name('reports.population-summary.excel');
        Route::get('/population-summary/csv', [\App\Http\Controllers\ReportController::class, 'exportPopulationSummaryCsv'])->name('reports.population-summary.csv');
        Route::get('/household-distribution', [\App\Http\Controllers\ReportController::class, 'householdDistribution'])->name('reports.household-distribution');
        Route::get('/household-distribution/pdf', [\App\Http\Controllers\ReportController::class, 'exportHouseholdDistributionPdf'])->name('reports.household-distribution.pdf');
        Route::get('/household-distribution/excel', [\App\Http\Controllers\ReportController::class, 'exportHouseholdDistributionExcel'])->name('reports.household-distribution.excel');
        Route::get('/household-distribution/csv', [\App\Http\Controllers\ReportController::class, 'exportHouseholdDistributionCsv'])->name('reports.household-distribution.csv');
        Route::get('/demographic-data', [\App\Http\Controllers\ReportController::class, 'getDemographicData'])->name('reports.demographic-data');
        
        // Custom Report Builder routes
        Route::prefix('custom')->group(function () {
            Route::get('/builder', [\App\Http\Controllers\CustomReportController::class, 'index'])->name('reports.custom.builder');
            Route::post('/generate', [\App\Http\Controllers\CustomReportController::class, 'generate'])->name('reports.custom.generate');
            Route::post('/preview', [\App\Http\Controllers\CustomReportController::class, 'preview'])->name('reports.custom.preview');
            Route::get('/operators', [\App\Http\Controllers\CustomReportController::class, 'getFilterOperators'])->name('reports.custom.operators');
            Route::get('/template/{templateName}', [\App\Http\Controllers\CustomReportController::class, 'loadTemplate'])->name('reports.custom.template.load');
            Route::delete('/template/{templateName}', [\App\Http\Controllers\CustomReportController::class, 'deleteTemplate'])->name('reports.custom.template.delete');
        });
    });
});


require __DIR__.'/auth.php';
