<?php

namespace App\Observers;

use App\Models\BenefitDistribution;
use App\Models\Program;

class BenefitDistributionObserver
{
    /**
     * Handle the BenefitDistribution "created" event.
     */
    public function created(BenefitDistribution $distribution): void
    {
        // Add the distribution amount to the program's allocated budget
        if ($distribution->distributed_amount && $distribution->program_id) {
            $this->updateProgramAllocatedBudget($distribution->program_id);
        }
    }

    /**
     * Handle the BenefitDistribution "updated" event.
     */
    public function updated(BenefitDistribution $distribution): void
    {
        // Check if distributed_amount or status changed
        if ($distribution->wasChanged(['distributed_amount', 'status']) && $distribution->program_id) {
            $this->updateProgramAllocatedBudget($distribution->program_id);
        }

        // Update beneficiary status when distribution status changes
        if ($distribution->wasChanged('status') && $distribution->programBeneficiary) {
            $this->updateBeneficiaryStatus($distribution->programBeneficiary);
        }
    }

    /**
     * Handle the BenefitDistribution "deleted" event.
     */
    public function deleted(BenefitDistribution $distribution): void
    {
        // Recalculate the program's allocated budget after deletion
        if ($distribution->program_id) {
            $this->updateProgramAllocatedBudget($distribution->program_id);
        }
    }

    /**
     * Handle the BenefitDistribution "forceDeleted" event.
     */
    public function forceDeleted(BenefitDistribution $distribution): void
    {
        // Recalculate the program's allocated budget after force deletion
        if ($distribution->program_id) {
            $this->updateProgramAllocatedBudget($distribution->program_id);
        }
    }

    /**
     * Update the program's allocated budget based on current distributions
     */
    private function updateProgramAllocatedBudget(int $programId): void
    {
        $program = Program::find($programId);
        
        if (!$program) {
            return;
        }

        // Calculate total allocated budget from all active distributions
        // Include scheduled, distributed, received, and verified distributions
        // Exclude cancelled distributions
        $totalAllocated = BenefitDistribution::where('program_id', $programId)
            ->whereNotIn('status', ['cancelled'])
            ->sum('distributed_amount');

        // Update the program's allocated budget
        $program->update(['allocated_budget' => $totalAllocated ?? 0]);
        
        // Log the budget update for debugging
        \Log::info('Program budget updated', [
            'program_id' => $programId,
            'program_name' => $program->name,
            'previous_allocated' => $program->getOriginal('allocated_budget'),
            'new_allocated' => $totalAllocated,
            'total_budget' => $program->total_budget,
        ]);
    }

    /**
     * Update the beneficiary status based on their distribution history
     */
    private function updateBeneficiaryStatus(\App\Models\ProgramBeneficiary $beneficiary): void
    {
        // Only update if beneficiary is currently approved
        if ($beneficiary->status !== 'approved') {
            return;
        }

        // Get all distributions for this beneficiary
        $distributions = $beneficiary->distributions()->get();
        
        // Count completed distributions
        $completedCount = $distributions->where('status', 'completed')->count();
        $totalDistributions = $distributions->count();
        
        // Check if all distributions are completed
        $allCompleted = $totalDistributions > 0 && $completedCount === $totalDistributions;
        
        // Check if beneficiary has received the expected number of benefits for their program
        // This could be based on program type (one-time vs recurring)
        $program = $beneficiary->program;
        $shouldMarkCompleted = false;
        
        if ($program) {
            // For one-time programs, mark completed if they have at least one completed distribution
            if ($program->benefit_type === 'one_time' && $completedCount > 0) {
                $shouldMarkCompleted = true;
            }
            // For recurring programs, you might want different logic
            // For now, mark completed if all their distributions are completed
            else if ($allCompleted && $completedCount > 0) {
                $shouldMarkCompleted = true;
            }
        }
        
        if ($shouldMarkCompleted && $beneficiary->status !== 'completed') {
            $beneficiary->update(['status' => 'completed']);
            
            \Log::info('Beneficiary status updated to completed', [
                'beneficiary_id' => $beneficiary->id,
                'beneficiary_name' => $beneficiary->inhabitant?->full_name,
                'program_name' => $program?->name,
                'completed_distributions' => $completedCount,
                'total_distributions' => $totalDistributions,
            ]);
        }
    }
}