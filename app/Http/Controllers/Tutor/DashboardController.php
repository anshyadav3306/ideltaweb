<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Support\StatusPresentation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $pending = $profile?->enquiries()->whereIn('status', ['new', 'awaiting_tutor'])
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
        $upcoming = $profile?->bookings()->where('status', 'scheduled')
            ->where('starts_at', '>=', now());

        $isApproved = $profile?->verification_status === 'approved';
        $isAvailableToday = $profile?->available_today && $profile->available_until?->isFuture();
        $profileStatus = $profile
            ? StatusPresentation::for($profile->verification_status)['label']
            : 'No profile yet';

        return view('panels.tutor.dashboard', [
            'isApproved' => $isApproved,
            'isAvailableToday' => $isAvailableToday,
            'profileStatus' => $profileStatus,
            'pendingCount' => $pending ? (clone $pending)->count() : 0,
            'upcomingCount' => $upcoming ? (clone $upcoming)->count() : 0,
            'completedCount' => $profile?->bookings()->where('status', 'completed')->count() ?? 0,
            'pendingRequests' => $pending ? $pending->with(['student', 'subject', 'classLevel'])->latest()->limit(5)->get() : collect(),
            'upcomingSessions' => $upcoming ? $upcoming->with(['student', 'enquiry.subject'])->orderBy('starts_at')->limit(5)->get() : collect(),
        ]);
    }

    public function sessions(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $sessions = $profile?->bookings()->with(['student', 'enquiry.subject'])
            ->orderByDesc('starts_at')->paginate(15);

        return view('panels.tutor.sessions', compact('sessions'));
    }

    public function profile(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $profile?->load(['subjects', 'rates']);

        return view('panels.tutor.profile', compact('profile'));
    }
}
