<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\HouseholdMember;
use Carbon\Carbon;

class UpdateCalculatedFields extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bmis:update-calculated-fields 
                            {--inhabitants : Update inhabitant calculated fields only}
                            {--households : Update household member counts only}
                            {--force : Force update all records regardless of current values}
                            {--chunk=100 : Number of records to process at once}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update auto-calculated fields for inhabitants (age, senior status) and households (member count)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Starting auto-calculation updates...');
        $startTime = microtime(true);

        $chunkSize = (int) $this->option('chunk');
        $force = $this->option('force');
        $inhabitantsOnly = $this->option('inhabitants');
        $householdsOnly = $this->option('households');

        // Update inhabitants if not restricted to households only
        if (!$householdsOnly) {
            $this->updateInhabitantFields($chunkSize, $force);
        }

        // Update households if not restricted to inhabitants only
        if (!$inhabitantsOnly) {
            $this->updateHouseholdFields($chunkSize, $force);
        }

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        $this->info("✅ Auto-calculation updates completed in {$duration} seconds");
    }

    /**
     * Update inhabitant calculated fields.
     */
    private function updateInhabitantFields(int $chunkSize, bool $force)
    {
        $this->info('👥 Updating inhabitant calculated fields...');
        
        $query = Inhabitant::whereNotNull('birth_date')
            ->where('status', 'active');

        if (!$force) {
            // Only update records where calculated values don't match stored values
            $query->where(function ($q) {
                $q->whereRaw('is_senior != (TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60)')
                  ->orWhereNull('is_senior');
            });
        }

        $total = $query->count();
        $this->info("Found {$total} inhabitants to update");

        if ($total === 0) {
            $this->info('No inhabitants need updating');
            return;
        }

        $progressBar = $this->output->createProgressBar($total);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Processing inhabitants...');

        $updated = 0;
        $errors = 0;

        $query->chunk($chunkSize, function ($inhabitants) use (&$updated, &$errors, $progressBar) {
            foreach ($inhabitants as $inhabitant) {
                try {
                    $progressBar->setMessage("Processing: {$inhabitant->full_name}");
                    
                    // Calculate age and senior status
                    $age = $inhabitant->birth_date ? Carbon::parse($inhabitant->birth_date)->age : null;
                    $isCalculatedSenior = $age !== null && $age >= 60;
                    
                    // Update if values have changed
                    $changed = false;
                    if ($inhabitant->is_senior !== $isCalculatedSenior) {
                        $inhabitant->is_senior = $isCalculatedSenior;
                        $changed = true;
                    }

                    // Auto-update voter eligibility if not explicitly set
                    $isVoterEligible = $age !== null && $age >= 18;
                    if (is_null($inhabitant->registered_voter) && $isVoterEligible) {
                        $inhabitant->registered_voter = true;
                        $changed = true;
                    }

                    if ($changed) {
                        // Save without triggering events to avoid recursion
                        $inhabitant->saveQuietly();
                        $updated++;
                    }

                    $progressBar->advance();
                    
                } catch (\Exception $e) {
                    $errors++;
                    $this->error("Error updating inhabitant {$inhabitant->id}: " . $e->getMessage());
                    $progressBar->advance();
                }
            }
        });

        $progressBar->finish();
        $this->newLine();
        $this->info("Updated {$updated} inhabitants successfully");
        
        if ($errors > 0) {
            $this->warn("Encountered {$errors} errors");
        }
    }

    /**
     * Update household member counts.
     */
    private function updateHouseholdFields(int $chunkSize, bool $force)
    {
        $this->info('🏠 Updating household member counts...');
        
        $query = Household::query();

        if (!$force) {
            // Only update households where stored count doesn't match actual count
            $query->whereRaw('member_count != (
                SELECT COUNT(*) 
                FROM household_members 
                WHERE household_members.household_id = households.id 
                AND household_members.status IN ("active", "temporary")
                AND household_members.deleted_at IS NULL
            )');
        }

        $total = $query->count();
        $this->info("Found {$total} households to update");

        if ($total === 0) {
            $this->info('No households need updating');
            return;
        }

        $progressBar = $this->output->createProgressBar($total);
        $progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% - %message%');
        $progressBar->setMessage('Processing households...');

        $updated = 0;
        $errors = 0;

        $query->chunk($chunkSize, function ($households) use (&$updated, &$errors, $progressBar) {
            foreach ($households as $household) {
                try {
                    $progressBar->setMessage("Processing: {$household->household_id}");
                    
                    // Calculate actual member count
                    $actualCount = $household->householdMembers()
                        ->whereIn('status', ['active', 'temporary'])
                        ->count();
                    
                    if ($household->member_count !== $actualCount) {
                        // Update without triggering events to avoid recursion
                        $household->updateQuietly(['member_count' => $actualCount]);
                        $updated++;
                    }

                    $progressBar->advance();
                    
                } catch (\Exception $e) {
                    $errors++;
                    $this->error("Error updating household {$household->id}: " . $e->getMessage());
                    $progressBar->advance();
                }
            }
        });

        $progressBar->finish();
        $this->newLine();
        $this->info("Updated {$updated} households successfully");
        
        if ($errors > 0) {
            $this->warn("Encountered {$errors} errors");
        }
    }
}