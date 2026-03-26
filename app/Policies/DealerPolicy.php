<?php

namespace App\Policies;

use App\Models\Dealer;
use App\Models\User;

class DealerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Dealer $dealer): bool
    {
        return $user->isAdmin() || $user->id === $dealer->user_id;
    }

    public function update(User $user, Dealer $dealer): bool
    {
        return $user->isAdmin() || $user->id === $dealer->user_id;
    }

    public function delete(User $user, Dealer $dealer): bool
    {
        return $user->isAdmin();
    }

    public function approve(User $user, Dealer $dealer): bool
    {
        return $user->isAdmin();
    }
}
