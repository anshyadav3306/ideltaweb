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
            $filters,
        );
    }

    public function student(User $user): View
    {
        abort_unless($user->role?->value === 'student', 404);
        $user->load('studentProfile.classLevel', 'studentProfile.board', 'studentProfile.locality');

        return $this->detail('Student details', 'admin.students', $user->name, $user->status, [
            'Email' => $user->email,
            'Class' => $user->studentProfile?->classLevel?->name,
            'Board' => $user->studentProfile?->board?->name,
            'Area' => $user->studentProfile?->locality?->name,
            'Joined' => $user->created_at?->format('j M Y'),
        ]);
    }

    public function requests(DirectoryRequest $request): View
    {
        $filters = $request->validated();
        $statuses = ['new', 'awaiting_tutor', 'accepted', 'scheduled', 'completed', 'declined', 'expired', 'cancelled'];
        $query = Enquiry::with(['student', 'subject', 'tutor.user'])->latest();

        if (in_array($filters['status'] ?? null, $statuses, true)) {
            $query->where('status', $filters['status']);
        }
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
            $filters, $statuses,
        );
    }

    public function showRequest(Enquiry $enquiry): View
    {
        $enquiry->load(['student', 'tutor.user', 'subject', 'classLevel', 'locality']);

        return $this->detail('Request details', 'admin.requests', $enquiry->subject?->name ?? 'Request', $enquiry->status, [
            'Student' => $enquiry->student?->name,
            'Mentor' => $enquiry->tutor?->user?->name,
            'Class' => $enquiry->classLevel?->name,
            'Mode' => $enquiry->preferred_mode?->value,
            'Area' => $enquiry->locality?->name,
            'Message' => $enquiry->message,
            'Created' => $enquiry->created_at?->format('j M Y · g:i A'),
        ]);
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
        $booking->load(['student', 'tutor.user', 'enquiry.subject']);

        return $this->detail('Session details', 'admin.sessions', $booking->enquiry?->subject?->name ?? 'Session', $booking->status, [
            'Student' => $booking->student?->name,
            'Mentor' => $booking->tutor?->user?->name,
            'Mode' => $booking->mode?->value,
            'Start' => $booking->starts_at?->format('j M Y · g:i A'),
            'Duration' => $booking->duration_minutes ? $booking->duration_minutes.' minutes' : null,
        ]);
    }

    private function detail(string $title, string $backRoute, string $name, string $status, array $fields): View
    {
        return view('panels.admin.detail', compact('title', 'backRoute', 'name', 'status', 'fields'));
    }
}
