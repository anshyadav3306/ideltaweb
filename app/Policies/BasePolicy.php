<?php

namespace App\Policies;

use App\Models\User;

abstract class BasePolicy
{
    protected function isAdmin(User $user): bool
    {
        $role = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

        return in_array($role, ['admin', 'staff'], true);
    }
}
