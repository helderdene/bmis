<?php

namespace App\Policies;

use App\Models\BenefitDistribution;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BenefitDistributionPolicy
{
    /**
     * Determine whether the user can view any distributions.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('distributions.view');
    }

    /**
     * Determine whether the user can view the distribution.
     */
    public function view(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.view')) {
            return false;
        }

        // Admins and super admins can view all distributions
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only view distributions from their assigned barangay
        return $user->barangay_id === $distribution->barangay_id;
    }

    /**
     * Determine whether the user can create distributions.
     */
    public function create(User $user): bool
    {
        return $user->can('distributions.create');
    }

    /**
     * Determine whether the user can update the distribution.
     */
    public function update(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.create')) {
            return false;
        }

        // Admins can edit all distributions
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only edit distributions from their assigned barangay
        // and only if not yet completed
        return $user->barangay_id === $distribution->barangay_id 
            && !in_array($distribution->status, ['completed', 'cancelled']);
    }

    /**
     * Determine whether the user can delete the distribution.
     */
    public function delete(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.create')) {
            return false;
        }

        // Admins can delete distributions
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only delete scheduled distributions from their assigned barangay
        return $user->barangay_id === $distribution->barangay_id 
            && $distribution->status === 'scheduled';
    }

    /**
     * Determine whether the user can mark the distribution as distributed.
     */
    public function markDistributed(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.mark_distributed')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can only mark scheduled distributions as distributed
        return $distribution->status === 'scheduled';
    }

    /**
     * Determine whether the user can mark the distribution as received.
     */
    public function markReceived(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.mark_received')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can only mark distributed benefits as received
        return $distribution->status === 'distributed';
    }

    /**
     * Determine whether the user can verify the distribution.
     */
    public function verify(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.verify')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can verify if received and not yet verified
        return $distribution->canBeVerified();
    }

    /**
     * Determine whether the user can complete the distribution.
     */
    public function complete(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.verify')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can complete if verified and no issues
        return $distribution->canBeCompleted();
    }

    /**
     * Determine whether the user can cancel the distribution.
     */
    public function cancel(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.create')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Cannot cancel completed or already cancelled distributions
        return !in_array($distribution->status, ['completed', 'cancelled']);
    }

    /**
     * Determine whether the user can report issues.
     */
    public function reportIssues(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.view')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can report issues for any non-cancelled distribution
        return $distribution->status !== 'cancelled';
    }

    /**
     * Determine whether the user can resolve issues.
     */
    public function resolveIssues(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.verify')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can resolve issues if there are reported issues
        return $distribution->has_issues;
    }

    /**
     * Determine whether the user can perform quality check.
     */
    public function performQualityCheck(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.verify')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        // Can perform quality check on received or verified distributions
        return in_array($distribution->status, ['received', 'verified']);
    }

    /**
     * Determine whether the user can manage batch distributions.
     */
    public function manageBatch(User $user): bool
    {
        return $user->can('distributions.manage_batch');
    }

    /**
     * Determine whether the user can export distribution data.
     */
    public function export(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('distributions.export')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $distribution->barangay_id) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can view distribution analytics.
     */
    public function viewAnalytics(User $user, BenefitDistribution $distribution): bool
    {
        // Check basic permission
        if (!$user->can('reports.view')) {
            return false;
        }

        // Admins can view analytics for all distributions
        if ($user->can('reports.all_barangays')) {
            return true;
        }

        // Users can only view analytics for distributions from their assigned barangay
        return $user->barangay_id === $distribution->barangay_id;
    }

    /**
     * Determine whether the user can restore the distribution.
     */
    public function restore(User $user, BenefitDistribution $distribution): bool
    {
        return $user->can('barangay.manage_all');
    }

    /**
     * Determine whether the user can permanently delete the distribution.
     */
    public function forceDelete(User $user, BenefitDistribution $distribution): bool
    {
        return $user->can('barangay.manage_all');
    }

    /**
     * Determine whether the user can perform bulk actions.
     */
    public function bulkAction(User $user): bool
    {
        return $user->can('distributions.manage_batch');
    }

    /**
     * Determine whether the user can view distribution by batch.
     */
    public function viewBatch(User $user, string $batchId): bool
    {
        return $user->can('distributions.view') && $user->can('distributions.manage_batch');
    }
}
