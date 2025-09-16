<?php

namespace App\Policies;

use App\Models\ProgramBeneficiary;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProgramBeneficiaryPolicy
{
    /**
     * Determine whether the user can view any beneficiaries.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('beneficiaries.view');
    }

    /**
     * Determine whether the user can view the beneficiary.
     */
    public function view(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.view')) {
            return false;
        }

        // Admins and super admins can view all beneficiaries
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only view beneficiaries from their assigned barangay
        return $user->barangay_id === $beneficiary->barangay_id;
    }

    /**
     * Determine whether the user can create beneficiaries.
     */
    public function create(User $user): bool
    {
        return $user->can('beneficiaries.register');
    }

    /**
     * Determine whether the user can update the beneficiary.
     */
    public function update(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.edit')) {
            return false;
        }

        // Admins can edit all beneficiaries
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only edit beneficiaries from their assigned barangay
        return $user->barangay_id === $beneficiary->barangay_id;
    }

    /**
     * Determine whether the user can delete the beneficiary.
     */
    public function delete(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.edit')) {
            return false;
        }

        // Admins can delete all beneficiaries
        if ($user->can('barangay.manage_all')) {
            return true;
        }

        // Users can only delete beneficiaries from their assigned barangay
        // and only if they haven't received any distributions
        return $user->barangay_id === $beneficiary->barangay_id 
            && !$beneficiary->distributions()->exists();
    }

    /**
     * Determine whether the user can approve the beneficiary.
     */
    public function approve(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.approve')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        // Can only approve registered beneficiaries
        return $beneficiary->status === 'registered';
    }

    /**
     * Determine whether the user can reject the beneficiary.
     */
    public function reject(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.reject')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        // Can only reject registered beneficiaries
        return $beneficiary->status === 'registered';
    }

    /**
     * Determine whether the user can verify eligibility.
     */
    public function verifyEligibility(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission (using edit permission for eligibility verification)
        if (!$user->can('beneficiaries.edit')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        // Can verify eligibility for registered or approved beneficiaries
        return in_array($beneficiary->status, ['registered', 'approved']);
    }

    /**
     * Determine whether the user can submit documents for the beneficiary.
     */
    public function submitDocuments(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.edit')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        // Can submit documents for active beneficiaries
        return in_array($beneficiary->status, ['registered', 'approved']);
    }

    /**
     * Determine whether the user can create distributions for the beneficiary.
     */
    public function createDistribution(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('distributions.create')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        // Can create distributions for approved and verified beneficiaries
        return $beneficiary->canReceiveDistribution();
    }

    /**
     * Determine whether the user can export beneficiary data.
     */
    public function export(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.export')) {
            return false;
        }

        // Check barangay access
        if (!$user->can('barangay.manage_all') && $user->barangay_id !== $beneficiary->barangay_id) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can view beneficiary analytics.
     */
    public function viewAnalytics(User $user, ProgramBeneficiary $beneficiary): bool
    {
        // Check basic permission
        if (!$user->can('reports.view')) {
            return false;
        }

        // Admins can view analytics for all beneficiaries
        if ($user->can('reports.all_barangays')) {
            return true;
        }

        // Users can only view analytics for beneficiaries from their assigned barangay
        return $user->barangay_id === $beneficiary->barangay_id;
    }

    /**
     * Determine whether the user can restore the beneficiary.
     */
    public function restore(User $user, ProgramBeneficiary $beneficiary): bool
    {
        return $user->can('barangay.manage_all');
    }

    /**
     * Determine whether the user can permanently delete the beneficiary.
     */
    public function forceDelete(User $user, ProgramBeneficiary $beneficiary): bool
    {
        return $user->can('barangay.manage_all');
    }

    /**
     * Determine whether the user can bulk approve beneficiaries.
     */
    public function bulkApprove(User $user): bool
    {
        return $user->can('beneficiaries.approve');
    }

    /**
     * Determine whether the user can bulk reject beneficiaries.
     */
    public function bulkReject(User $user): bool
    {
        return $user->can('beneficiaries.reject');
    }

    /**
     * Determine whether the user can bulk export beneficiaries.
     */
    public function bulkExport(User $user): bool
    {
        return $user->can('beneficiaries.export');
    }
}
