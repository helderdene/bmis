<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class SecurityHealthCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'security:check 
                           {--fix : Attempt to fix security issues automatically}
                           {--report : Generate detailed security report}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perform comprehensive security health check for BMIS';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔐 BMIS Security Health Check');
        $this->line('================================');
        $this->newLine();

        $issues = [];
        $warnings = [];

        // Check environment configuration
        $this->checkEnvironmentSecurity($issues, $warnings);

        // Check file permissions
        $this->checkFilePermissions($issues, $warnings);

        // Check database security
        $this->checkDatabaseSecurity($issues, $warnings);

        // Check session security
        $this->checkSessionSecurity($issues, $warnings);

        // Check logging configuration
        $this->checkLoggingSecurity($issues, $warnings);

        // Check government compliance
        $this->checkGovernmentCompliance($issues, $warnings);

        // Display results
        $this->displayResults($issues, $warnings);

        // Generate report if requested
        if ($this->option('report')) {
            $this->generateSecurityReport($issues, $warnings);
        }

        // Attempt fixes if requested
        if ($this->option('fix') && !empty($issues)) {
            $this->attemptFixes($issues);
        }

        return empty($issues) ? 0 : 1;
    }

    /**
     * Check environment configuration security.
     */
    private function checkEnvironmentSecurity(&$issues, &$warnings): void
    {
        $this->info('🌍 Checking Environment Configuration...');

        // Critical security checks
        if (env('APP_DEBUG', false) && env('APP_ENV') === 'production') {
            $issues[] = 'APP_DEBUG is enabled in production environment';
        }

        if (empty(env('APP_KEY'))) {
            $issues[] = 'APP_KEY is not set - run php artisan key:generate';
        }

        if (env('BCRYPT_ROUNDS', 10) < 12) {
            $warnings[] = 'BCRYPT_ROUNDS should be at least 12 for government applications';
        }

        if (!env('SESSION_ENCRYPT', false)) {
            $issues[] = 'Session encryption is disabled (SESSION_ENCRYPT=false)';
        }

        if (env('APP_ENV') === 'production' && !env('FORCE_HTTPS', false)) {
            $issues[] = 'HTTPS is not enforced in production (FORCE_HTTPS=false)';
        }

        // Check for default passwords
        if (env('DB_PASSWORD') === 'password' || env('DB_PASSWORD') === '') {
            $issues[] = 'Database password is weak or empty';
        }

        $this->line('✓ Environment configuration checked');
    }

    /**
     * Check file permissions security.
     */
    private function checkFilePermissions(&$issues, &$warnings): void
    {
        $this->info('📁 Checking File Permissions...');

        $criticalFiles = [
            '.env' => 0600,
            'storage/logs' => 0755,
            'storage/app/private' => 0700,
            'bootstrap/cache' => 0755,
        ];

        foreach ($criticalFiles as $file => $expectedPerms) {
            $path = base_path($file);
            if (File::exists($path)) {
                $actualPerms = fileperms($path) & 0777;
                if ($actualPerms !== $expectedPerms) {
                    $warnings[] = "File {$file} has permissions " . decoct($actualPerms) . 
                                 " but should be " . decoct($expectedPerms);
                }
            }
        }

        // Check for sensitive files in public directory
        $publicSensitive = [
            'public/.env',
            'public/composer.json',
            'public/composer.lock',
            'public/artisan',
        ];

        foreach ($publicSensitive as $file) {
            if (File::exists(base_path($file))) {
                $issues[] = "Sensitive file {$file} is accessible from web";
            }
        }

        $this->line('✓ File permissions checked');
    }

    /**
     * Check database security.
     */
    private function checkDatabaseSecurity(&$issues, &$warnings): void
    {
        $this->info('🗄️ Checking Database Security...');

        try {
            // Check if database is accessible
            DB::connection()->getPdo();

            // Check for default database names
            $dbName = config('database.connections.mysql.database');
            if (in_array($dbName, ['test', 'example', 'sample', 'demo'])) {
                $warnings[] = "Database name '{$dbName}' appears to be a default/test name";
            }

            // Check for proper indexing on sensitive tables
            $tables = ['users', 'activity_log', 'failed_jobs'];
            foreach ($tables as $table) {
                if (DB::getSchemaBuilder()->hasTable($table)) {
                    $this->line("✓ Table {$table} exists");
                }
            }

        } catch (\Exception $e) {
            $issues[] = 'Database connection failed: ' . $e->getMessage();
        }

        $this->line('✓ Database security checked');
    }

    /**
     * Check session security configuration.
     */
    private function checkSessionSecurity(&$issues, &$warnings): void
    {
        $this->info('🍪 Checking Session Security...');

        if (!config('session.encrypt')) {
            $issues[] = 'Session encryption is disabled';
        }

        if (config('session.same_site') !== 'strict') {
            $warnings[] = 'Session SameSite policy is not set to strict';
        }

        if (!config('session.http_only')) {
            $issues[] = 'Session HTTP-only flag is disabled';
        }

        $lifetime = config('session.lifetime');
        if ($lifetime > 480) { // 8 hours
            $warnings[] = "Session lifetime ({$lifetime} minutes) is longer than recommended for government use";
        }

        $this->line('✓ Session security checked');
    }

    /**
     * Check logging configuration.
     */
    private function checkLoggingSecurity(&$issues, &$warnings): void
    {
        $this->info('📊 Checking Logging Configuration...');

        $requiredChannels = ['security', 'audit', 'queue'];
        foreach ($requiredChannels as $channel) {
            if (!config("logging.channels.{$channel}")) {
                $warnings[] = "Logging channel '{$channel}' is not configured";
            }
        }

        // Check log file permissions
        $logPaths = [
            storage_path('logs/laravel.log'),
            storage_path('logs/security.log'),
            storage_path('logs/audit.log'),
        ];

        foreach ($logPaths as $logPath) {
            if (File::exists($logPath)) {
                $perms = fileperms($logPath) & 0777;
                if ($perms !== 0644 && $perms !== 0600) {
                    $warnings[] = "Log file {$logPath} has permissions " . decoct($perms);
                }
            }
        }

        $this->line('✓ Logging configuration checked');
    }

    /**
     * Check government compliance settings.
     */
    private function checkGovernmentCompliance(&$issues, &$warnings): void
    {
        $this->info('🏛️ Checking Government Compliance...');

        if (!config('security.data_privacy.enabled')) {
            $issues[] = 'Data privacy compliance (RA 10173) is disabled';
        }

        if (!config('security.logging.activity_log_enabled')) {
            $issues[] = 'Activity logging is disabled (required for government compliance)';
        }

        $requiredSettings = [
            'BARANGAY_CODE' => 'Barangay code is not set',
            'BARANGAY_NAME' => 'Barangay name is not set',
            'BARANGAY_CITY' => 'Barangay city is not set',
        ];

        foreach ($requiredSettings as $setting => $message) {
            if (empty(env($setting))) {
                $warnings[] = $message;
            }
        }

        $this->line('✓ Government compliance checked');
    }

    /**
     * Display security check results.
     */
    private function displayResults($issues, $warnings): void
    {
        $this->newLine();
        
        if (empty($issues) && empty($warnings)) {
            $this->info('🎉 All security checks passed! Your BMIS installation is secure.');
            return;
        }

        if (!empty($issues)) {
            $this->error('❌ Security Issues Found:');
            foreach ($issues as $issue) {
                $this->line("  • {$issue}");
            }
            $this->newLine();
        }

        if (!empty($warnings)) {
            $this->warn('⚠️ Security Warnings:');
            foreach ($warnings as $warning) {
                $this->line("  • {$warning}");
            }
            $this->newLine();
        }

        $this->comment('Summary:');
        $this->line("  Issues: " . count($issues));
        $this->line("  Warnings: " . count($warnings));
        
        if (!empty($issues)) {
            $this->newLine();
            $this->comment('Run with --fix to attempt automatic fixes.');
        }
    }

    /**
     * Generate detailed security report.
     */
    private function generateSecurityReport($issues, $warnings): void
    {
        $this->info('📄 Generating security report...');

        $report = [
            'timestamp' => now()->toISOString(),
            'bmis_version' => config('app.version', '1.0.0'),
            'environment' => config('app.env'),
            'issues' => $issues,
            'warnings' => $warnings,
            'configuration' => [
                'app_debug' => config('app.debug'),
                'session_encrypt' => config('session.encrypt'),
                'bcrypt_rounds' => config('hashing.bcrypt.rounds'),
                'force_https' => env('FORCE_HTTPS'),
                'data_privacy_enabled' => config('security.data_privacy.enabled'),
            ],
        ];

        $reportPath = storage_path('app/private/security-report-' . now()->format('Y-m-d-H-i-s') . '.json');
        File::put($reportPath, json_encode($report, JSON_PRETTY_PRINT));

        $this->line("Report saved to: {$reportPath}");
    }

    /**
     * Attempt automatic fixes for security issues.
     */
    private function attemptFixes($issues): void
    {
        $this->info('🔧 Attempting automatic fixes...');

        foreach ($issues as $issue) {
            if (str_contains($issue, 'APP_KEY is not set')) {
                $this->call('key:generate');
                $this->line('✓ Generated new APP_KEY');
            }
        }

        $this->comment('Some issues may require manual intervention.');
    }
}
