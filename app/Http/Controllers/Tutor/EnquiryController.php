<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tutor\AcceptEnquiryRequest;
use App\Models\Enquiry;
use App\Notifications\PanelNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        $requests = $profile?->enquiries()->with(['student', 'subject', 'classLevel'])->latest()->paginate(15);

        return view('panels.tutor.requests', compact('requests'));
    }

    public function show(Enquiry $enquiry): View
    {
        $this->authorize('view', $enquiry);
        $enquiry->load(['student', 'subject', 'classLevel', 'locality', 'booking']);
        $canRespond = in_array($enquiry->status, ['new', 'awaiting_tutor'], true)
            && (! $enquiry->expires_at || $enquiry->expires_at->isFuture());

        return view('panels.tutor.request', compact('enquiry', 'canRespond'));
    }

    public function accept(AcceptEnquiryRequest $request, Enquiry $enquiry): RedirectResponse
    {
        $this->authorize('view', $enquiry);
        $data = $request->validated();
        $this->respond($enquiry, 'accepted', $data);

        return redirect()->route('tutor.requests.show', $enquiry)->with('status', 'Request accepted.');
    }

    public function decline(Enquiry $enquiry): RedirectResponse
    {
        $this->authorize('view', $enquiry);
        $this->respond($enquiry, 'declined');

        return redirect()->route('tutor.requests.show', $enquiry)->with('status', 'Request declined.');
    }

    private function respond(Enquiry $enquiry, string $status, array $data = []): void
    {
        DB::transaction(function () use ($enquiry, $status, $data): void {
            $locked = Enquiry::query()->whereKey($enquiry->id)->lockForUpdate()->firstOrFail();
            $isOpen = in_array($locked->status, ['new', 'awaiting_tutor'], true);
            $hasExpired = $locked->expires_at && $locked->expires_at->isPast();

            if (! $isOpen || $hasExpired) {
                throw ValidationException::withMessages(['request' => 'This request is no longer available to respond to.']);
            }

            $from = $locked->status;
            if ($status === 'accepted') {
                if (! $locked->preferred_mode) {
                    throw ValidationException::withMessages(['request' => 'This request has no session mode.']);
                }
                $locked->booking()->create([
                    'tutor_profile_id' => $locked->tutor_profile_id,
                    'student_id' => $locked->student_id,
                    'mode' => $locked->preferred_mode->value,
                    'duration_minutes' => $locked->duration_minutes,
                    'starts_at' => $data['starts_at'],
                    'meeting_link' => $locked->preferred_mode?->value === 'online' ? ($data['meeting_link'] ?? null) : null,
                    'status' => 'scheduled',
                ]);
            }
            $locked->update(['status' => $status]);
            $locked->statusLogs()->create([
                'from_status' => $from,
                'to_status' => $status,
                'actor_id' => auth()->id(),
                'note' => 'Request '.$status.' by mentor.',
            ]);
        });

        $enquiry->student?->notify(new PanelNotice(
            'Request '.$status,
            'Your mentor has '.$status.' your request.',
            route('student.requests.show', $enquiry),
            'request_updates',
        ));
    }
}
