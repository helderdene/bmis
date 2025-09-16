<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

class MonitorQueueStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:monitor 
                           {--watch : Watch queue status in real-time}
                           {--queue=* : Specific queues to monitor}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor BMIS queue system status and job statistics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('watch')) {
            $this->watchQueueStatus();
        } else {
            $this->displayQueueStatus();
        }
    }

    /**
     * Display current queue status.
     */
    private function displayQueueStatus(): void
    {
        $this->info('BMIS Queue System Status');
        $this->line('==========================');

        // Get job statistics
        $pendingJobs = $this->getPendingJobs();
        $failedJobs = $this->getFailedJobs();
        $completedJobs = $this->getCompletedJobsToday();

        // Display overview
        $this->table(
            ['Metric', 'Count'],
            [
                ['Pending Jobs', $pendingJobs->sum('count')],
                ['Failed Jobs', $failedJobs->count()],
                ['Jobs Today', $completedJobs],
                ['Total Queues', $pendingJobs->count()],
            ]
        );

        // Display pending jobs by queue
        if ($pendingJobs->isNotEmpty()) {
            $this->newLine();
            $this->info('Pending Jobs by Queue:');
            $this->table(
                ['Queue', 'Count', 'Oldest Job'],
                $pendingJobs->map(function ($job) {
                    return [
                        $job->queue,
                        $job->count,
                        $job->oldest_created_at ? 
                            now()->parse($job->oldest_created_at)->diffForHumans() : 
                            'N/A'
                    ];
                })->toArray()
            );
        }

        // Display recent failed jobs
        if ($failedJobs->isNotEmpty()) {
            $this->newLine();
            $this->error('Recent Failed Jobs:');
            $this->table(
                ['ID', 'Queue', 'Exception', 'Failed At'],
                $failedJobs->take(5)->map(function ($job) {
                    return [
                        $job->id,
                        $job->queue,
                        \Str::limit($job->exception, 50),
                        now()->parse($job->failed_at)->diffForHumans(),
                    ];
                })->toArray()
            );
        }

        // Display queue worker suggestions
        $this->suggestWorkerCommands($pendingJobs);
    }

    /**
     * Watch queue status in real-time.
     */
    private function watchQueueStatus(): void
    {
        $this->info('Watching queue status... Press Ctrl+C to exit');
        
        while (true) {
            system('clear');
            $this->displayQueueStatus();
            sleep(5);
        }
    }

    /**
     * Get pending jobs grouped by queue.
     */
    private function getPendingJobs()
    {
        return DB::table('jobs')
            ->select('queue', DB::raw('COUNT(*) as count'), DB::raw('MIN(created_at) as oldest_created_at'))
            ->groupBy('queue')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * Get recent failed jobs.
     */
    private function getFailedJobs()
    {
        return DB::table('failed_jobs')
            ->select('id', 'queue', 'exception', 'failed_at')
            ->orderBy('failed_at', 'desc')
            ->get();
    }

    /**
     * Get count of jobs completed today.
     */
    private function getCompletedJobsToday(): int
    {
        // This is an approximation since Laravel doesn't track completed jobs by default
        // In production, you might want to implement job completion logging
        return 0; // Placeholder
    }

    /**
     * Suggest worker commands based on pending jobs.
     */
    private function suggestWorkerCommands($pendingJobs): void
    {
        if ($pendingJobs->isEmpty()) {
            $this->info('✅ No pending jobs. Queue system is idle.');
            return;
        }

        $this->newLine();
        $this->comment('Suggested Worker Commands:');

        foreach ($pendingJobs as $job) {
            if ($job->count > 0) {
                $this->line("php artisan queue:work --queue={$job->queue} --timeout=3600");
            }
        }

        $this->newLine();
        $this->comment('To process all queues with priority:');
        $this->line('php artisan queue:work --queue=high_priority,default,reports,low_priority');

        if ($pendingJobs->where('queue', 'reports')->first()?->count > 0) {
            $this->newLine();
            $this->warn('Reports queue has pending jobs. Consider dedicating a worker:');
            $this->line('php artisan queue:work --queue=reports --timeout=7200');
        }
    }
}
