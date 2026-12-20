<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Notifications\PanelNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function show(Enquiry $enquiry): View
    {
        $this->authorize('view', $enquiry);
        $enquiry->load(['tutor.user', 'subject', 'classLevel', 'board', 'stream', 'locality', 'statusLogs.actor', 'booking']);
        $contactVisible = in_array($enquiry->status, ['accepted', 'scheduled'], true);
        $meetingLink = $contactVisible ? $enquiry->booking?->meeting_link : null;
        $meetingScheme = $meetingLink ? parse_url($meetingLink, PHP_URL_SCHEME) : null;

        return view('student.requests.show', [
            'enquiry' => $enquiry,
            'canCancel' => in_array($enquiry->status, ['new', 'awaiting_tutor'], true),
            'contactVisible' => $contactVisible,
            'mentorContact' => $contactVisible ? [
                'email' => $enquiry->tutor?->user?->email,
                'phone' => $enquiry->tutor?->user?->phone,
            ] : null,
            'meetingLink' => $meetingScheme === 'https' ? $meetingLink : null,
        ]);
    }

    public function cancel(Enquiry $enquiry): RedirectResponse
    {
        $this->authorize('cancel', $enquiry);

        DB::transaction(function () use ($enquiry): void {
            $locked = Enquiry::query()->whereKey($enquiry->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($locked->status, ['new', 'awaiting_tutor'], true), 403);
            $from = $locked->status;
            $locked->update(['status' => 'cancelled']);
            $locked->statusLogs()->create([
                'from_status' => $from,
                'to_status' => 'cancelled',
                'actor_id' => auth()->id(),
                'note' => 'Request cancelled by student.',
            ]);
        });

        $enquiry->refresh()->tutor?->user?->notify(new PanelNotice('Request cancelled', 'A student cancelled a request.', null, 'request_updates'));

        return redirect()->route('student.requests.show', $enquiry)->with('status', 'Your request was cancelled.');
    }
}
