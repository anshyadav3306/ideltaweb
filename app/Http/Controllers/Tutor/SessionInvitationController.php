<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ClassLevel;
use App\Models\Subject;
use App\Notifications\PanelNotice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SessionInvitationController extends Controller
{
    public function create(Request $request): View
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile?->verification_status === 'approved', 403, 'Your mentor profile must be approved before you can invite students to sessions.');

        $students = $profile->enquiries()->with('student:id,name,email')->get()->pluck('student')->filter()->unique('id')->sortBy('name')->values();
        $offerings = DB::table('tutor_subjects')
            ->join('subjects', 'subjects.id', '=', 'tutor_subjects.subject_id')
            ->join('class_levels', 'class_levels.id', '=', 'tutor_subjects.class_level_id')
            ->where('tutor_subjects.tutor_profile_id', $profile->id)
            ->orderBy('subjects.name')->orderBy('class_levels.sort')
            ->get(['subjects.id as subject_id', 'subjects.name as subject_name', 'class_levels.id as class_level_id', 'class_levels.name as class_name']);

        return view('panels.tutor.session-create', compact('students', 'offerings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile;
        abort_unless($profile?->verification_status === 'approved', 403);
        $connectedStudentIds = $profile->enquiries()->select('student_id')->distinct()->pluck('student_id');
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'in:'.($connectedStudentIds->isEmpty() ? '0' : $connectedStudentIds->implode(','))],
            'subject_class' => ['required', 'string', 'max:40'],
            'starts_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'quoted_fee' => ['required', 'integer', 'min:1', 'max:100000'],
            'meeting_link' => ['required', 'url:https', 'max:2048'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $pair = explode('|', $data['subject_class'], 2);
        $subjectId = filter_var($pair[0] ?? null, FILTER_VALIDATE_INT);
        $classLevelId = filter_var($pair[1] ?? null, FILTER_VALIDATE_INT);
        $teachesPair = $subjectId && $classLevelId && $profile->subjects()->where('subjects.id', $subjectId)->wherePivot('class_level_id', $classLevelId)->exists();
        if (! $teachesPair) {
            return back()->withInput()->withErrors(['subject_class' => 'Choose a subject and class from your mentor profile.']);
        }

        $booking = Booking::create([
            'tutor_profile_id' => $profile->id,
            'student_id' => $data['student_id'],
            'subject_id' => $subjectId,
            'class_level_id' => $classLevelId,
            'mode' => 'online',
            'duration_minutes' => $data['duration_minutes'],
            'quoted_fee' => $data['quoted_fee'],
            'starts_at' => $data['starts_at'],
            'meeting_link' => $data['meeting_link'],
            'invitation_message' => $data['message'] ?? null,
            'status' => 'invited',
        ]);
        $booking->statusLogs()->create([
            'from_status' => null,
            'to_status' => 'invited',
            'actor_id' => $request->user()->id,
            'note' => 'Mentor invited student to an online session. Student confirmation and payment are required.',
        ]);

        $booking->student?->notify(new PanelNotice(
            'New session invitation',
            $request->user()->name.' invited you to an online '.$booking->subject?->name.' session. Review the details in My Sessions.',
            route('student.sessions.index', ['tab' => 'requests']),
            'booking_updates',
        ));

        return redirect()->route('tutor.sessions')->with('status', 'Session invitation sent. The student can accept and pay from My Sessions.');
    }
}
