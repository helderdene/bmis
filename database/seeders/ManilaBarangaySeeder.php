<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barangay;
use Illuminate\Support\Facades\DB;

class ManilaBarangaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeds Manila's barangays based on official CSV data.
     * Data source: docs/list-brgy-manila.csv (904 official Manila barangays)
     */
    public function run(): void
    {
        // Disable foreign key checks and clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Barangay::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('Seeding Manila barangays from official CSV data...');

        $barangayData = $this->loadBarangayDataFromCSV();

        if (empty($barangayData)) {
            $this->command->error('No barangay data found in CSV file!');
            return;
        }

        // Insert barangays in chunks for better performance
        $chunks = array_chunk($barangayData, 100);

        foreach ($chunks as $chunk) {
            Barangay::insert($chunk);
        }

        $this->command->info('Successfully seeded ' . count($barangayData) . ' official Manila barangays from CSV.');

        // Display summary by administrative district
        $this->displaySummaryStats();
    }

    /**
     * Load barangay data from CSV file.
     */
    private function loadBarangayDataFromCSV(): array
    {
        $csvPath = base_path('docs/list-brgy-manila.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error("CSV file not found at: {$csvPath}");
            return [];
        }

        $data = [];
        $baseTimestamp = now();
        
        if (($handle = fopen($csvPath, 'r')) !== false) {
            // Skip header row
            $header = fgetcsv($handle);
            
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) >= 3) {
                    $legislativeDistrict = (int) $row[0];
                    $barangayNumber = (int) $row[1];
                    $administrativeDistrict = trim($row[2]);
                    
                    $data[] = $this->createBarangayRecord(
                        "Barangay {$barangayNumber}",
                        $administrativeDistrict,
                        $legislativeDistrict,
                        "MNL-{$barangayNumber}",
                        $baseTimestamp
                    );
                }
            }
            fclose($handle);
        }

        return $data;
    }

    /**
     * Create a barangay record with calculated population data.
     */
    private function createBarangayRecord(string $name, string $district, int $legislativeDistrict, string $code, $timestamp): array
    {
        // Generate realistic population based on district characteristics
        $population = $this->generatePopulationByDistrict($district);
        
        return [
            'name' => $name,
            'code' => $code,
            'district' => $district,
            'legislative_district' => $legislativeDistrict,
            'city' => 'Manila',
            'province' => 'Metro Manila',
            'region' => 'NCR',
            'is_active' => true,
            'population' => $population,
            'households' => intval($population * 0.25), // Average 4 persons per household
            'voters' => intval($population * 0.6), // Estimated 60% voting age
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ];
    }

    /**
     * Generate realistic population numbers based on district characteristics.
     */
    private function generatePopulationByDistrict(string $district): int
    {
        $populationRanges = [
            'Tondo' => [2000, 8000],        // High density urban district
            'Sampaloc' => [1500, 6000],     // University district
            'Santa Cruz' => [2000, 7000],   // Commercial district
            'Quiapo' => [1800, 6500],       // Religious/commercial center
            'Binondo' => [800, 3000],       // Chinatown, mixed residential/commercial
            'San Nicolas' => [1200, 4500],  // Historic district
            'Santa Ana' => [1500, 5500],    // Mixed residential
            'Malate' => [1000, 4000],       // Tourist/entertainment district
            'Ermita' => [800, 3500],        // Government/tourist center
            'Paco' => [1200, 4500],         // Residential/commercial
            'Pandacan' => [1500, 5000],     // Industrial/residential
            'Santa Mesa' => [1800, 6000],   // University area
            'San Miguel' => [1400, 5200],   // Mixed residential
            'San Andres' => [1300, 4800],   // Residential district
            'Port Area' => [500, 2500],     // Industrial/port area
            'Intramuros' => [400, 1500],    // Historic walled city
        ];

        $range = $populationRanges[$district] ?? [1000, 4000];
        return rand($range[0], $range[1]);
    }

    /**
     * Display summary statistics.
     */
    private function displaySummaryStats(): void
    {
        $this->command->info('');
        $this->command->info('=== BARANGAY SUMMARY BY DISTRICT ===');
        
        // Get counts by administrative district
        $adminDistrictCounts = DB::table('barangays')
            ->select('district', DB::raw('count(*) as count'))
            ->groupBy('district')
            ->orderBy('district')
            ->get();

        foreach ($adminDistrictCounts as $district) {
            $this->command->line("{$district->district}: {$district->count} barangays");
        }

        // Get counts by legislative district
        $this->command->info('');
        $this->command->info('=== BARANGAY SUMMARY BY LEGISLATIVE DISTRICT ===');
        
        $legislativeDistrictCounts = DB::table('barangays')
            ->select('legislative_district', DB::raw('count(*) as count'))
            ->groupBy('legislative_district')
            ->orderBy('legislative_district')
            ->get();

        foreach ($legislativeDistrictCounts as $district) {
            $this->command->line("Legislative District {$district->legislative_district}: {$district->count} barangays");
        }

        // Total population
        $totalPopulation = DB::table('barangays')->sum('population');
        $this->command->info('');
        $this->command->info("Total estimated population: " . number_format($totalPopulation));
    }
}