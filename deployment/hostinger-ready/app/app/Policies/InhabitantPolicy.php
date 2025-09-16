<?php

namespace App\Policies;

use App\Models\Inhabitant;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InhabitantPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('inhabitants.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Inhabitant $inhabitant): bool
    {
        // Super admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Admin can view all in their city
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can only view inhabitants in their barangay
        return $user->barangay && $inhabitant->barangay_id === $user->barangay->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('inhabitants.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Inhabitant $inhabitant): bool
    {
        // Super admin can update all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Admin can update all in their city
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can only update inhabitants in their barangay
        return $user->barangay && $inhabitant->barangay_id === $user->barangay->id && 
               $user->hasPermissionTo('inhabitants.edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Inhabitant $inhabitant): bool
    {
        // Super admin can delete all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Admin can delete all in their city
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can only delete inhabitants in their barangay
        return $user->barangay && $inhabitant->barangay_id === $user->barangay->id && 
               $user->hasPermissionTo('inhabitants.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Inhabitant $inhabitant): bool
    {
        return $this->delete($user, $inhabitant);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Inhabitant $inhabitant): bool
    {
        // Only super admin can force delete
        return $user->hasRole('super_admin');
    }
}