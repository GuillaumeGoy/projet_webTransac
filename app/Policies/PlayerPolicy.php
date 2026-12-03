<?php

namespace App\Policies;

use App\Models\User;

class PlayerPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MEMBER, User::ROLE_MOD], true);
    }
}
