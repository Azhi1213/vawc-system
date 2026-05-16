<?php

namespace App\Policies;

use App\Models\Incident;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IncidentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // You can update this as needed, but based on the second version, we return false
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Incident $incident): bool
    {
        // Similarly, you can choose to return false, or customize further
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false; // No user can create incidents based on this policy
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Incident $incident): bool
    {
        // Allow the original reporter to edit only while the case is pending
        return $user->id === $incident->user_id && $incident->status === 'pending';
    }

    /**
     * Determine whether the user can update the status of the model.
     */
    public function updateStatus(User $user, Incident $incident): bool
    {
        // Only admins or barangay officials can update the status of incidents
        return $user->isAdmin() || $user->isBarangayOfficial();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Incident $incident): bool
    {
        return false; // No user can delete incidents
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Incident $incident): bool
    {
        return false; // No user can restore incidents
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Incident $incident): bool
    {
        return false; // No user can permanently delete incidents
    }

    public function updateIncidentStatus(User $user)
    {
        return $user->isBarangayOfficial() || $user->isAdmin();
    }
}
