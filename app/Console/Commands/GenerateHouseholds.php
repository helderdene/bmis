<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Household;
use App\Models\HouseholdMember;
use App\Models\Inhabitant;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GenerateHouseholds extends Command
{
    protected $signature = 'households:generate 
                            {--per-barangay=10 : Number of households per barangay}
                            {--barangay= : Specific barangay code to generate households for}
                            {--min-members=1 : Minimum household members}
                            {--max-members=6 : Maximum household members}';

    protected $description = 'Generate sample households with heads and assign residents to them';

    public function handle()
    {
        $perBarangay = (int) $this->option('per-barangay');
        $specificBarangay = $this->option('barangay');
        $minMembers = (int) $this->option('min-members');
        $maxMembers = (int) $this->option('max-members');

        // Get target barangays
        $targetBarangays = $this->getTargetBarangays($specificBarangay);
        
        if ($targetBarangays->isEmpty()) {
            $this->error('No barangays with residents found.');
            return 1;
        }

        $availableUsers = User::active()->get();
        if ($availableUsers->isEmpty()) {
            $this->error('No active users found.');
            return 1;
        }

        $this->info("Generating {$perBarangay} households per barangay for " . $targetBarangays->count() . " barangays...");
        
        $totalGenerated = 0;
        $totalMembers = 0;
        
        $progressBar = $this->output->createProgressBar($targetBarangays->count() * $perBarangay);
        $progressBar->start();

        foreach ($targetBarangays as $barangay) {
            $result = $this->generateHouseholdsForBarangay(
                $barangay, 
                $perBarangay, 
                $minMembers, 
                $maxMembers,
                $availableUsers,
                $progressBar
            );
            
            $totalGenerated += $result['households'];
            $totalMembers += $result['members'];
        }

        $progressBar->finish();
        $this->newLine(2);
        
        $this->info("✅ Generated {$totalGenerated} households with {$totalMembers} total members!");
        
        return 0;
    }

    protected function getTargetBarangays($specificBarangay = null)
    {
        if ($specificBarangay) {
            return Barangay::where('code', $specificBarangay)->whereHas('inhabitants')->get();
        }
        return Barangay::whereHas('inhabitants')->get();
    }

    protected function generateHouseholdsForBarangay($barangay, $count, $minMembers, $maxMembers, $users, $progressBar): array
    {
        $generated = 0;
        $totalMembers = 0;

        // Get available residents
        $availableResidents = Inhabitant::where('barangay_id', $barangay->id)
            ->whereDoesntHave('householdMembers')
            ->get();

        for ($i = 0; $i < $count && $availableResidents->isNotEmpty(); $i++) {
            try {
                DB::transaction(function() use ($barangay, $minMembers, $maxMembers, $users, &$availableResidents, &$generated, &$totalMembers) {
                    $householdSize = rand($minMembers, min($maxMembers, $availableResidents->count()));
                    
                    if ($householdSize == 0) return;

                    // Select household head
                    $head = $availableResidents->where('age', '>=', 18)->first() ?? $availableResidents->first();
                    $householdMembers = collect([$head]);
                    $availableResidents = $availableResidents->except([$head->id]);

                    // Select other members
                    for ($j = 1; $j < $householdSize && $availableResidents->isNotEmpty(); $j++) {
                        $member = $availableResidents->random();
                        $householdMembers->push($member);
                        $availableResidents = $availableResidents->except([$member->id]);
                    }

                    // Create household
                    $household = $this->createHousehold($barangay, $head, $users->random());
                    
                    // Add members
                    $this->addMembersToHousehold($household, $householdMembers, $users->random());
                    
                    $generated++;
                    $totalMembers += $householdMembers->count();
                });
            } catch (\Exception $e) {
                // Continue on error
            }
            
            $progressBar->advance();
        }

        return ['households' => $generated, 'members' => $totalMembers];
    }

    protected function createHousehold($barangay, $head, $creator): Household
    {
        // Generate household ID
        $year = date('Y');
        $lastHousehold = Household::where('household_id', 'like', "HH-{$barangay->code}-{$year}-%")
            ->orderBy('household_id', 'desc')
            ->first();
        
        $nextNumber = $lastHousehold ? ((int) substr($lastHousehold->household_id, -4)) + 1 : 1;
        $householdId = sprintf('HH-%s-%s-%04d', $barangay->code, $year, $nextNumber);

        $addresses = [
            fake()->numberBetween(1, 999) . ' Main Street',
            fake()->numberBetween(1, 999) . ' Rizal Street', 
            fake()->numberBetween(1, 999) . ' Bonifacio Avenue',
            fake()->numberBetween(1, 50) . ' Block ' . fake()->numberBetween(1, 10) . ' Luna Street'
        ];

        return Household::create([
            'household_id' => $householdId,
            'head_id' => $head->id,
            'address' => fake()->randomElement($addresses),
            'zone' => rand(1, 10),
            'household_type' => fake()->randomElement(['nuclear', 'extended', 'single_parent']),
            'household_unit' => fake()->randomElement(['house', 'apartment', 'townhouse']),
            'income_bracket' => fake()->randomElement(['low', 'medium', 'high']),
            'housing_tenure' => fake()->randomElement(['owned', 'rented', 'rent_free']),
            'water_source' => fake()->randomElement(['faucet', 'deep_well', 'public_standpipe']),
            'sanitation_type' => fake()->randomElement(['water_sealed', 'pit_latrine']),
            'electricity_source' => fake()->randomElement(['grid', 'solar']),
            'barangay_id' => $barangay->id,
            'created_by' => $creator->id,
            'status' => 'active',
            'registered_at' => now(),
        ]);
    }

    protected function addMembersToHousehold($household, $members, $creator): void
    {
        foreach ($members as $index => $member) {
            $relationship = $index === 0 ? 'head' : $this->determineRelationship($member, $members->first());
            
            HouseholdMember::create([
                'household_id' => $household->id,
                'inhabitant_id' => $member->id,
                'relationship_to_head' => $relationship,
                'date_joined' => now(),
                'status' => 'active',
                'is_primary_residence' => true,
                'created_by' => $creator->id,
            ]);
        }

        $household->updateMemberCount();
    }

    protected function determineRelationship($member, $head): string
    {
        $ageDiff = $head->age - $member->age;
        
        if ($member->age >= 18) {
            if (abs($ageDiff) <= 5) {
                return fake()->randomElement(['spouse', 'partner', 'sibling']);
            } elseif ($ageDiff > 20) {
                return 'child';
            } else {
                return fake()->randomElement(['sibling', 'other_relative']);
            }
        }
        
        return 'child';
    }
}