<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\PanelNotice;
use App\Support\SessionEvidence;
use App\Support\TransactionalNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SessionEvidenceController extends Controller
{
    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        $date = $this->authorizedOccurrence($request, $booking);
        DB::transaction(function () use ($request, $booking, $date): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $this->ensurePayableAndScheduled($locked);
            $startsAt = SessionEvidence::startsAt($locked, $date);
            $latest = $startsAt->copy()->addMinutes($locked->mode?->value === 'home' ? 240 : max(90, (int) ($locked->duration_minutes ?? 60) + 30));
            if (now()->lt($startsAt->copy()->subMinutes(30)) || now()->gt($latest)) {
                throw ValidationException::withMessages(['session' => 'Check-in is available from 30 minutes before the scheduled start until a short time after it.']);
            }
            if (! SessionEvidence::hasEvent($locked, 'check_in', $date, $request->user()->id)) {
                $locked->sessionEvents()->create(['actor_id' => $request->user()->id, 'event_type' => 'check_in', 'occurrence_date' => $date]);
            }
        });
        return back()->with('status', 'Your attendance was recorded with the server time.');
    }

    public function confirmCompletion(Request $request, Booking $booking): RedirectResponse
    {
        $date = $this->authorizedOccurrence($request, $booking);
        $other = null;
        $completed = false;
        DB::transaction(function () use ($request, $booking, $date, &$other, &$completed): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $this->ensurePayableAndScheduled($locked);
            if (SessionEvidence::startsAt($locked, $date)->addMinutes((int) ($locked->duration_minutes ?: 60))->isFuture()) {
                throw ValidationException::withMessages(['session' => 'Completion can be confirmed after the scheduled lesson ends.']);
            }
            if (! SessionEvidence::hasEvent($locked, 'check_in', $date, $request->user()->id)) {
                throw ValidationException::withMessages(['session' => 'Record your attendance before confirming completion.']);
            }
            if (SessionEvidence::hasUnresolvedIssue($locked, $date)) {
                throw ValidationException::withMessages(['session' => 'An issue is awaiting admin review for this session.']);
            }
            if (! SessionEvidence::hasEvent($locked, 'completion_confirmed', $date, $request->user()->id)) {
                $locked->sessionEvents()->create(['actor_id' => $request->user()->id, 'event_type' => 'completion_confirmed', 'occurrence_date' => $date]);
            }
            $other = $request->user()->id === $locked->student_id ? $locked->tutor?->user : $locked->student;
            $completed = SessionEvidence::finalizeIfReady($locked, $request->user()->id);
        });
        if ($other) TransactionalNotifier::send($other, new PanelNotice('Session completion confirmation', 'The other participant confirmed this session. Please review and confirm it in your sessions. iDelta keeps a 24-hour issue window before settlement.', $other->role->value === 'student' ? route('student.sessions.index', ['tab' => 'past']) : route('tutor.sessions', ['view' => 'past']), 'booking_updates'));
        return back()->with('status', $completed ? 'Both participants confirmed. The session is complete.' : 'Your confirmation was recorded. The other participant can confirm, or report an issue within 24 hours. If there is no issue, iDelta will settle the session automatically.');
    }

    public function reportIssue(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['occurrence_date' => ['required', 'date'], 'note' => ['required', 'string', 'min:5', 'max:1000']]);
        $date = $this->authorizedOccurrence($request, $booking, $data['occurrence_date']);
        DB::transaction(function () use ($request, $booking, $date, $data): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $this->ensurePayableAndScheduled($locked);
            if (SessionEvidence::startsAt($locked, $date)->isFuture()) {
                throw ValidationException::withMessages(['session' => 'An issue can be reported after the scheduled start time.']);
            }
            if (SessionEvidence::hasEvent($locked, 'completion_auto_confirmed', $date)) {
                throw ValidationException::withMessages(['session' => 'The 24-hour review window for this session has closed. Contact iDelta support if you need help.']);
            }
            if (! SessionEvidence::hasUnresolvedIssue($locked, $date)) {
                $locked->sessionEvents()->create(['actor_id' => $request->user()->id, 'event_type' => 'issue_reported', 'occurrence_date' => $date, 'note' => $data['note']]);
            }
        });
        // Participant notification is sent to the other account; the issue record is visible to admins.
        $other = $request->user()->id === $booking->student_id ? $booking->tutor?->user : $booking->student;
        if ($other) TransactionalNotifier::send($other, new PanelNotice('Session issue reported', 'An issue was reported for your session. iDelta will review the session record.', $other->role->value === 'student' ? route('student.sessions.index', ['tab' => 'past']) : route('tutor.sessions', ['view' => 'past']), 'booking_updates'));
        User::query()->whereIn('role', ['admin', 'staff'])->get()->each(fn (User $admin) => TransactionalNotifier::send($admin, new PanelNotice('Session issue needs review', 'A participant reported an issue. The session payout is paused until review.', route('admin.session-issues'), 'account_updates')));
        return back()->with('status', 'Issue sent to iDelta for review. Payout is paused while it is open.');
    }

    private function authorizedOccurrence(Request $request, Booking $booking, ?string $given = null): string
    {
        abort_unless($request->user()->id === $booking->student_id || $request->user()->tutorProfile?->id === $booking->tutor_profile_id, 404);
        $this->ensurePayableAndScheduled($booking);
        $data = $given ? ['occurrence_date' => $given] : $request->validate(['occurrence_date' => ['required', 'date']]);
        return SessionEvidence::validateOccurrence($booking, $data['occurrence_date']);
    }

    private function ensurePayableAndScheduled(Booking $booking): void
    {
        if ($booking->status !== 'scheduled') throw ValidationException::withMessages(['session' => 'This booking is not an active scheduled session.']);
        if ((float) $booking->quoted_fee > 0 && $booking->payment?->status !== 'paid') {
            $booking->loadMissing('payment');
            if ($booking->payment?->status !== 'paid') throw ValidationException::withMessages(['session' => 'The payment must be confirmed before session records can be added.']);
        }
    }
}
