<?php

namespace App\Policies;

use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy extends BasePolicy
{
    public function view(User $user, StudentProfile $profile): bool
    {
        return $user->id === $profile->user_id || $this->isAdmin($user);
    }

    public function update(User $user, StudentProfile $profile): bool
    {
        return $user->id === $profile->user_id || $this->isAdmin($user);
    }
}
