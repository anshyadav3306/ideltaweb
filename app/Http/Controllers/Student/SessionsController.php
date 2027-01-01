<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionsController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user();
        $tab = $request->string('tab')->toString();
        // Open on the active session list so payment and check-in are the first next steps.
        $tab = in_array($tab, ['requests', 'upcoming', 'past'], true) ? $tab : 'upcoming';
        $requests = $student->enquiries()->with(['tutor.user', 'subject', 'classLevel']);

        if ($request->filled('status') && in_array($request->input('status'), ['new', 'awaiting_tutor', 'accepted', 'scheduled', 'completed', 'declined', 'expired', 'cancelled'], true)) {
            $requests->where('status', $request->input('status'));
        }
        if ($request->filled('type') && in_array($request->input('type'), ['home_tuition', 'doubt', 'general', 'demo'], true)) {
            $requests->where('type', $request->input('type'));
        }
        if ($request->filled('q')) {
            $search = mb_substr(trim($request->string('q')->toString()), 0, 80);
            $requests->where(function ($query) use ($search): void {
                $query->whereHas('tutor.user', fn ($mentor) => $mentor->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('subject', fn ($subject) => $subject->where('name', 'like', "%{$search}%"));
            });
        }

        $invitations = $student->bookings()->with(['tutor.user', 'subject', 'classLevel'])
            ->where('status', 'invited')->where('starts_at', '>', now())->orderBy('starts_at')->limit(30)->get();
        $upcoming = $student->bookings()->with(['tutor.user', 'enquiry', 'subject', 'classLevel', 'payment', 'sessionEvents.actor'])
            ->whereIn('status', ['scheduled', 'awaiting_payment'])->where(fn ($future) => $future->where('starts_at', '>=', now())->orWhere('schedule_ends_at', '>=', now()))
            ->orderBy('starts_at')->paginate(12, ['*'], 'upcoming_page')->withQueryString();
        $past = $student->bookings()->with(['tutor.user', 'enquiry', 'review', 'payment', 'sessionEvents.actor'])
            ->where(fn ($pastItems) => $pastItems->whereIn('status', ['completed', 'cancelled'])->orWhere(fn ($ended) => $ended->where('status', 'scheduled')->where(fn ($schedule) => $schedule->where(fn ($single) => $single->whereNull('schedule_ends_at')->where('starts_at', '<', now()))->orWhere('schedule_ends_at', '<', now()))))->latest('starts_at')->paginate(12, ['*'], 'past_page')->withQueryString();

        return view('student.sessions.index', [
            'tab' => $tab,
            'requests' => $requests->latest()->paginate(12, ['*'], 'request_page')->withQueryString(),
            'invitations' => $invitations,
            'upcoming' => $upcoming,
            'past' => $past,
            'statuses' => ['new', 'awaiting_tutor', 'accepted', 'scheduled', 'completed', 'declined', 'expired', 'cancelled'],
            'types' => ['home_tuition', 'doubt', 'general', 'demo'],
        ]);
    }
}
