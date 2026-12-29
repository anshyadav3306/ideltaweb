<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\AvailabilityRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function updateLiveStatus(Request $request): RedirectResponse
    {
        $data = $request->validate(['is_live' => ['required', 'boolean']]);
        $profile = $request->user()->tutorProfile;
        abort_unless($profile && $profile->verification_status === 'approved', 403);

        $profile->forceFill(['is_live' => (bool) $data['is_live']])->save();

        return back()->with('status', $profile->is_live
            ? 'You are live. Students can see your live status.'
            : 'You are now offline.');
    }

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
