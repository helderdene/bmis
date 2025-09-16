<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\FileStorageService;
use App\Services\ImportService;
use App\Imports\InhabitantImport;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use Exception;

class ProcessResidentImport implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The maximum number of seconds the job should run.
     *
     * @var int
     */
    public $timeout = 1800; // 30 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $filePath,
        public int $userId,
        public string $barangayCode,
        public array $importOptions = []
    ) {
        $this->onQueue('high_priority');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting async resident import', [
                'file_path' => $this->filePath,
                'user_id' => $this->userId,
                'barangay_code' => $this->barangayCode,
                'job_id' => $this->job->getJobId(),
                'options' => $this->importOptions,
            ]);

            $user = User::findOrFail($this->userId);
            
            // Validate user has barangay assignment
            if (!$user->barangay_id) {
                throw new Exception("User must be assigned to a barangay to import residents");
            }
            
            // Validate file exists
            if (!Storage::disk('private_documents')->exists($this->filePath)) {
                throw new Exception("Import file not found: {$this->filePath}");
            }

            // Process the import using our InhabitantImport class
            $import = new InhabitantImport($user, $this->importOptions);
            
            Excel::import($import, $this->filePath, 'private_documents');
            
            $results = $import->generateReport();

            // Clean up import file after successful processing
            Storage::disk('private_documents')->delete($this->filePath);

            Log::info('Async resident import completed successfully', [
                'file_path' => $this->filePath,
                'user_id' => $this->userId,
                'barangay_code' => $this->barangayCode,
                'results' => $results['summary'],
            ]);

            // TODO: Send notification to user about completion
            // Notification::send($user, new ImportCompletedNotification($results));

        } catch (Exception $e) {
            Log::error('Async resident import failed', [
                'file_path' => $this->filePath,
                'user_id' => $this->userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // TODO: Send notification to user about failure
            // Notification::send($user, new ImportFailedNotification($this->filePath, $e));

            // Re-throw to mark job as failed
            throw $e;
        }
    }


    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error('Resident import job failed permanently', [
            'file_path' => $this->filePath,
            'user_id' => $this->userId,
            'exception' => $exception->getMessage(),
            'job_id' => $this->job?->getJobId(),
        ]);

        // Could send notification to the user here
        // Notification::send($user, new ImportFailedNotification($this->filePath, $exception));
    }
}
