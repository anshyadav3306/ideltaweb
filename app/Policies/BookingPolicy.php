<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->role?->value === 'student' && $booking->student_id === $user->id;
    }

    public function review(User $user, Booking $booking): bool
    {
        return $this->view($user, $booking) && $booking->status === 'completed' && ! $booking->review()->exists();
    }
}
