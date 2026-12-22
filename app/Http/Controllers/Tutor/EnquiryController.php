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
        $statuses = ['new', 'awaiting_tutor', 'accepted', 'declined', 'expired', 'cancelled', 'completed'];
        $types = ['home_tuition', 'doubt', 'general', 'demo'];
        $status = $request->query('status');
        $type = $request->query('type');
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $query = $profile?->enquiries()->with(['student', 'subject', 'classLevel'])->latest();
        if ($query && in_array($status, $statuses, true)) $query->where('status', $status);
        if ($query && in_array($type, $types, true)) $query->where('type', $type);
        if ($query && $search !== '') {
            $query->where(function ($requests) use ($search): void {
                $requests->whereHas('student', fn ($student) => $student->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('subject', fn ($subject) => $subject->where('name', 'like', "%{$search}%"));
            });
        }
        $requests = $query?->paginate(15)->withQueryString();

        return view('panels.tutor.requests', compact('requests', 'statuses', 'types'));
    }

    public function show(Enquiry $enquiry): View
    {
        $this->authorize('view', $enquiry);
        $enquiry->load(['student', 'subject', 'classLevel', 'board', 'stream', 'locality', 'booking', 'tutor.rates']);
        $suggestedFee = null;
        if ($enquiry->preferred_mode?->value === 'home') {
            $suggestedFee = $enquiry->tutor?->fee_home_monthly;
        } elseif ($enquiry->preferred_mode?->value === 'online' && $enquiry->duration_minutes) {
            $tutor = $enquiry->tutor;
            $rate = $tutor?->rates?->firstWhere('duration_minutes', $enquiry->duration_minutes);
            $suggestedFee = $tutor?->fee_per_minute !== null
                ? (int) round($enquiry->duration_minutes * (float) $tutor->fee_per_minute)
                : $rate?->fee_inr;
        }
        $canRespond = in_array($enquiry->status, ['new', 'awaiting_tutor'], true)
            && $enquiry->tutor?->verification_status === 'approved'
            && (! $enquiry->expires_at || $enquiry->expires_at->isFuture());

        return view('panels.tutor.request', compact('enquiry', 'canRespond', 'suggestedFee'));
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
        abort_unless(auth()->user()?->tutorProfile?->verification_status === 'approved', 403);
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
                $recurringWeekdays = $locked->preferred_mode->value === 'home'
                    ? array_values(array_intersect($data['recurring_weekdays'] ?? [], $locked->preferred_weekdays ?? []))
                    : [];
                if ($locked->preferred_mode->value === 'home' && count($recurringWeekdays) === 0) {
                    throw ValidationException::withMessages(['recurring_weekdays' => 'Choose at least one day the student said they can attend.']);
                }
                $startsAt = \Illuminate\Support\Carbon::parse($data['starts_at']);
                if ($locked->preferred_mode->value === 'home' && ! in_array($startsAt->format('l'), $recurringWeekdays, true)) {
                    throw ValidationException::withMessages(['starts_at' => 'Set the first tuition date on one of the selected recurring weekdays.']);
                }
                $booking = $locked->booking()->create([
                    'tutor_profile_id' => $locked->tutor_profile_id,
                    'student_id' => $locked->student_id,
                    'mode' => $locked->preferred_mode->value,
                    'duration_minutes' => $locked->duration_minutes,
                    'quoted_fee' => $data['quoted_fee'],
                    'starts_at' => $startsAt,
                    'recurring_weekdays' => $recurringWeekdays ?: null,
                    'schedule_ends_at' => $locked->preferred_mode->value === 'home' ? $startsAt->copy()->addMonthNoOverflow() : null,
                    'meeting_link' => $locked->preferred_mode?->value === 'online' ? ($data['meeting_link'] ?? null) : null,
                    'status' => 'scheduled',
                ]);
                $booking->statusLogs()->create([
                    'from_status' => null,
                    'to_status' => 'scheduled',
                    'actor_id' => auth()->id(),
                    'note' => ($locked->preferred_mode->value === 'home' ? 'Monthly recurring home tuition scheduled' : 'Session scheduled').' when mentor accepted the request. Confirmed fee: ₹'.number_format((int) $data['quoted_fee']).'.',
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
            $status === 'accepted'
                ? 'Your mentor accepted and scheduled the request. Confirmed fee: ₹'.number_format((int) ($data['quoted_fee'] ?? 0)).'.'
                : 'Your mentor has '.$status.' your request.',
            route('student.requests.show', $enquiry),
            'request_updates',
        ));
    }
}
