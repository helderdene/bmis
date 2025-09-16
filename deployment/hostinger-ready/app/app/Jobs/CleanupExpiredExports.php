<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\FileStorageService;
use Exception;

class CleanupExpiredExports implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 2;

    /**
     * The maximum number of seconds the job should run.
     *
     * @var int
     */
    public $timeout = 300; // 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->onQueue('low_priority');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting export cleanup job', [
                'job_id' => $this->job->getJobId(),
                'started_at' => now(),
            ]);

            $fileStorageService = new FileStorageService();
            $deletedCount = $fileStorageService->cleanupExpiredExports();

            Log::info('Export cleanup completed', [
                'deleted_files' => $deletedCount,
                'completed_at' => now(),
            ]);

        } catch (Exception $e) {
            Log::error('Export cleanup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error('Export cleanup job failed permanently', [
            'exception' => $exception->getMessage(),
            'job_id' => $this->job?->getJobId(),
        ]);
    }
}
