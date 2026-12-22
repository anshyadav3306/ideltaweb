<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\CancelSessionRequest;
use App\Http\Requests\Tutor\RescheduleSessionRequest;
use App\Models\Booking;
use App\Notifications\PanelNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function reschedule(RescheduleSessionRequest $request, Booking $booking): RedirectResponse
    {
        $this->ensureOwnBooking($request, $booking);
        $data = $request->validated();
        $student = null;

        DB::transaction(function () use ($booking, $data, &$student): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'scheduled' || ! $locked->starts_at || $locked->starts_at->isPast()) {
                throw ValidationException::withMessages(['session' => 'Only a future scheduled session can be changed.']);
            }

            $startsAt = \Illuminate\Support\Carbon::parse($data['starts_at']);
            if ($locked->mode?->value === 'home' && ! in_array($startsAt->format('l'), $locked->recurring_weekdays ?? [], true)) {
                throw ValidationException::withMessages(['starts_at' => 'Choose a date that matches one of the weekly tuition days.']);
            }

            $locked->update([
                'starts_at' => $startsAt,
                'schedule_ends_at' => $locked->mode?->value === 'home' ? $startsAt->copy()->addMonthNoOverflow() : null,
                'meeting_link' => $locked->mode?->value === 'online' ? ($data['meeting_link'] ?? null) : null,
            ]);
            $locked->statusLogs()->create([
                'from_status' => 'scheduled',
                'to_status' => 'scheduled',
                'actor_id' => auth()->id(),
                'note' => 'Session time or meeting link updated by mentor.',
            ]);
            $student = $locked->student;
        });

        $student?->notify(new PanelNotice('Session updated', 'Your mentor changed the scheduled time or meeting link.', route('student.sessions.index', ['tab' => 'upcoming']), 'booking_updates'));

        return back()->with('status', 'Session details updated and the student was notified.');
    }

    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureOwnBooking($request, $booking);
        $student = null;

        DB::transaction(function () use ($booking, &$student): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $completionTime = $locked->schedule_ends_at ?? $locked->starts_at;
            if ($locked->status !== 'scheduled' || ! $completionTime || $completionTime->isFuture()) {
                throw ValidationException::withMessages(['session' => 'A booking can be completed only after its scheduled session or tuition month ends.']);
            }

            $locked->update(['status' => 'completed']);
            $locked->statusLogs()->create([
                'from_status' => 'scheduled',
                'to_status' => 'completed',
                'actor_id' => auth()->id(),
                'note' => 'Session marked complete by mentor.',
            ]);

            if ($locked->enquiry) {
                $enquiry = $locked->enquiry;
                $from = $enquiry->status;
                $enquiry->update(['status' => 'completed']);
                $enquiry->statusLogs()->create([
                    'from_status' => $from,
                    'to_status' => 'completed',
                    'actor_id' => auth()->id(),
                    'note' => 'Session marked complete by mentor.',
                ]);
            }
            $student = $locked->student;
        });

        $student?->notify(new PanelNotice('Session completed', 'Your mentor marked the session complete. You can leave feedback from My Sessions.', route('student.sessions.index', ['tab' => 'past']), 'booking_updates'));

        return back()->with('status', 'Session marked complete.');
    }

    public function cancel(CancelSessionRequest $request, Booking $booking): RedirectResponse
    {
        $this->ensureOwnBooking($request, $booking);
        $student = null;
        $reason = $request->validated('reason');

        DB::transaction(function () use ($booking, $reason, &$student): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'scheduled' || ($locked->starts_at && $locked->starts_at->isPast())) {
                throw ValidationException::withMessages(['session' => 'Only a future scheduled session can be cancelled.']);
            }

            $locked->update(['status' => 'cancelled', 'meeting_link' => null]);
            $locked->statusLogs()->create([
                'from_status' => 'scheduled',
                'to_status' => 'cancelled',
                'actor_id' => auth()->id(),
                'note' => 'Session cancelled by mentor: '.$reason,
            ]);

            if ($locked->enquiry) {
                $enquiry = $locked->enquiry;
                $from = $enquiry->status;
                $enquiry->update(['status' => 'cancelled']);
                $enquiry->statusLogs()->create([
                    'from_status' => $from,
                    'to_status' => 'cancelled',
                    'actor_id' => auth()->id(),
                    'note' => 'Session cancelled by mentor: '.$reason,
                ]);
            }
            $student = $locked->student;
        });

        $student?->notify(new PanelNotice('Session cancelled', 'Your mentor cancelled the session. Reason: '.$reason, route('student.sessions.index', ['tab' => 'past']), 'booking_updates'));

        return back()->with('status', 'Session cancelled and the student was notified.');
    }

    private function ensureOwnBooking(Request $request, Booking $booking): void
    {
        abort_unless($request->user()->tutorProfile?->id === $booking->tutor_profile_id, 404);
    }
}
