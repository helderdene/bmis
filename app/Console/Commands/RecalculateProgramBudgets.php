<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Program;
use App\Models\BenefitDistribution;

class RecalculateProgramBudgets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'program:recalculate-budgets {--program-id= : Specific program ID to recalculate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate allocated budgets for all programs based on current distributions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $programId = $this->option('program-id');
        
        if ($programId) {
            $programs = Program::where('id', $programId)->get();
            if ($programs->isEmpty()) {
                $this->error("Program with ID {$programId} not found.");
                return 1;
            }
        } else {
            $programs = Program::all();
        }

        $this->info('Starting budget recalculation...');
        $progressBar = $this->output->createProgressBar($programs->count());

        $updated = 0;
        $errors = [];

        foreach ($programs as $program) {
            try {
                $oldAllocated = $program->allocated_budget ?? 0;
                
                // Calculate new allocated budget from distributions
                $newAllocated = BenefitDistribution::where('program_id', $program->id)
                    ->whereNotIn('status', ['cancelled'])
                    ->sum('distributed_amount') ?? 0;

                // Update the program
                $program->update(['allocated_budget' => $newAllocated]);
                
                $this->line('');
                $this->info("Program: {$program->name} (ID: {$program->id})");
                $this->line("  Old Allocated: ₱" . number_format($oldAllocated, 2));
                $this->line("  New Allocated: ₱" . number_format($newAllocated, 2));
                $this->line("  Total Budget: ₱" . number_format($program->total_budget ?? 0, 2));
                $this->line("  Utilization: {$program->budget_utilization}%");
                
                if ($program->is_over_budget) {
                    $this->warn("  ⚠️  OVER BUDGET!");
                }
                
                $updated++;
                
            } catch (\Exception $e) {
                $errors[] = "Program {$program->name} (ID: {$program->id}): " . $e->getMessage();
            }
            
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line('');
        $this->line('');

        $this->info("Budget recalculation completed!");
        $this->info("✅ {$updated} programs updated successfully");

        if (!empty($errors)) {
            $this->error("❌ " . count($errors) . " errors occurred:");
            foreach ($errors as $error) {
                $this->error("  - {$error}");
            }
        }

        // Show summary statistics
        $this->line('');
        $this->info('📊 Summary Statistics:');
        
        $totalPrograms = Program::count();
        $programsWithBudget = Program::whereNotNull('total_budget')->count();
        $overBudgetPrograms = Program::whereNotNull('total_budget')
            ->whereRaw('allocated_budget > total_budget')
            ->count();
        $warningPrograms = Program::whereNotNull('total_budget')
            ->whereRaw('(allocated_budget / total_budget) >= 0.8')
            ->count();

        $this->line("  Total Programs: {$totalPrograms}");
        $this->line("  Programs with Budget: {$programsWithBudget}");
        $this->line("  Over Budget: {$overBudgetPrograms}");
        $this->line("  Warning (≥80%): {$warningPrograms}");

        return 0;
    }
}