<?php

namespace App\Policies;

use App\Models\Program;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProgramPolicy
{
    /**
     * Determine whether the user can view any programs.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('programs.view');
    }

    /**
     * Determine whether the user can view the program.
     */
    public function view(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('programs.view')) {
            return false;
        }

        // Admins and super admins can view all programs
        if ($user->can('programs.manage_all')) {
            return true;
        }

        // For barangay-scoped programs, check user's barangay access
        if ($program->scope === 'barangay') {
            // Users can only view programs if they have barangay access
            return $user->barangay_id !== null;
        }

        // For other scopes (national, city, district), allow if user has general view permission
        return true;
    }

    /**
     * Determine whether the user can create programs.
     */
    public function create(User $user): bool
    {
        return $user->can('programs.create');
    }

    /**
     * Determine whether the user can update the program.
     */
    public function update(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('programs.edit')) {
            return false;
        }

        // Admins and super admins can edit all programs
        if ($user->can('programs.manage_all')) {
            return true;
        }

        // Only allow editing if user created the program
        return $program->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the program.
     */
    public function delete(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('programs.delete')) {
            return false;
        }

        // Admins and super admins can delete all programs
        if ($user->can('programs.manage_all')) {
            return true;
        }

        // Only allow deletion if user created the program and it has no beneficiaries
        return $program->created_by === $user->id && !$program->beneficiaries()->exists();
    }

    /**
     * Determine whether the user can restore the program.
     */
    public function restore(User $user, Program $program): bool
    {
        return $user->can('programs.manage_all');
    }

    /**
     * Determine whether the user can permanently delete the program.
     */
    public function forceDelete(User $user, Program $program): bool
    {
        return $user->can('programs.manage_all');
    }

    /**
     * Determine whether the user can manage beneficiaries for this program.
     */
    public function manageBeneficiaries(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('beneficiaries.view')) {
            return false;
        }

        // Admins can manage beneficiaries for all programs
        if ($user->can('programs.manage_all')) {
            return true;
        }

        // For barangay-scoped programs, check user's barangay
        if ($program->scope === 'barangay') {
            return $user->barangay_id !== null;
        }

        // For other scopes, allow if user has general beneficiary management permission
        return $user->can('beneficiaries.register');
    }

    /**
     * Determine whether the user can view program analytics.
     */
    public function viewAnalytics(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('reports.view')) {
            return false;
        }

        // Admins can view analytics for all programs
        if ($user->can('reports.all_barangays')) {
            return true;
        }

        // For barangay-scoped programs, check user's barangay
        if ($program->scope === 'barangay') {
            return $user->barangay_id !== null;
        }

        // For other scopes, allow if user has general reports permission
        return true;
    }

    /**
     * Determine whether the user can export program data.
     */
    public function export(User $user, Program $program): bool
    {
        // Check basic permission
        if (!$user->can('reports.export')) {
            return false;
        }

        // Use same logic as view permission
        return $this->view($user, $program);
    }

    /**
     * Determine whether the user can duplicate the program.
     */
    public function duplicate(User $user, Program $program): bool
    {
        // Must be able to view the program and create new programs
        return $this->view($user, $program) && $user->can('programs.create');
    }
}
