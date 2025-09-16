<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Models\User;

class SampleInhabitantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates 20 sample inhabitants for Barangay 1.
     */
    public function run(): void
    {
        $this->command->info('Creating 20 sample inhabitants for Barangay 1...');

        // Get barangay 1
        $barangay = Barangay::find(1);
        if (!$barangay) {
            $this->command->error('Barangay 1 not found. Please run ManilaBarangaySeeder first.');
            return;
        }

        // Get a user to set as creator (first available user)
        $creator = User::first();
        if (!$creator) {
            $this->command->error('No users found. Please create at least one user first.');
            return;
        }

        $this->command->info("Creating inhabitants for Barangay: {$barangay->name}");
        $this->command->info("Created by user: {$creator->name}");

        // Create 20 sample inhabitants using the factory
        $inhabitants = Inhabitant::factory()
            ->count(20)
            ->state([
                'barangay_id' => $barangay->id,
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ])
            ->create();

        // Display summary
        $this->command->info('✓ Successfully created 20 sample inhabitants!');
        $this->command->newLine();
        
        // Show breakdown by demographics
        $genderBreakdown = $inhabitants->groupBy('gender')->map->count();
        $this->command->comment('Gender Breakdown:');
        foreach ($genderBreakdown as $gender => $count) {
            $this->command->line("  {$gender}: {$count}");
        }
        
        $this->command->newLine();
        $statusBreakdown = $inhabitants->groupBy('status')->map->count();
        $this->command->comment('Status Breakdown:');
        foreach ($statusBreakdown as $status => $count) {
            $this->command->line("  {$status}: {$count}");
        }

        $this->command->newLine();
        $voterCount = $inhabitants->where('registered_voter', true)->count();
        $seniorCount = $inhabitants->where('is_senior', true)->count();
        $fourPsCount = $inhabitants->where('is_4ps', true)->count();
        $pwdCount = $inhabitants->where('is_pwd', true)->count();
        
        $this->command->comment('Special Categories:');
        $this->command->line("  Registered Voters: {$voterCount}");
        $this->command->line("  Senior Citizens: {$seniorCount}");
        $this->command->line("  4Ps Beneficiaries: {$fourPsCount}");
        $this->command->line("  PWDs: {$pwdCount}");

        $this->command->newLine();
        $this->command->comment("All inhabitants have been assigned to {$barangay->name} (ID: {$barangay->id})");
    }
}
