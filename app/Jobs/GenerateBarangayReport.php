<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Services\FileStorageService;
use App\Models\User;
use App\Models\Barangay;
use Exception;

class GenerateBarangayReport implements ShouldQueue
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
    public $timeout = 3600; // 1 hour for complex reports

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $reportType,
        public array $parameters,
        public int $userId,
        public ?string $barangayCode = null
    ) {
        $this->onQueue('reports');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting barangay report generation', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'barangay_code' => $this->barangayCode,
                'parameters' => $this->parameters,
                'job_id' => $this->job->getJobId(),
            ]);

            $user = User::findOrFail($this->userId);
            $fileStorageService = new FileStorageService();

            // Generate report based on type
            $reportContent = $this->generateReport();

            // Store the report
            $filename = $this->generateReportFilename();
            $result = $fileStorageService->storeExport(
                $reportContent,
                $filename,
                $this->getReportFormat()
            );

            Log::info('Barangay report generated successfully', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'file_path' => $result['path'],
                'file_size' => strlen($reportContent),
            ]);

            // Here you would typically notify the user that their report is ready
            // Notification::send($user, new ReportReadyNotification($result));

        } catch (Exception $e) {
            Log::error('Barangay report generation failed', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Generate the report content based on type.
     */
    private function generateReport(): string
    {
        return match($this->reportType) {
            'population_summary' => $this->generatePopulationSummary(),
            'demographic_breakdown' => $this->generateDemographicBreakdown(),
            'household_listing' => $this->generateHouseholdListing(),
            'senior_citizens' => $this->generateSeniorCitizensReport(),
            'pwd_listing' => $this->generatePWDListing(),
            'voter_registration' => $this->generateVoterRegistration(),
            'barangay_officials' => $this->generateBarangayOfficials(),
            default => throw new Exception("Unknown report type: {$this->reportType}")
        };
    }

    /**
     * Generate population summary report.
     */
    private function generatePopulationSummary(): string
    {
        $barangay = $this->barangayCode ? 
            Barangay::where('code', $this->barangayCode)->first() : 
            null;

        $data = [
            'title' => 'Population Summary Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'barangay' => $barangay?->name ?? 'All Barangays',
            'district' => $barangay?->district ?? 'All Districts',
            'legislative_district' => $barangay?->legislative_district ?? 'All Legislative Districts',
        ];

        if ($barangay) {
            $data['statistics'] = [
                'total_population' => $barangay->population ?? 0,
                'total_households' => $barangay->households ?? 0,
                'registered_voters' => $barangay->voters ?? 0,
                'density_per_sqkm' => 'N/A', // Would calculate if area data available
            ];
        } else {
            // Aggregate data for all barangays
            $totals = Barangay::selectRaw('
                SUM(population) as total_population,
                SUM(households) as total_households,
                SUM(voters) as total_voters,
                COUNT(*) as total_barangays
            ')->first();

            $data['statistics'] = [
                'total_barangays' => $totals->total_barangays,
                'total_population' => $totals->total_population ?? 0,
                'total_households' => $totals->total_households ?? 0,
                'registered_voters' => $totals->total_voters ?? 0,
            ];
        }

        // Generate PDF or Excel content (simplified for demo)
        return $this->formatAsHTML($data);
    }

    /**
     * Generate demographic breakdown report.
     */
    private function generateDemographicBreakdown(): string
    {
        // This would integrate with Inhabitant model when available
        $data = [
            'title' => 'Demographic Breakdown Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'barangay' => $this->barangayCode ? 
                Barangay::where('code', $this->barangayCode)->value('name') : 
                'All Barangays',
            'demographics' => [
                'age_groups' => [
                    '0-17' => 'To be calculated from Inhabitant data',
                    '18-59' => 'To be calculated from Inhabitant data',
                    '60+' => 'To be calculated from Inhabitant data',
                ],
                'gender' => [
                    'male' => 'To be calculated from Inhabitant data',
                    'female' => 'To be calculated from Inhabitant data',
                ],
                'civil_status' => [
                    'single' => 'To be calculated from Inhabitant data',
                    'married' => 'To be calculated from Inhabitant data',
                    'widowed' => 'To be calculated from Inhabitant data',
                ],
            ],
        ];

        return $this->formatAsHTML($data);
    }

    /**
     * Generate other report types (placeholder implementations).
     */
    private function generateHouseholdListing(): string
    {
        return $this->formatAsHTML([
            'title' => 'Household Listing Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'content' => 'Household data will be available after Household model implementation',
        ]);
    }

    private function generateSeniorCitizensReport(): string
    {
        return $this->formatAsHTML([
            'title' => 'Senior Citizens Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'content' => 'Senior citizen data will be available after Inhabitant model implementation',
        ]);
    }

    private function generatePWDListing(): string
    {
        return $this->formatAsHTML([
            'title' => 'PWD Listing Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'content' => 'PWD data will be available after Inhabitant model implementation',
        ]);
    }

    private function generateVoterRegistration(): string
    {
        return $this->formatAsHTML([
            'title' => 'Voter Registration Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'content' => 'Voter data will be available after Inhabitant model implementation',
        ]);
    }

    private function generateBarangayOfficials(): string
    {
        return $this->formatAsHTML([
            'title' => 'Barangay Officials Report',
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'content' => 'Officials data will be available after Officials model implementation',
        ]);
    }

    /**
     * Format data as HTML (can be converted to PDF later).
     */
    private function formatAsHTML(array $data): string
    {
        $html = "<!DOCTYPE html>
<html>
<head>
    <title>{$data['title']}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 20px; }
        .statistics { margin: 20px 0; }
        .statistics table { width: 100%; border-collapse: collapse; }
        .statistics th, .statistics td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .statistics th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class='header'>
        <h1>{$data['title']}</h1>
        <p>Generated on: {$data['generated_at']}</p>
    </div>";

        if (isset($data['barangay'])) {
            $html .= "<div class='info'><strong>Barangay:</strong> {$data['barangay']}</div>";
        }

        if (isset($data['statistics'])) {
            $html .= "<div class='statistics'><h2>Statistics</h2><table>";
            foreach ($data['statistics'] as $key => $value) {
                $label = ucwords(str_replace('_', ' ', $key));
                $html .= "<tr><th>{$label}</th><td>" . number_format($value) . "</td></tr>";
            }
            $html .= "</table></div>";
        }

        if (isset($data['content'])) {
            $html .= "<div class='content'>{$data['content']}</div>";
        }

        $html .= "</body></html>";

        return $html;
    }

    /**
     * Generate report filename.
     */
    private function generateReportFilename(): string
    {
        $timestamp = now()->format('Y_m_d_His');
        $barangay = $this->barangayCode ? "_{$this->barangayCode}" : '_all';
        return "{$this->reportType}{$barangay}_{$timestamp}";
    }

    /**
     * Get report format.
     */
    private function getReportFormat(): string
    {
        return $this->parameters['format'] ?? 'html';
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error('Report generation job failed permanently', [
            'report_type' => $this->reportType,
            'user_id' => $this->userId,
            'exception' => $exception->getMessage(),
            'job_id' => $this->job?->getJobId(),
        ]);

        // Notify user of failure
        // Notification::send($user, new ReportFailedNotification($this->reportType, $exception));
    }
}
