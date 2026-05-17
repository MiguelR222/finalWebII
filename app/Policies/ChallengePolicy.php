<?php

namespace App\Policies;

use App\Models\Challenge;
use App\Models\User;

class ChallengePolicy
{
    public function view(User $user, Challenge $challenge): bool
    {
        return $user->id === $challenge->user_id || $user->isAdmin();
    }

    public function update(User $user, Challenge $challenge): bool
    {
        return $user->id === $challenge->user_id || $user->isAdmin();
    }

    public function delete(User $user, Challenge $challenge): bool
    {
        return $user->id === $challenge->user_id || $user->isAdmin();
    }

    public function logProgress(User $user, Challenge $challenge): bool
    {
        return $user->id === $challenge->user_id;
    }
}