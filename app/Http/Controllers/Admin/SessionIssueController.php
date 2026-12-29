<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\SessionEvidence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SessionIssueController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::query()->whereHas('sessionEvents', fn ($events) => $events->where('event_type', 'issue_reported'))
            ->with(['student', 'tutor.user', 'enquiry.subject', 'sessionEvents.actor'])->latest('updated_at')->paginate(25);
        $issues = $bookings->getCollection()->flatMap(function (Booking $booking): array {
            $reports = $booking->sessionEvents->where('event_type', 'issue_reported');
            $open = $reports->filter(function ($report) use ($booking, $reports): bool {
                $latest = $reports->where('occurrence_date', $report->occurrence_date)->max('id');
                return (int) $report->id === (int) $latest && SessionEvidence::hasUnresolvedIssue($booking, $report->occurrence_date->toDateString());
            });
            return $open->map(fn ($report) => ['booking' => $booking, 'report' => $report])->all();
        });
        return view('panels.admin.session-issues', compact('bookings', 'issues'));
    }

    public function resolve(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'occurrence_date' => ['required', 'date'],
            'outcome' => ['required', 'in:complete,cancelled,dismissed'],
            'note' => ['required', 'string', 'min:5', 'max:1000'],
        ]);
        DB::transaction(function () use ($request, $booking, $data): void {
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->with('enquiry')->firstOrFail();
            $date = SessionEvidence::validateOccurrence($locked, $data['occurrence_date']);
            if (! SessionEvidence::hasUnresolvedIssue($locked, $date)) {
                throw ValidationException::withMessages(['issue' => 'This issue has already been resolved.']);
            }
            $locked->sessionEvents()->create([
                'actor_id' => $request->user()->id, 'event_type' => 'issue_resolved', 'occurrence_date' => $date,
                'note' => $data['note'], 'metadata' => ['outcome' => $data['outcome']],
            ]);
            if ($data['outcome'] === 'complete' && $locked->status === 'scheduled') {
                $locked->sessionEvents()->create([
                    'actor_id' => $request->user()->id, 'event_type' => 'completion_auto_confirmed', 'occurrence_date' => $date,
                    'note' => 'Admin confirmed this occurrence as completed: '.$data['note'],
                ]);
                SessionEvidence::finalizeIfReady($locked, $request->user()->id, 'Admin resolved session evidence and confirmed completion: '.$data['note']);
            } elseif ($data['outcome'] === 'cancelled' && in_array($locked->status, ['scheduled', 'awaiting_payment'], true)) {
                $this->setStatus($locked, 'cancelled', $request->user()->id, 'Admin resolved the session issue as cancelled: '.$data['note']);
                $locked->update(['meeting_link' => null]);
            }
        });
        return back()->with('status', 'Session issue resolution was saved to the permanent timeline.');
    }

    private function setStatus(Booking $booking, string $status, int $actorId, string $note): void
    {
        $from = $booking->status;
        $booking->update(['status' => $status]);
        $booking->statusLogs()->create(['from_status' => $from, 'to_status' => $status, 'actor_id' => $actorId, 'note' => $note]);
        if ($booking->enquiry) {
            $enquiryFrom = $booking->enquiry->status;
            $booking->enquiry->update(['status' => $status]);
            $booking->enquiry->statusLogs()->create(['from_status' => $enquiryFrom, 'to_status' => $status, 'actor_id' => $actorId, 'note' => $note]);
        }
    }
}
