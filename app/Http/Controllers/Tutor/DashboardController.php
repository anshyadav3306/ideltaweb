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
            ->where(fn ($query) => $query->where('starts_at', '>=', now())->orWhere('schedule_ends_at', '>=', now()));

        $isApproved = $profile?->verification_status === 'approved';
        $documentsVerified = $profile?->documents()
            ->whereIn('type', ['identity_document', 'qualification_document'])
            ->where('status', 'approved')->distinct('type')->count('type') === 2;
        $isAvailableToday = $profile?->available_today && $profile->available_until?->isFuture();
        $profileStatus = $profile
            ? StatusPresentation::for($profile->verification_status)['label']
            : 'No profile yet';
        $profileGuidance = match ($profile?->verification_status) {
            'draft' => 'Complete your profile and submit it for review. Documents are optional; approved documents earn Delta Verified status.',
            'pending' => 'Your profile and documents are with the iDelta review team.',
            'approved' => 'Your profile is approved. Keep your teaching details and availability current.',
            'changes_requested' => $profile->rejection_reason ?: 'The review team asked for changes. Update your profile and submit it again.',
            'rejected' => $profile->rejection_reason ?: 'Your application was not approved. Contact support if you need help.',
            default => 'Complete your profile and submit it for review.',
        };

        return view('panels.tutor.dashboard', [
            'isApproved' => $isApproved,
            'documentsVerified' => $documentsVerified,
            'isAvailableToday' => $isAvailableToday,
            'isLive' => (bool) $profile?->is_live,
            'profileStatus' => $profileStatus,
            'profileGuidance' => $profileGuidance,
            'pendingCount' => $pending ? (clone $pending)->count() : 0,
            'upcomingCount' => $upcoming ? (clone $upcoming)->count() : 0,
            'completedCount' => $profile?->bookings()->where('status', 'completed')->count() ?? 0,
            'pendingRequests' => $pending ? $pending->with(['student', 'subject', 'classLevel'])->latest()->limit(5)->get() : collect(),
            'upcomingSessions' => $upcoming ? $upcoming->with(['student', 'enquiry.subject', 'payment', 'sessionEvents.actor'])->orderBy('starts_at')->limit(5)->get() : collect(),
        ]);
    }

    public function sessions(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $view = $request->query('view', 'upcoming');
        $view = in_array($view, ['upcoming', 'past'], true) ? $view : 'upcoming';
        $query = $profile?->bookings()->with(['student', 'enquiry.subject', 'subject', 'classLevel', 'payment', 'sessionEvents.actor'])->orderByDesc('starts_at');
        if ($query && $view === 'upcoming') {
            $query->where(fn ($items) => $items->where(fn ($future) => $future->whereIn('status', ['scheduled', 'awaiting_payment'])->where(fn ($date) => $date->where('starts_at', '>=', now())->orWhere('schedule_ends_at', '>=', now())))->orWhere(fn ($invited) => $invited->where('status', 'invited')->where('starts_at', '>', now())));
        } elseif ($query) {
            $query->where(function ($sessions): void {
                $sessions->whereIn('status', ['completed', 'cancelled', 'declined'])
                    ->orWhere(function ($scheduled): void {
                        $scheduled->where('status', 'scheduled')->where(fn ($ended) => $ended->where(fn ($start) => $start->where('starts_at', '<', now())->whereNull('schedule_ends_at'))->orWhere('schedule_ends_at', '<', now()));
                    });
            });
        }
        $sessions = $query?->paginate(15)->withQueryString();

        return view('panels.tutor.sessions', compact('sessions', 'view'));
    }

    public function profile(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $profile?->load(['subjects', 'rates']);

        return view('panels.tutor.profile', compact('profile'));
    }
}
