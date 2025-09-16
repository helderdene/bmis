<?php

namespace App\Imports;

use App\Models\Inhabitant;
use App\Models\User;
use App\Services\ImportService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithProgressBar;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Facades\Log;
use Exception;

class InhabitantImport implements 
    ToCollection, 
    WithHeadingRow, 
    WithBatchInserts, 
    WithChunkReading, 
    WithProgressBar,
    SkipsOnError,
    SkipsOnFailure
{
    use Importable, SkipsErrors, SkipsFailures;

    protected User $user;
    protected ImportService $importService;
    protected array $options;
    protected array $importResults;

    public function __construct(User $user, array $options = [])
    {
        $this->user = $user;
        $this->importService = new ImportService();
        $this->options = array_merge([
            'check_duplicates' => true,
            'update_existing' => false,
            'skip_invalid' => true,
        ], $options);
        
        $this->importResults = [
            'success_count' => 0,
            'error_count' => 0,
            'skipped_count' => 0,
            'errors' => [],
            'warnings' => [],
        ];
    }

    /**
     * Process the collection of rows.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        try {
            Log::info('Processing inhabitant import collection', [
                'user_id' => $this->user->id,
                'row_count' => $rows->count(),
                'options' => $this->options
            ]);

            // Convert collection to array for processing
            $data = $rows->map(function ($row) {
                return $row->toArray();
            })->toArray();

            // Process the import using our ImportService
            $this->importResults = $this->importService->processInhabitantImport(
                $data, 
                $this->user, 
                $this->options
            );

            Log::info('Inhabitant import collection processed', $this->importResults);

        } catch (Exception $e) {
            Log::error('Error processing inhabitant import collection', [
                'user_id' => $this->user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    /**
     * Get the import results.
     */
    public function getImportResults(): array
    {
        return $this->importResults;
    }

    /**
     * Handle errors during import.
     */
    public function onError(\Throwable $error)
    {
        Log::error('Import error occurred', [
            'user_id' => $this->user->id,
            'error' => $error->getMessage(),
            'file' => $error->getFile(),
            'line' => $error->getLine()
        ]);
    }

    /**
     * Handle validation failures during import.
     */
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::warning('Import validation failure', [
                'user_id' => $this->user->id,
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values()
            ]);

            $this->importResults['errors'][] = [
                'line' => $failure->row(),
                'type' => 'Validation Error',
                'details' => [
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors()
                ],
                'data' => $failure->values(),
                'timestamp' => now()->toISOString(),
            ];
        }
    }

    /**
     * Set the batch size for processing.
     */
    public function batchSize(): int
    {
        return 100;
    }

    /**
     * Set the chunk size for reading.
     */
    public function chunkSize(): int
    {
        return 500;
    }

    /**
     * Get the heading row for mapping.
     */
    public function headingRow(): int
    {
        return 1;
    }

    /**
     * Get rules for row validation (basic validation, detailed validation is in ImportService).
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
        ];
    }

    /**
     * Customize the validation error attributes.
     */
    public function customValidationAttributes(): array
    {
        return [
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'birth_date' => 'Birth Date',
        ];
    }

    /**
     * Customize the validation error messages.
     */
    public function customValidationMessages(): array
    {
        return [
            'first_name.required' => 'First name is required for each resident.',
            'last_name.required' => 'Last name is required for each resident.',
            'birth_date.required' => 'Birth date is required for each resident.',
            'birth_date.date' => 'Birth date must be a valid date format.',
        ];
    }

    /**
     * Prepare rows for validation and processing.
     */
    public function prepareForValidation($data, $index)
    {
        // Clean and prepare data before validation
        $cleaned = [];
        
        foreach ($data as $key => $value) {
            // Convert header keys to lowercase and replace spaces with underscores
            $normalizedKey = strtolower(str_replace([' ', '-'], '_', trim($key)));
            $cleanedValue = is_string($value) ? trim($value) : $value;
            
            // Skip empty values but keep null values
            if ($cleanedValue !== '') {
                $cleaned[$normalizedKey] = $cleanedValue;
            }
        }

        return $cleaned;
    }

    /**
     * Get the total number of errors.
     */
    public function getErrorCount(): int
    {
        return count($this->errors()) + $this->importResults['error_count'];
    }

    /**
     * Get the total number of successful imports.
     */
    public function getSuccessCount(): int
    {
        return $this->importResults['success_count'];
    }

    /**
     * Get detailed error report.
     */
    public function getDetailedErrors(): array
    {
        $laravelExcelErrors = collect($this->errors())->map(function ($error) {
            return [
                'line' => 'Unknown',
                'type' => 'Laravel Excel Error',
                'details' => $error->getMessage(),
                'data' => [],
                'timestamp' => now()->toISOString(),
            ];
        })->toArray();

        $validationErrors = collect($this->failures())->map(function (Failure $failure) {
            return [
                'line' => $failure->row(),
                'type' => 'Validation Failure',
                'details' => [
                    'attribute' => $failure->attribute(),
                    'errors' => $failure->errors()
                ],
                'data' => $failure->values(),
                'timestamp' => now()->toISOString(),
            ];
        })->toArray();

        return array_merge(
            $laravelExcelErrors,
            $validationErrors,
            $this->importResults['errors'] ?? []
        );
    }

    /**
     * Get import summary.
     */
    public function getSummary(): array
    {
        return [
            'total_processed' => $this->getSuccessCount() + $this->getErrorCount(),
            'success_count' => $this->getSuccessCount(),
            'error_count' => $this->getErrorCount(),
            'skipped_count' => $this->importResults['skipped_count'] ?? 0,
            'warnings_count' => count($this->importResults['warnings'] ?? []),
            'user_id' => $this->user->id,
            'barangay_id' => $this->user->barangay_id,
            'imported_at' => now(),
            'options' => $this->options,
        ];
    }

    /**
     * Generate a detailed import report.
     */
    public function generateReport(): array
    {
        return [
            'summary' => $this->getSummary(),
            'errors' => $this->getDetailedErrors(),
            'warnings' => $this->importResults['warnings'] ?? [],
            'options_used' => $this->options,
            'processing_time' => microtime(true) - ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true)),
        ];
    }
}
