<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GenerateResidents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'residents:generate 
                            {count=500 : Number of residents to generate}
                            {--barangay= : Specific barangay code to generate residents for}
                            {--district= : Generate residents for a specific district}
                            {--batch-size=50 : Number of residents to create per batch}
                            {--with-programs : Also assign residents to government programs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sample residents distributed across barangays for the BMIS system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->argument('count');
        $specificBarangay = $this->option('barangay');
        $specificDistrict = $this->option('district');
        $batchSize = (int) $this->option('batch-size');
        $withPrograms = $this->option('with-programs');

        // Validate batch size
        if ($batchSize < 1 || $batchSize > 100) {
            $this->error('Batch size must be between 1 and 100');
            return 1;
        }

        // Get target barangays
        $targetBarangays = $this->getTargetBarangays($specificBarangay, $specificDistrict);
        
        if ($targetBarangays->isEmpty()) {
            $this->error('No barangays found for the specified criteria.');
            return 1;
        }

        // Check if we have users to assign as creators
        $availableUsers = User::active()->get();
        if ($availableUsers->isEmpty()) {
            $this->error('No active users found. Please create users first.');
            return 1;
        }

        $this->info("Generating {$count} residents across " . $targetBarangays->count() . " barangays...");
        $this->info("Distribution strategy: " . $this->getDistributionStrategy($targetBarangays->count()));
        $this->newLine();

        // Calculate distribution
        $distribution = $this->calculateDistribution($count, $targetBarangays);
        
        // Show distribution preview
        $this->showDistributionPreview($distribution);
        
        if (!$this->confirm('Proceed with generation?', true)) {
            $this->info('Generation cancelled.');
            return 0;
        }

        $this->newLine();
        $progressBar = $this->output->createProgressBar($count);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Starting generation...');
        $progressBar->start();

        $totalGenerated = 0;
        $errors = 0;

        foreach ($distribution as $barangayCode => $residentCount) {
            $barangay = $targetBarangays->where('code', $barangayCode)->first();
            $progressBar->setMessage("Generating for {$barangay->name}...");
            
            $result = $this->generateResidentsForBarangay(
                $barangay, 
                $residentCount, 
                $batchSize, 
                $availableUsers,
                $progressBar
            );
            
            $totalGenerated += $result['generated'];
            $errors += $result['errors'];
        }

        $progressBar->setMessage('Generation completed!');
        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->displayResults($totalGenerated, $errors, $targetBarangays);

        // Optionally assign to programs
        if ($withPrograms) {
            $this->assignToPrograms($totalGenerated);
        }

        return 0;
    }

    /**
     * Get target barangays based on options.
     */
    protected function getTargetBarangays($specificBarangay = null, $specificDistrict = null)
    {
        $query = Barangay::query();

        if ($specificBarangay) {
            return $query->where('code', $specificBarangay)->get();
        }

        if ($specificDistrict) {
            return $query->where('district', $specificDistrict)->get();
        }

        // Select a representative sample of barangays from different districts
        // This gives better distribution than using all 905 barangays
        $distinctDistricts = Barangay::select('district')
            ->groupBy('district')
            ->limit(20)
            ->pluck('district');
            
        return Barangay::whereIn('district', $distinctDistricts)
            ->orderBy('district')
            ->orderBy('name')
            ->limit(50) // Limit total barangays for better performance
            ->get();
    }

    /**
     * Get distribution strategy description.
     */
    protected function getDistributionStrategy($barangayCount): string
    {
        if ($barangayCount <= 10) {
            return "Even distribution across selected barangays";
        } elseif ($barangayCount <= 50) {
            return "Weighted distribution with some variation";
        } else {
            return "Representative sample from major districts";
        }
    }

    /**
     * Calculate how to distribute residents across barangays.
     */
    protected function calculateDistribution(int $totalCount, $barangays): array
    {
        $distribution = [];
        $barangayCount = $barangays->count();
        
        if ($barangayCount === 0) {
            return $distribution;
        }

        // Base distribution
        $basePerBarangay = intval($totalCount / $barangayCount);
        $remainder = $totalCount % $barangayCount;

        foreach ($barangays as $index => $barangay) {
            $count = $basePerBarangay;
            
            // Distribute remainder to first few barangays
            if ($index < $remainder) {
                $count++;
            }

            // Add some variation for realism (10-30% variation)
            if ($basePerBarangay > 5) {
                $variation = rand(-intval($basePerBarangay * 0.1), intval($basePerBarangay * 0.3));
                $count = max(1, $count + $variation);
            }

            $distribution[$barangay->code] = $count;
        }

        // Ensure we have the exact total by adjusting the last barangay
        $actualTotal = array_sum($distribution);
        $lastBarangay = $barangays->last();
        $distribution[$lastBarangay->code] += ($totalCount - $actualTotal);

        return $distribution;
    }

    /**
     * Show distribution preview.
     */
    protected function showDistributionPreview(array $distribution): void
    {
        $this->line('<fg=cyan>Distribution Preview (Top 10):</fg=cyan>');
        
        $preview = array_slice($distribution, 0, 10, true);
        $table = [];
        
        foreach ($preview as $barangayCode => $count) {
            $barangay = Barangay::where('code', $barangayCode)->first();
            $table[] = [
                $barangayCode,
                $barangay->name ?? 'Unknown',
                $barangay->district ?? 'N/A',
                $count
            ];
        }

        if (count($distribution) > 10) {
            $remaining = array_slice($distribution, 10);
            $table[] = ['...', '... and ' . count($remaining) . ' more barangays', '...', array_sum($remaining)];
        }

        $this->table(['Code', 'Barangay Name', 'District', 'Residents'], $table);
    }

    /**
     * Generate residents for a specific barangay.
     */
    protected function generateResidentsForBarangay($barangay, $count, $batchSize, $users, $progressBar): array
    {
        $generated = 0;
        $errors = 0;
        $batches = ceil($count / $batchSize);

        for ($batch = 0; $batch < $batches; $batch++) {
            $currentBatchSize = min($batchSize, $count - $generated);
            
            try {
                DB::transaction(function() use ($barangay, $currentBatchSize, $users, &$generated) {
                    $residents = Inhabitant::factory()
                        ->count($currentBatchSize)
                        ->create([
                            'barangay_id' => $barangay->id,
                            'created_by' => $users->random()->id,
                            'registered_at' => now(),
                        ]);
                    
                    $generated += $currentBatchSize;
                });
                
                $progressBar->advance($currentBatchSize);
                
            } catch (\Exception $e) {
                $this->error("\nError generating batch for {$barangay->name}: " . $e->getMessage());
                $errors += $currentBatchSize;
                $progressBar->advance($currentBatchSize);
            }
            
            // Small delay to prevent overwhelming the system
            if ($batch % 10 === 0) {
                usleep(100000); // 0.1 second
            }
        }

        return ['generated' => $generated, 'errors' => $errors];
    }

    /**
     * Display generation results.
     */
    protected function displayResults($totalGenerated, $errors, $targetBarangays): void
    {
        $this->info('✅ Resident generation completed!');
        $this->newLine();

        // Summary table
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Residents Generated', number_format($totalGenerated)],
                ['Target Barangays', $targetBarangays->count()],
                ['Errors', $errors],
                ['Success Rate', $errors > 0 ? round((($totalGenerated / ($totalGenerated + $errors)) * 100), 2) . '%' : '100%'],
            ]
        );

        // Show current database stats
        $this->newLine();
        $this->line('<fg=cyan>📊 Current Database Statistics:</fg=cyan>');
        
        $totalResidents = Inhabitant::count();
        $maleCount = Inhabitant::where('gender', 'male')->count();
        $femaleCount = Inhabitant::where('gender', 'female')->count();
        $seniorCount = Inhabitant::where('is_senior', true)->count();
        $pwdCount = Inhabitant::where('is_pwd', true)->count();
        $voterCount = Inhabitant::where('registered_voter', true)->count();

        $this->table(
            ['Category', 'Count', 'Percentage'],
            [
                ['Total Residents', number_format($totalResidents), '100%'],
                ['Male', number_format($maleCount), round(($maleCount / $totalResidents) * 100, 1) . '%'],
                ['Female', number_format($femaleCount), round(($femaleCount / $totalResidents) * 100, 1) . '%'],
                ['Senior Citizens', number_format($seniorCount), round(($seniorCount / $totalResidents) * 100, 1) . '%'],
                ['PWD', number_format($pwdCount), round(($pwdCount / $totalResidents) * 100, 1) . '%'],
                ['Registered Voters', number_format($voterCount), round(($voterCount / $totalResidents) * 100, 1) . '%'],
            ]
        );

        // Show top barangays by resident count
        $this->newLine();
        $this->line('<fg=cyan>🏘️ Top 5 Barangays by Resident Count:</fg=cyan>');
        
        $topBarangays = DB::table('inhabitants')
            ->join('barangays', 'inhabitants.barangay_id', '=', 'barangays.id')
            ->select('barangays.name', 'barangays.code', 'barangays.district', DB::raw('COUNT(*) as resident_count'))
            ->groupBy('barangays.id', 'barangays.name', 'barangays.code', 'barangays.district')
            ->orderBy('resident_count', 'desc')
            ->limit(5)
            ->get();

        $topTable = [];
        foreach ($topBarangays as $barangay) {
            $topTable[] = [
                $barangay->name,
                $barangay->code,
                $barangay->district,
                number_format($barangay->resident_count)
            ];
        }

        $this->table(['Barangay Name', 'Code', 'District', 'Residents'], $topTable);
    }

    /**
     * Assign residents to government programs (optional).
     */
    protected function assignToPrograms($residentCount): void
    {
        $this->newLine();
        $this->line('<fg=yellow>🎯 Assigning residents to government programs...</fg=yellow>');
        
        // This is a placeholder - you can implement program assignment logic here
        $this->line('Program assignment feature can be implemented based on your program requirements.');
    }
}