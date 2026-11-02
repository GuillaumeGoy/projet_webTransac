<?php

namespace App\Policies;

use App\Models\Tournoi;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TournoiPolicy
{

    public function before(User $user, string $ability): ?bool
    {
        // Matches the exact authorization check from your EnsureManager middleware
        if ($user->role === User::ROLE_MOD) {
            return true;
        }

        return null; // Fall back to regular checks if the user is not a MOD
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }



    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Tournoi $tournoi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Tournoi $tournoi): bool
    {
        return $tournoi->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Tournoi $tournoi): bool
    {
        return $this->update($user, $tournoi);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Tournoi $tournoi): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Tournoi $tournoi): bool
    {
        return false;
    }
}
