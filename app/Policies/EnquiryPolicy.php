<?php

namespace App\Policies;

use App\Models\Enquiry;
use App\Models\User;

class EnquiryPolicy
{
    public function view(User $user, Enquiry $enquiry): bool
    {
        if (in_array($user->role?->value, ['admin', 'staff'], true)) return true;
        if ($user->role?->value === 'student') return $enquiry->student_id === $user->id;
        if ($user->role?->value === 'tutor') return $enquiry->tutor?->user_id === $user->id;

        return false;
    }

    public function cancel(User $user, Enquiry $enquiry): bool
    {
        return $this->view($user, $enquiry) && in_array($enquiry->status, ['new', 'awaiting_tutor'], true);
    }
}
