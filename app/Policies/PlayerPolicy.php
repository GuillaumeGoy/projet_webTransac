<?php

namespace App\Policies;

use App\Models\Player;
use App\Models\User;

class PlayerPolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MEMBER, User::ROLE_MOD], true);
    }

    public function update(User $user, Player $player): bool
    {
        if ($user->role === User::ROLE_MOD) {
            return true;
        }

        return $user->role === User::ROLE_MEMBER && (int) $user->id === (int) $player->user_id;
    }

    public function delete(User $user, Player $player): bool
    {
        if ($user->role === User::ROLE_MOD) {
            return true;
        }

        return $user->role === User::ROLE_MEMBER && (int) $user->id === (int) $player->user_id;
    }
}
