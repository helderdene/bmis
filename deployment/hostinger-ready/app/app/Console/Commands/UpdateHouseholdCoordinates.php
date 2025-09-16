<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Household;
use App\Models\Barangay;
use Illuminate\Support\Facades\DB;

class UpdateHouseholdCoordinates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'households:update-coordinates
                            {--force : Force update even if coordinates already exist}
                            {--barangay= : Update households for specific barangay ID}
                            {--district= : Update households for specific district}
                            {--batch-size=100 : Number of households to process per batch}
                            {--dry-run : Show what would be updated without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update household coordinates based on their barangay coordinates with privacy offsets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🏠 Updating household coordinates from barangay data...');
        $this->newLine();

        // Load coordinate configuration
        $coordinateData = include database_path('data/manila_barangay_coordinates.php');
        $privacyOffsets = $coordinateData['privacy_offsets'];
        $bounds = $coordinateData['manila_bounds'];

        // Get options
        $force = $this->option('force');
        $barangayId = $this->option('barangay');
        $district = $this->option('district');
        $batchSize = (int) $this->option('batch-size');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        // Validate that barangays have coordinates
        $this->validateBarangayCoordinates();

        // Build query for households to update
        $query = $this->buildHouseholdQuery($force, $barangayId, $district);

        $totalHouseholds = $query->count();
        
        if ($totalHouseholds === 0) {
            $this->warn('❌ No households found to update');
            $this->line('💡 Tip: Run "php artisan barangays:populate-coordinates" first to ensure barangays have coordinates');
            return Command::SUCCESS;
        }

        $this->info("📊 Found {$totalHouseholds} households to update");
        $this->info("📦 Processing in batches of {$batchSize}");
        $this->newLine();

        // Progress tracking
        $updated = 0;
        $skipped = 0;
        $errors = 0;

        // Process households in batches
        $query->chunk($batchSize, function ($households) use (&$updated, &$skipped, &$errors, $privacyOffsets, $bounds, $dryRun) {
            foreach ($households as $household) {
                try {
                    $result = $this->updateHouseholdCoordinates($household, $privacyOffsets, $bounds, $dryRun);
                    
                    if ($result === 'updated') {
                        $updated++;
                    } elseif ($result === 'skipped') {
                        $skipped++;
                    } else {
                        $errors++;
                    }

                } catch (\Exception $e) {
                    $this->error("❌ Error updating household {$household->household_id}: " . $e->getMessage());
                    $errors++;
                }

                // Show progress every 50 households
                if (($updated + $skipped + $errors) % 50 === 0) {
                    $this->line("📈 Progress: {$updated} updated, {$skipped} skipped, {$errors} errors");
                }
            }
        });

        $this->newLine();

        // Display results
        $this->displayResults($updated, $skipped, $errors, $dryRun);

        // Show sample results
        if ($updated > 0 && !$dryRun) {
            $this->showSampleResults($barangayId, $district);
        }

        return Command::SUCCESS;
    }

    /**
     * Validate that barangays have coordinates.
     */
    private function validateBarangayCoordinates(): void
    {
        $barangaysWithoutCoords = Barangay::where(function($q) {
            $q->whereNull('latitude')->orWhereNull('longitude');
        })->count();

        if ($barangaysWithoutCoords > 0) {
            $this->warn("⚠️  {$barangaysWithoutCoords} barangays don't have coordinates");
            $this->line('💡 Run "php artisan barangays:populate-coordinates" first for best results');
            $this->newLine();
        }
    }

    /**
     * Build the household query based on options.
     */
    private function buildHouseholdQuery(bool $force, ?string $barangayId, ?string $district)
    {
        $query = Household::with('barangay');

        // Filter by barangay or district
        if ($barangayId) {
            $query->where('barangay_id', $barangayId);
            $this->info("📍 Filtering to barangay ID: {$barangayId}");
        } elseif ($district) {
            $query->whereHas('barangay', function($q) use ($district) {
                $q->where('district', $district);
            });
            $this->info("📍 Filtering to district: {$district}");
        }

        // Only update households without coordinates (unless forced)
        if (!$force) {
            $query->where(function($q) {
                $q->whereNull('latitude')->orWhereNull('longitude');
            });
            $this->info('📝 Only updating households without coordinates (use --force to update all)');
        }

        // Only update households whose barangays have coordinates
        $query->whereHas('barangay', function($q) {
            $q->whereNotNull('latitude')->whereNotNull('longitude');
        });

        return $query;
    }

    /**
     * Update coordinates for a single household.
     */
    private function updateHouseholdCoordinates(Household $household, array $privacyOffsets, array $bounds, bool $dryRun): string
    {
        $barangay = $household->barangay;

        if (!$barangay || !$barangay->latitude || !$barangay->longitude) {
            return 'skipped';
        }

        // Generate household coordinates with privacy offset
        $latitude = $this->addPrivacyOffset(
            $barangay->latitude,
            $privacyOffsets['latitude_range'][0],
            $privacyOffsets['latitude_range'][1]
        );

        $longitude = $this->addPrivacyOffset(
            $barangay->longitude,
            $privacyOffsets['longitude_range'][0],
            $privacyOffsets['longitude_range'][1]
        );

        // Validate coordinates are within Manila bounds
        if (!$this->isWithinBounds($latitude, $longitude, $bounds)) {
            return 'error';
        }

        // Update household
        if (!$dryRun) {
            $household->update([
                'latitude' => $latitude,
                'longitude' => $longitude,
                'location_accuracy' => 'geocoded',
                'map_notes' => $this->generateMapNotes($barangay->name),
            ]);
        }

        return 'updated';
    }

    /**
     * Add privacy offset to coordinate.
     */
    private function addPrivacyOffset(float $coordinate, float $minOffset, float $maxOffset): float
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
     * Generate map notes for household.
     */
    private function generateMapNotes(string $barangayName): string
    {
        $timestamp = now()->format('Y-m-d H:i:s');
        return "[{$timestamp}] Coordinates generated from {$barangayName} center with privacy offset";
    }

    /**
     * Display command results.
     */
    private function displayResults(int $updated, int $skipped, int $errors, bool $dryRun): void
    {
        $this->info('📈 RESULTS SUMMARY');
        $this->line('━━━━━━━━━━━━━━━━━━━━━');
        
        if ($dryRun) {
            $this->line("Would update: {$updated} households");
        } else {
            $this->line("✅ Updated: {$updated} households");
        }
        
        if ($skipped > 0) {
            $this->line("⏭️  Skipped: {$skipped} households (no barangay coordinates)");
        }
        
        if ($errors > 0) {
            $this->line("❌ Errors: {$errors} households (coordinate validation failed)");
        }

        $this->newLine();

        if (!$dryRun && $updated > 0) {
            $this->info('✨ Household coordinates updated successfully!');
            $this->line('🔒 Privacy offsets applied to protect exact household locations');
            $this->line('📊 Use the dashboard or reports to view households on the map');
        }
    }

    /**
     * Show sample results from updated households.
     */
    private function showSampleResults(?string $barangayId, ?string $district): void
    {
        $this->newLine();
        $this->info('📍 SAMPLE UPDATED HOUSEHOLDS');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        $query = Household::with('barangay')
                          ->whereNotNull('latitude')
                          ->whereNotNull('longitude');
        
        if ($barangayId) {
            $query->where('barangay_id', $barangayId);
        } elseif ($district) {
            $query->whereHas('barangay', function($q) use ($district) {
                $q->where('district', $district);
            });
        }

        $samples = $query->limit(5)->get(['household_id', 'address', 'barangay_id', 'latitude', 'longitude']);

        foreach ($samples as $household) {
            $this->line(sprintf(
                '%s (%s): %s, %s',
                $household->household_id,
                $household->barangay->name ?? 'Unknown',
                $household->latitude,
                $household->longitude
            ));
        }

        $totalWithCoords = Household::whereNotNull('latitude')->whereNotNull('longitude')->count();
        $this->newLine();
        $this->info("📊 Total households with coordinates: {$totalWithCoords}");
    }
}
