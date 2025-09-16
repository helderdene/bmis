<?php

namespace App\Http\Controllers;

use App\Imports\InhabitantImport;
use App\Services\ImportService;
use App\Jobs\ProcessResidentImport;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class ImportController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
    }

    /**
     * Display the import page.
     */
    public function index(): View
    {
        Gate::authorize('inhabitants.import');

        /** @var \App\Models\User $user */
        $user = Auth::user();
        return view('imports.index', [
            'user' => $user,
            'barangay' => $user->barangay,
        ]);
    }

    /**
     * Display the import history.
     */
    public function history(): View
    {
        Gate::authorize('inhabitants.view');

        // TODO: Implement import history tracking in database
        // For now, return empty collection
        $imports = collect();

        return view('imports.history', [
            'imports' => $imports,
        ]);
    }

    /**
     * Download the import template.
     */
    public function downloadTemplate(Request $request)
    {
        Gate::authorize('inhabitants.import');

        $format = $request->get('format', 'xlsx');
        
        try {
            $template = ImportService::getImportTemplate();
            
            // Create a sample row to show the format
            $sampleData = [
                [
                    'first_name' => 'Juan',
                    'middle_name' => 'Santos',
                    'last_name' => 'Cruz',
                    'suffix' => '',
                    'birth_date' => '1990-01-15',
                    'gender' => 'Male',
                    'civil_status' => 'Single',
                    'address' => '123 Rizal Street',
                    'zone' => '1',
                    'mobile' => '09171234567',
                    'email' => 'juan.cruz@email.com',
                    'occupation' => 'Teacher',
                    'education' => 'College Graduate',
                    'religion' => 'Roman Catholic',
                    'ethnicity' => 'Filipino',
                    'citizenship' => 'Filipino',
                    'blood_type' => 'O+',
                    'height' => '170',
                    'weight' => '65',
                    'complexion' => 'Medium',
                    'registered_voter' => 'Yes',
                    'resident_voter' => 'Yes',
                    'is_senior' => 'No',
                    'is_4ps' => 'No',
                    'is_pwd' => 'No',
                    'pwd_type' => '',
                    'is_ip' => 'No',
                    'ip_tribe' => '',
                    'id_type' => 'PhilSys ID',
                    'id_number' => '1234-5678-9012',
                ],
                [
                    'first_name' => 'Maria',
                    'middle_name' => 'Reyes',
                    'last_name' => 'Garcia',
                    'suffix' => '',
                    'birth_date' => '1955-06-20',
                    'gender' => 'Female',
                    'civil_status' => 'Widowed',
                    'address' => '456 Bonifacio Avenue',
                    'zone' => '2',
                    'mobile' => '09189876543',
                    'email' => '',
                    'occupation' => 'Retired',
                    'education' => 'High School Graduate',
                    'religion' => 'Roman Catholic',
                    'ethnicity' => 'Filipino',
                    'citizenship' => 'Filipino',
                    'blood_type' => 'A+',
                    'height' => '155',
                    'weight' => '60',
                    'complexion' => 'Fair',
                    'registered_voter' => 'Yes',
                    'resident_voter' => 'Yes',
                    'is_senior' => 'Yes',
                    'is_4ps' => 'No',
                    'is_pwd' => 'No',
                    'pwd_type' => '',
                    'is_ip' => 'No',
                    'ip_tribe' => '',
                    'id_type' => 'Senior Citizen ID',
                    'id_number' => 'SC-2023-001',
                ]
            ];

            $filename = 'inhabitant_import_template_' . now()->format('Y-m-d');

            if ($format === 'csv') {
                return $this->generateCsvTemplate($template, $sampleData, $filename);
            } else {
                return $this->generateExcelTemplate($template, $sampleData, $filename);
            }

        } catch (Exception $e) {
            Log::error('Error generating import template', [
                'user_id' => Auth::id(),
                'format' => $format,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to generate import template. Please try again.');
        }
    }

    /**
     * Process file upload and start import.
     */
    public function upload(Request $request): JsonResponse|RedirectResponse
    {
        Gate::authorize('inhabitants.import');

        $request->validate([
            'import_file' => 'required|file|mimes:csv,xlsx,xls|max:10240', // 10MB max
            'import_options' => 'nullable|array',
            'import_options.check_duplicates' => 'boolean',
            'import_options.update_existing' => 'boolean',
            'import_options.skip_invalid' => 'boolean',
            'processing_mode' => 'required|in:sync,async',
        ]);

        try {
            $file = $request->file('import_file');
            /** @var \App\Models\User $user */
            $user = Auth::user();
            
            if (!$user->barangay_id) {
                return $this->respondWithError('You must be assigned to a barangay to import residents.');
            }

            $options = $request->get('import_options', []);
            $processingMode = $request->get('processing_mode', 'sync');

            Log::info('Starting inhabitant import', [
                'user_id' => $user->id,
                'barangay_id' => $user->barangay_id,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'processing_mode' => $processingMode,
                'options' => $options
            ]);

            if ($processingMode === 'async') {
                return $this->processAsyncImport($file, $user, $options, $request);
            } else {
                return $this->processSyncImport($file, $user, $options, $request);
            }

        } catch (Exception $e) {
            Log::error('Import upload failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Import failed: ' . $e->getMessage()
                ], 422);
            }

            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Process import synchronously (for smaller files).
     */
    protected function processSyncImport($file, $user, array $options, Request $request): JsonResponse|RedirectResponse
    {
        try {
            $import = new InhabitantImport($user, $options);
            
            Excel::import($import, $file);
            
            $results = $import->generateReport();

            Log::info('Synchronous import completed', $results['summary']);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Import completed successfully',
                    'results' => $results
                ]);
            }

            $message = "Import completed! Processed: {$results['summary']['success_count']} residents";
            if ($results['summary']['error_count'] > 0) {
                $message .= ", Errors: {$results['summary']['error_count']}";
            }

            return redirect()->route('imports.index')
                ->with('success', $message)
                ->with('import_results', $results);

        } catch (Exception $e) {
            Log::error('Synchronous import failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Process import asynchronously (for larger files).
     */
    protected function processAsyncImport($file, $user, array $options, Request $request): JsonResponse|RedirectResponse
    {
        try {
            // Store file temporarily for background processing
            $path = $file->store('imports/temp', 'private_documents');
            
            // Dispatch job for background processing
            ProcessResidentImport::dispatch($path, $user->id, $user->barangay->code ?? 'UNK', $options);

            Log::info('Asynchronous import job dispatched', [
                'user_id' => $user->id,
                'file_path' => $path,
                'options' => $options
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Import started successfully. You will be notified when processing is complete.',
                    'processing_mode' => 'async'
                ]);
            }

            return redirect()->route('imports.index')
                ->with('success', 'Import started successfully. Processing in the background. You will be notified when complete.');

        } catch (Exception $e) {
            Log::error('Asynchronous import dispatch failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Get import status (for async imports).
     */
    public function status(Request $request): JsonResponse
    {
        Gate::authorize('inhabitants.view');

        // TODO: Implement proper job status tracking
        // For now, return a basic response
        return response()->json([
            'status' => 'completed',
            'message' => 'Import status tracking not yet implemented'
        ]);
    }

    /**
     * Validate uploaded file without processing.
     */
    public function validateFile(Request $request): JsonResponse
    {
        Gate::authorize('inhabitants.import');

        $request->validate([
            'import_file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
        ]);

        try {
            $file = $request->file('import_file');
            
            // Basic file validation
            $validation = [
                'valid' => true,
                'file_size' => $file->getSize(),
                'file_type' => $file->getClientMimeType(),
                'estimated_rows' => 0,
                'errors' => [],
                'warnings' => []
            ];

            // Try to read first few rows to estimate content
            try {
                $reader = Excel::toArray(new class {}, $file);
                if (!empty($reader[0])) {
                    $validation['estimated_rows'] = count($reader[0]) - 1; // Exclude header
                    
                    // Check for required columns
                    $headers = array_map('strtolower', array_keys($reader[0][0] ?? []));
                    $requiredColumns = ['first_name', 'last_name', 'birth_date'];
                    
                    foreach ($requiredColumns as $required) {
                        if (!in_array($required, $headers)) {
                            $validation['errors'][] = "Missing required column: {$required}";
                            $validation['valid'] = false;
                        }
                    }

                    if ($validation['estimated_rows'] > 1000) {
                        $validation['warnings'][] = 'Large file detected. Consider using async processing mode.';
                    }
                }
            } catch (Exception $e) {
                $validation['errors'][] = 'Unable to read file content: ' . $e->getMessage();
                $validation['valid'] = false;
            }

            return response()->json($validation);

        } catch (Exception $e) {
            return response()->json([
                'valid' => false,
                'errors' => ['File validation failed: ' . $e->getMessage()]
            ], 422);
        }
    }

    /**
     * Generate CSV template.
     */
    protected function generateCsvTemplate(array $template, array $sampleData, string $filename)
    {
        $headers = array_keys($template);
        
        $csvContent = implode(',', $headers) . "\n";
        
        // Add sample data
        foreach ($sampleData as $row) {
            $values = [];
            foreach ($headers as $header) {
                $values[] = '"' . str_replace('"', '""', $row[$header] ?? '') . '"';
            }
            $csvContent .= implode(',', $values) . "\n";
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}.csv\"");
    }

    /**
     * Generate Excel template.
     */
    protected function generateExcelTemplate(array $template, array $sampleData, string $filename)
    {
        return Excel::download(new class($template, $sampleData) implements 
            \Maatwebsite\Excel\Concerns\FromArray,
            \Maatwebsite\Excel\Concerns\WithHeadings,
            \Maatwebsite\Excel\Concerns\WithStyles,
            \Maatwebsite\Excel\Concerns\ShouldAutoSize
        {
            protected $template;
            protected $sampleData;

            public function __construct($template, $sampleData)
            {
                $this->template = $template;
                $this->sampleData = $sampleData;
            }

            public function array(): array
            {
                return $this->sampleData;
            }

            public function headings(): array
            {
                return array_keys($this->template);
            }

            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
            {
                return [
                    1 => ['font' => ['bold' => true, 'color' => ['rgb' => '000000']], 'fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'E8F4FD']]],
                ];
            }
        }, "{$filename}.xlsx");
    }

    /**
     * Return JSON error response.
     */
    protected function respondWithError(string $message, int $status = 422): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $status);
    }
}
