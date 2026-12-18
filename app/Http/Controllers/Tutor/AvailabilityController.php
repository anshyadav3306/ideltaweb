<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\AvailabilityRequest;
use Illuminate\Http\RedirectResponse;

class AvailabilityController extends Controller
{
    public function __invoke(AvailabilityRequest $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile && $profile->verification_status === 'approved', 403);
        $available = $request->boolean('available');
        $profile->forceFill([
            'available_today' => $available,
            'available_until' => $available ? now()->endOfDay() : null,
        ])->save();

        return back()->with('status', $available ? 'You are marked available for today.' : 'Availability for today was cleared.');
    }
}
