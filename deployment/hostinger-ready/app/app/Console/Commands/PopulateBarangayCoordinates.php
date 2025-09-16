<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Barangay;
use Illuminate\Support\Facades\DB;

class PopulateBarangayCoordinates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'barangays:populate-coordinates
                            {--force : Force update even if coordinates already exist}
                            {--district= : Update only specific district}
                            {--dry-run : Show what would be updated without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate barangay coordinates based on Manila district data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🗺️  Populating Manila barangay coordinates...');
        $this->newLine();

        // Load coordinate data
        $coordinateData = include database_path('data/manila_barangay_coordinates.php');
        $districts = $coordinateData['districts'];
        $bounds = $coordinateData['manila_bounds'];

        // Get options
        $force = $this->option('force');
        $specificDistrict = $this->option('district');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        // Build query for barangays to update
        $query = Barangay::query();
        
        if ($specificDistrict) {
            $query->where('district', $specificDistrict);
            $this->info("📍 Filtering to district: {$specificDistrict}");
        }

        if (!$force) {
            $query->where(function($q) {
                $q->whereNull('latitude')->orWhereNull('longitude');
            });
            $this->info('📝 Only updating barangays without coordinates (use --force to update all)');
        }

        $barangays = $query->get();

        if ($barangays->isEmpty()) {
            $this->warn('❌ No barangays found to update');
            return Command::SUCCESS;
        }

        $this->info("📊 Found {$barangays->count()} barangays to update");
        $this->newLine();

        // Progress tracking
        $updated = 0;
        $skipped = 0;
        $errors = 0;

        // Create progress bar
        $progressBar = $this->output->createProgressBar($barangays->count());
        $progressBar->setFormat('verbose');

        foreach ($barangays as $barangay) {
            $progressBar->advance();

            try {
                // Get district coordinates
                if (!isset($districts[$barangay->district])) {
                    $this->newLine();
                    $this->error("❌ No coordinates found for district: {$barangay->district}");
                    $errors++;
                    continue;
                }

                $districtCoords = $districts[$barangay->district];
                
                // Add small random offset for each barangay within the district
                $latitude = $this->addRandomOffset(
                    $districtCoords['latitude'], 
                    -0.0030, 
                    0.0030
                );
                $longitude = $this->addRandomOffset(
                    $districtCoords['longitude'], 
                    -0.0030, 
                    0.0030
                );

                // Validate coordinates are within Manila bounds
                if (!$this->isWithinBounds($latitude, $longitude, $bounds)) {
                    $this->newLine();
                    $this->error("❌ Generated coordinates out of bounds for {$barangay->name}");
                    $errors++;
                    continue;
                }

                // Update barangay coordinates
                if (!$dryRun) {
                    $barangay->update([
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                        'notes' => $this->updateNotes($barangay->notes, 'Coordinates auto-populated from district center')
                    ]);
                }

                $updated++;

            } catch (\Exception $e) {
                $this->newLine();
                $this->error("❌ Error updating {$barangay->name}: " . $e->getMessage());
                $errors++;
            }
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->displayResults($updated, $skipped, $errors, $dryRun);

        // Show sample updated barangays
        if ($updated > 0 && !$dryRun) {
            $this->showSampleResults($specificDistrict);
        }

        return Command::SUCCESS;
    }

    /**
     * Add random offset to coordinate for variety within district.
     */
    private function addRandomOffset(float $coordinate, float $minOffset, float $maxOffset): float
    {
        $offset = mt_rand() / mt_getrandmax() * ($maxOffset - $minOffset) + $minOffset;
        return round($coordinate + $offset, 8);
    }

    /**
     * Check if coordinates are within Manila bounds.
     */
    private function isWithinBounds(float $lat, float $lng, array $bounds): bool
    {
        return $lat >= $bounds['south'] && $lat <= $bounds['north'] &&
               $lng >= $bounds['west'] && $lng <= $bounds['east'];
    }

    /**
     * Update barangay notes with coordinate information.
     */
    private function updateNotes(?string $existingNotes, string $newNote): string
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        $coordinateNote = "[{$timestamp}] {$newNote}";
        
        if (empty($existingNotes)) {
            return $coordinateNote;
        }

        // Avoid duplicate coordinate notes
        if (strpos($existingNotes, 'Coordinates auto-populated') !== false) {
            return $existingNotes;
        }

        return $existingNotes . "\n" . $coordinateNote;
    }

    /**
     * Display command results.
     */
    private function displayResults(int $updated, int $skipped, int $errors, bool $dryRun): void
    {
        $this->info('📈 RESULTS SUMMARY');
        $this->line('━━━━━━━━━━━━━━━━━━━━━');
        
        if ($dryRun) {
            $this->line("Would update: {$updated} barangays");
        } else {
            $this->line("✅ Updated: {$updated} barangays");
        }
        
        if ($skipped > 0) {
            $this->line("⏭️  Skipped: {$skipped} barangays");
        }
        
        if ($errors > 0) {
            $this->line("❌ Errors: {$errors} barangays");
        }

        $this->newLine();

        if (!$dryRun && $updated > 0) {
            $this->info('✨ Barangay coordinates populated successfully!');
            $this->line('💡 Next step: Run "php artisan households:update-coordinates" to update household coordinates');
        }
    }

    /**
     * Show sample results from updated barangays.
     */
    private function showSampleResults(?string $district): void
    {
        $this->newLine();
        $this->info('📍 SAMPLE UPDATED COORDINATES');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        $query = Barangay::whereNotNull('latitude')->whereNotNull('longitude');
        
        if ($district) {
            $query->where('district', $district);
        }

        $samples = $query->limit(5)->get(['name', 'district', 'latitude', 'longitude']);

        foreach ($samples as $barangay) {
            $this->line(sprintf(
                '%s (%s): %s, %s',
                $barangay->name,
                $barangay->district,
                $barangay->latitude,
                $barangay->longitude
            ));
        }
    }
}
