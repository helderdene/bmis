<?php

namespace App\Http\Controllers;

use App\Services\ExportService;
use App\Models\Inhabitant;
use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Exception;

class ExportController extends Controller
{
    protected ExportService $exportService;

    /**
     * Create a new controller instance.
     */
    public function __construct(ExportService $exportService)
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->exportService = $exportService;
    }

    /**
     * Display the export configuration page.
     */
    public function index(): View
    {
        Gate::authorize('inhabitants.export');

        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('exports.index', [
            'user' => $user,
            'barangay' => $user->barangay,
        ]);
    }

    /**
     * Export inhabitants data.
     */
    public function exportInhabitants(Request $request): JsonResponse|BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('inhabitants.export');

        $request->validate([
            'format' => 'required|in:excel,csv,pdf',
            'filters' => 'nullable|array',
            'options' => 'nullable|array',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            $filters = $request->get('filters', []);
            $options = $request->get('options', []);
            $format = $request->get('format', 'excel');

            Log::info('Starting inhabitants export', [
                'user_id' => $user->id,
                'format' => $format,
                'filters' => $filters,
                'options' => $options
            ]);

            $result = $this->exportService->exportInhabitants($filters, $format, $options, $user);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Export completed successfully',
                    'result' => $result
                ]);
            }

            // For direct download
            return $this->downloadFile($result['file_path'], $result['filename']);

        } catch (Exception $e) {
            Log::error('Inhabitants export failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Export failed: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export households data.
     */
    public function exportHouseholds(Request $request): JsonResponse|BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('households.export');

        $request->validate([
            'format' => 'required|in:excel,csv,pdf',
            'filters' => 'nullable|array',
            'options' => 'nullable|array',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            $filters = $request->get('filters', []);
            $options = $request->get('options', []);
            $format = $request->get('format', 'excel');

            Log::info('Starting households export', [
                'user_id' => $user->id,
                'format' => $format,
                'filters' => $filters,
                'options' => $options
            ]);

            $result = $this->exportService->exportHouseholds($filters, $format, $options, $user);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Export completed successfully',
                    'result' => $result
                ]);
            }

            // For direct download
            return $this->downloadFile($result['file_path'], $result['filename']);

        } catch (Exception $e) {
            Log::error('Households export failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Export failed: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export individual resident profile.
     */
    public function exportResidentProfile(Request $request, Inhabitant $inhabitant): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('view', $inhabitant);

        $request->validate([
            'options' => 'nullable|array',
        ]);

        try {
            $options = $request->get('options', []);

            Log::info('Exporting resident profile', [
                'user_id' => Auth::id(),
                'inhabitant_id' => $inhabitant->id,
                'options' => $options
            ]);

            $result = $this->exportService->exportResidentProfile($inhabitant, $options);

            return $this->downloadFile($result['file_path'], $result['filename']);

        } catch (Exception $e) {
            Log::error('Resident profile export failed', [
                'user_id' => Auth::id(),
                'inhabitant_id' => $inhabitant->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Profile export failed: ' . $e->getMessage());
        }
    }

    /**
     * Export household card.
     */
    public function exportHouseholdCard(Request $request, Household $household): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('view', $household);

        $request->validate([
            'options' => 'nullable|array',
        ]);

        try {
            $options = $request->get('options', []);

            Log::info('Exporting household card', [
                'user_id' => Auth::id(),
                'household_id' => $household->id,
                'options' => $options
            ]);

            $result = $this->exportService->exportHouseholdCard($household, $options);

            return $this->downloadFile($result['file_path'], $result['filename']);

        } catch (Exception $e) {
            Log::error('Household card export failed', [
                'user_id' => Auth::id(),
                'household_id' => $household->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Household card export failed: ' . $e->getMessage());
        }
    }

    /**
     * Get export preview/validation.
     */
    public function preview(Request $request): JsonResponse
    {
        Gate::authorize('inhabitants.export');

        $request->validate([
            'type' => 'required|in:inhabitants,households',
            'filters' => 'nullable|array',
            'options' => 'nullable|array',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            $type = $request->get('type');
            $filters = $request->get('filters', []);
            $options = $request->get('options', []);

            // Apply barangay scope for non-admin users
            if (!$user->hasRole(['admin', 'super_admin'])) {
                $filters['barangay_id'] = $user->barangay_id;
            }

            if ($type === 'inhabitants') {
                $query = \App\Models\Inhabitant::query();
            } else {
                $query = \App\Models\Household::query();
            }

            // Apply filters (simplified for preview)
            if (isset($filters['barangay_id']) && $filters['barangay_id']) {
                $query->where('barangay_id', $filters['barangay_id']);
            }

            if (isset($filters['status']) && $filters['status']) {
                $query->where('status', $filters['status']);
            }

            $totalCount = $query->count();
            $sampleData = $query->limit(5)->get();

            return response()->json([
                'success' => true,
                'preview' => [
                    'total_records' => $totalCount,
                    'sample_data' => $sampleData,
                    'estimated_file_size' => $this->estimateFileSize($totalCount, $type),
                    'filters_applied' => array_filter($filters),
                    'options_selected' => $options,
                ]
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Preview failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download exported file.
     */
    public function download(Request $request, string $filename): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('inhabitants.export');

        try {
            $filePath = "exports/{$filename}";
            
            if (!Storage::disk('private_documents')->exists($filePath)) {
                return back()->with('error', 'Export file not found or has expired.');
            }

            return $this->downloadFile($filePath, $filename);

        } catch (Exception $e) {
            Log::error('Export download failed', [
                'user_id' => Auth::id(),
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Download failed: ' . $e->getMessage());
        }
    }

    /**
     * Get export history.
     */
    public function history(): View
    {
        Gate::authorize('inhabitants.view');

        // TODO: Implement export history tracking in database
        // For now, return empty collection
        $exports = collect();

        return view('exports.history', [
            'exports' => $exports,
        ]);
    }

    /**
     * Cleanup old export files.
     */
    public function cleanup(): JsonResponse
    {
        Gate::authorize('inhabitants.export');

        try {
            $result = $this->exportService->cleanupOldExports();

            return response()->json([
                'success' => true,
                'message' => "Cleaned up {$result['deleted_count']} old export files",
                'result' => $result
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cleanup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download a file from private storage.
     */
    protected function downloadFile(string $filePath, string $filename): BinaryFileResponse
    {
        $fullPath = Storage::disk('private_documents')->path($filePath);
        
        return response()->download($fullPath, $filename, [
            'Content-Type' => $this->getMimeType($filename),
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    /**
     * Get MIME type for file.
     */
    protected function getMimeType(string $filename): string
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        return match ($extension) {
            'pdf' => 'application/pdf',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
            'csv' => 'text/csv',
            default => 'application/octet-stream',
        };
    }

    /**
     * Estimate file size based on record count.
     */
    protected function estimateFileSize(int $recordCount, string $type): string
    {
        // Rough estimates based on average data size
        $bytesPerRecord = match ($type) {
            'inhabitants' => 500, // ~500 bytes per inhabitant record
            'households' => 300,  // ~300 bytes per household record
            default => 400,
        };

        $estimatedBytes = $recordCount * $bytesPerRecord;

        if ($estimatedBytes < 1024) {
            return $estimatedBytes . ' B';
        } elseif ($estimatedBytes < 1048576) {
            return round($estimatedBytes / 1024, 1) . ' KB';
        } else {
            return round($estimatedBytes / 1048576, 1) . ' MB';
        }
    }
}
