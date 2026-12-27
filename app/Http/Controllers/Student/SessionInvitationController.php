<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\PanelNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SessionInvitationController extends Controller
{
    public function accept(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->student_id === (int) $request->user()->id, 404);
        DB::transaction(function () use ($booking, $request): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'invited' || ! $locked->starts_at?->isFuture()) {
                throw ValidationException::withMessages(['invitation' => 'This invitation is no longer available.']);
            }
            $locked->update(['status' => 'awaiting_payment']);
            $locked->statusLogs()->create(['from_status' => 'invited', 'to_status' => 'awaiting_payment', 'actor_id' => $request->user()->id, 'note' => 'Student accepted the mentor session invitation. Payment is required to confirm the session.']);
        });

        $booking->tutor?->user?->notify(new PanelNotice('Session invitation accepted', $request->user()->name.' accepted your session invitation. Payment is pending.', route('tutor.sessions'), 'booking_updates'));

        return redirect()->route('student.sessions.index', ['tab' => 'upcoming'])->with('status', 'Invitation accepted. Pay the session fee to confirm access to the meeting link.');
    }

    public function decline(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->student_id === (int) $request->user()->id, 404);
        DB::transaction(function () use ($booking, $request): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'invited') {
                throw ValidationException::withMessages(['invitation' => 'This invitation has already been answered.']);
            }
            $locked->update(['status' => 'declined', 'meeting_link' => null]);
            $locked->statusLogs()->create(['from_status' => 'invited', 'to_status' => 'declined', 'actor_id' => $request->user()->id, 'note' => 'Student declined the mentor session invitation.']);
        });

        $booking->tutor?->user?->notify(new PanelNotice('Session invitation declined', $request->user()->name.' declined your session invitation.', route('tutor.sessions', ['view' => 'past']), 'booking_updates'));

        return redirect()->route('student.sessions.index', ['tab' => 'requests'])->with('status', 'Invitation declined.');
    }
}
