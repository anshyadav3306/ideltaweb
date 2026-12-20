<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignRequestMentorRequest;
use App\Models\Enquiry;
use App\Models\TutorProfile;
use App\Models\User;
use App\Notifications\PanelNotice;
use App\Support\AdminActivity;
use App\Support\TransactionalNotifier;
use App\Support\SchoolSubjectCatalogue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RequestAssignmentController extends Controller
{
    public function store(AssignRequestMentorRequest $request, Enquiry $enquiry): RedirectResponse
    {
        [$mentor, $previousMentor] = DB::transaction(function () use ($request, $enquiry): array {
            $locked = Enquiry::query()->whereKey($enquiry->id)->lockForUpdate()->firstOrFail();
            if (! in_array($locked->status, ['new', 'awaiting_tutor'], true) || ($locked->expires_at && $locked->expires_at->isPast())) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'Only open, unexpired requests can be assigned.']);
            }
            if (! $locked->subject_id || ! $locked->class_level_id || ! $locked->preferred_mode) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'This request is missing the details needed to match a mentor.']);
            }

            User::query()->whereKey($locked->student_id)->lockForUpdate()->firstOrFail();

            $mentor = TutorProfile::query()->with('user')->whereKey($request->validated('tutor_profile_id'))
                ->lockForUpdate()->firstOrFail();
            if ($locked->tutor_profile_id === $mentor->id) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'This mentor is already assigned to the request.']);
            }
            if ($mentor->verification_status !== 'approved' || $mentor->user?->status !== 'active' || ! $mentor->user?->hasVerifiedEmail()) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'Choose an approved mentor with an active account and verified email.']);
            }
            if (! SchoolSubjectCatalogue::offers($locked->subject_id, $locked->class_level_id, $locked->board_id, $locked->stream_id)
                || ! SchoolSubjectCatalogue::mentorTeaches($mentor->id, $locked->subject_id, $locked->class_level_id, $locked->board_id, $locked->stream_id)) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'That mentor does not teach this subject, class, board and stream.']);
            }
            if (! in_array($locked->preferred_mode->value, $mentor->modes ?? [], true)) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'That mentor does not offer the request’s teaching mode.']);
            }
            if (Enquiry::query()->where('student_id', $locked->student_id)->where('tutor_profile_id', $mentor->id)
                ->whereIn('status', ['new', 'awaiting_tutor'])->where('id', '!=', $locked->id)->count() >= 3) {
                throw ValidationException::withMessages(['tutor_profile_id' => 'This student already has 3 open requests with that mentor.']);
            }

            $previousMentor = $locked->tutor_profile_id ? TutorProfile::with('user')->find($locked->tutor_profile_id) : null;
            $locked->update(['tutor_profile_id' => $mentor->id]);
            $locked->statusLogs()->create([
                'from_status' => $locked->status,
                'to_status' => $locked->status,
                'actor_id' => $request->user()->id,
                'note' => $previousMentor ? 'Mentor reassigned by administration.' : 'Mentor assigned by administration.',
            ]);
            AdminActivity::record($previousMentor ? 'request.mentor_reassigned' : 'request.mentor_assigned', $locked, [
                'from_tutor_profile_id' => $previousMentor?->id,
                'to_tutor_profile_id' => $mentor->id,
            ]);

            return [$mentor, $previousMentor];
        });

        $enquiry->load('student');
        if ($mentor->user) {
            TransactionalNotifier::send($mentor->user, new PanelNotice(
                'A student request was assigned to you',
                'A request matching your approved subjects and class levels has been assigned to you.',
                route('tutor.requests.show', $enquiry),
                'request_updates',
            ));
        }
        if ($previousMentor?->user) {
            TransactionalNotifier::send($previousMentor->user, new PanelNotice(
                'A student request was reassigned',
                'An open request has been reassigned by iDelta administration.',
                null,
                'request_updates',
            ));
        }
        if ($enquiry->student) {
            TransactionalNotifier::send($enquiry->student, new PanelNotice(
                'A mentor was assigned to your request',
                'A mentor has been assigned to your request and will review it.',
                route('student.requests.show', $enquiry),
                'request_updates',
            ));
        }

        return back()->with('status', $previousMentor ? 'Request reassigned to another mentor.' : 'Mentor assigned to the request.');
    }
}
