<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Notifications\PanelNotice;
use App\Support\SessionEvidence;
use App\Support\TransactionalNotifier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutoConfirmSessions extends Command
{
    protected $signature = 'idelta:auto-confirm-sessions';
    protected $description = 'Settle attended sessions after the 24-hour issue window when no issue was reported.';

    public function handle(): int
    {
        Booking::query()->where('status', 'scheduled')->with(['tutor', 'payment'])->chunkById(100, function ($bookings): void {
            foreach ($bookings as $booking) {
                DB::transaction(function () use ($booking): void {
                    $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->with(['tutor', 'payment'])->first();
                    if (! $locked || $locked->status !== 'scheduled') return;
                    if ((float) $locked->quoted_fee > 0 && $locked->payment?->status !== 'paid') return;
                    foreach (SessionEvidence::dates($locked) as $date) {
                        if (SessionEvidence::startsAt($locked, $date)->isFuture() || SessionEvidence::hasUnresolvedIssue($locked, $date)) continue;
                        $studentCheckedIn = SessionEvidence::hasEvent($locked, 'check_in', $date, $locked->student_id);
                        $mentorId = $locked->tutor?->user_id;
                        if (! $studentCheckedIn || ! $mentorId || ! SessionEvidence::hasEvent($locked, 'check_in', $date, $mentorId)) continue;
                        $firstConfirmation = $locked->sessionEvents()->where('event_type', 'completion_confirmed')->whereDate('occurrence_date', $date)->oldest('created_at')->first();
                        if (! $firstConfirmation || $firstConfirmation->created_at->addHours(24)->isFuture()) continue;
                        if (! SessionEvidence::hasEvent($locked, 'completion_auto_confirmed', $date)) {
                            $locked->sessionEvents()->create([
                                'event_type' => 'completion_auto_confirmed', 'occurrence_date' => $date,
                                'note' => 'Automatically confirmed after 24 hours with both attendance records and no open issue.',
                            ]);
                        }
                    }
                    if (SessionEvidence::finalizeIfReady($locked, null, 'Session completed after both attendance records and the 24-hour issue window.')) {
                        $notice = new PanelNotice('Session completed', 'Both attendance records are saved and no issue was reported in 24 hours. The session is complete.', route('student.sessions.index', ['tab' => 'past']), 'booking_updates');
                        TransactionalNotifier::send($locked->student, $notice);
                        if ($locked->tutor?->user) {
                            TransactionalNotifier::send($locked->tutor->user, new PanelNotice('Session completed', 'Both attendance records are saved and no issue was reported in 24 hours. The session is complete.', route('tutor.sessions', ['view' => 'past']), 'booking_updates'));
                        }
                    }
                });
            }
        });
        return self::SUCCESS;
    }
}
