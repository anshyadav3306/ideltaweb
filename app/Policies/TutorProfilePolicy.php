<?php

namespace App\Policies;

use App\Models\TutorProfile;
use App\Models\User;

class TutorProfilePolicy extends BasePolicy
{
    public function view(User $user, TutorProfile $profile): bool
    {
        return $user->id === $profile->user_id || $this->isAdmin($user);
    }

    public function update(User $user, TutorProfile $profile): bool
    {
        return $user->id === $profile->user_id || $this->isAdmin($user);
    }

    public function save(User $user, TutorProfile $profile): bool
    {
        return $user->role?->value === 'student'
            && $profile->verification_status === 'approved'
            && $profile->user?->status === 'active'
            && $profile->user?->hasVerifiedEmail();
    }

    public function unsave(User $user, TutorProfile $profile): bool
    {
        return $user->role?->value === 'student' && $user->savedTutors()->whereKey($profile->id)->exists();
    }
}
