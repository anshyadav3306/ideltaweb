<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DirectoryRequest;
use App\Models\Booking;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\AdminDirectory;
use Illuminate\View\View;

class DirectoryController extends Controller
{
    public function students(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $query = User::where('role', 'student')->with('studentProfile.classLevel')->latest();
        $statuses = ['active', 'suspended'];

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(fn ($users) => $users->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        return AdminDirectory::page(
            'Students', 'Browse student accounts and study profiles.', 'admin.students',
            $query->paginate(15),
            fn ($student) => [
                'title' => $student->name,
                'subtitle' => $student->studentProfile?->classLevel?->name ?? 'Class not specified',
                'status' => $student->status,
                'url' => route('admin.students.show', $student),
            ],
            $filters, $statuses,
        );
    }

    public function student(User $user): View
    {
        abort_unless($user->role?->value === 'student', 404);
        $user->load('studentProfile.classLevel', 'studentProfile.board', 'studentProfile.locality');
        $requests = $user->enquiries()->with(['subject', 'tutor.user'])->latest()->limit(8)->get();
        $sessions = $user->bookings()->with('tutor.user')->orderByDesc('starts_at')->limit(6)->get();

        return view('panels.admin.student', compact('user', 'requests', 'sessions'));
    }

    public function requests(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['new', 'awaiting_tutor', 'accepted', 'scheduled', 'completed', 'declined', 'expired', 'cancelled'];
        $query = Enquiry::with(['student', 'subject', 'tutor.user'])->latest();

        if (($filters['queue'] ?? null) === 'open') {
            $query->whereIn('status', ['new', 'awaiting_tutor']);
        }

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }
        if (($filters['assignment'] ?? null) === 'assigned') $query->whereNotNull('tutor_profile_id');
        if (($filters['assignment'] ?? null) === 'unassigned') $query->whereNull('tutor_profile_id');
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(fn ($items) => $items
                ->whereHas('student', fn ($users) => $users->where('name', 'like', "%{$search}%"))
                ->orWhereHas('subject', fn ($subjects) => $subjects->where('name', 'like', "%{$search}%")));
        }

        return AdminDirectory::page(
            'Requests', 'Monitor student requests and their current status.', 'admin.requests',
            $query->paginate(15),
            fn ($item) => [
                'title' => $item->subject?->name ?? 'Request',
                'subtitle' => ($item->student?->name ?? 'Student').' · '.($item->tutor?->user?->name ?? 'No mentor assigned'),
                'status' => $item->status,
                'url' => route('admin.requests.show', $item),
            ],
            $filters, $statuses, ['assigned' => 'Assigned to a mentor', 'unassigned' => 'Awaiting assignment'],
        );
    }

    public function showRequest(Enquiry $enquiry): View
    {
        $enquiry->load(['student', 'tutor.user', 'subject', 'classLevel', 'board', 'stream', 'locality', 'statusLogs.actor']);
        $matchingMentors = collect();
        if (in_array($enquiry->status, ['new', 'awaiting_tutor'], true)
            && (! $enquiry->expires_at || $enquiry->expires_at->isFuture())
            && $enquiry->subject_id && $enquiry->class_level_id && $enquiry->preferred_mode) {
            $matchingMentors = \App\Models\TutorProfile::query()
                ->where('verification_status', 'approved')
                ->when($enquiry->tutor_profile_id, fn ($mentors, $currentId) => $mentors->where('id', '!=', $currentId))
                ->whereHas('user', fn ($user) => $user->where('status', 'active')->whereNotNull('email_verified_at'))
                ->whereJsonContains('modes', $enquiry->preferred_mode->value)
                ->whereHas('enquiries', fn ($requests) => $requests->where('student_id', $enquiry->student_id)->whereIn('status', ['new', 'awaiting_tutor']), '<', 3)
                ->whereHas('subjects', fn ($subjects) => $subjects->where('subjects.id', $enquiry->subject_id)
                    ->where('tutor_subjects.class_level_id', $enquiry->class_level_id)
                    ->where('tutor_subjects.board_id', $enquiry->board_id)
                    ->where(fn ($q) => $q->whereNull('tutor_subjects.stream_id')
                        ->when($enquiry->stream_id, fn ($q, $id) => $q->orWhere('tutor_subjects.stream_id', $id))))
                ->with('user')->orderBy('id')->get();
        }

        return view('panels.admin.request', compact('enquiry', 'matchingMentors'));
    }

    public function sessions(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['scheduled', 'completed', 'cancelled'];
        $query = Booking::with(['student', 'tutor.user', 'enquiry.subject'])->orderByDesc('starts_at');

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(fn ($items) => $items
                ->whereHas('student', fn ($users) => $users->where('name', 'like', "%{$search}%"))
                ->orWhereHas('tutor.user', fn ($users) => $users->where('name', 'like', "%{$search}%")));
        }

        return AdminDirectory::page(
            'Sessions', 'Track scheduled and completed sessions.', 'admin.sessions',
            $query->paginate(15),
            fn ($item) => [
                'title' => $item->enquiry?->subject?->name ?? 'Session',
                'subtitle' => ($item->student?->name ?? 'Student').' · '.($item->starts_at?->format('j M Y · g:i A') ?? 'Time not set'),
                'status' => $item->status,
                'url' => route('admin.sessions.show', $item),
            ],
            $filters, $statuses,
        );
    }

    public function session(Booking $booking): View
    {
        $booking->load(['student', 'tutor.user', 'enquiry.subject', 'statusLogs.actor', 'sessionEvents.actor', 'review', 'payment']);

        return view('panels.admin.session', compact('booking'));
    }

    private function detail(string $title, string $backRoute, string $name, string $status, array $fields): View
    {
        return view('panels.admin.detail', compact('title', 'backRoute', 'name', 'status', 'fields'));
    }
}
