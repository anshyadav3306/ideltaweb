<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy extends BasePolicy
{
    public function view(User $user, User $record): bool
    {
        return $user->is($record) || $this->isAdmin($user);
    }

    public function update(User $user, User $record): bool
    {
        return $user->is($record) || $this->isAdmin($user);
    }
}
