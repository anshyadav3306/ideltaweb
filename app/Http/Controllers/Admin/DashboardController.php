<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Enquiry;
use App\Models\Review;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $metrics = [
            ['label' => 'Students', 'value' => User::where('role', 'student')->count(), 'route' => 'admin.students'],
            ['label' => 'Approved mentors', 'value' => TutorProfile::where('verification_status', 'approved')->count(), 'route' => 'admin.mentors.index'],
            ['label' => 'Open requests', 'value' => Enquiry::whereIn('status', ['new', 'awaiting_tutor'])->count(), 'route' => 'admin.requests'],
            ['label' => 'Scheduled sessions', 'value' => Booking::where('status', 'scheduled')->where('starts_at', '>=', now())->count(), 'route' => 'admin.sessions'],
        ];

        $attention = [
            ['label' => 'Mentor applications', 'count' => TutorProfile::where('verification_status', 'pending')->count(), 'route' => 'admin.mentors.index', 'status' => 'pending'],
            ['label' => 'Reviews awaiting approval', 'count' => Review::where('status', 'pending')->count(), 'route' => 'admin.reviews', 'status' => 'pending'],
            ['label' => 'New contact messages', 'count' => ContactMessage::where('status', 'new')->count(), 'route' => 'admin.messages', 'status' => 'new'],
        ];

        $recentRequests = Enquiry::with(['student', 'subject', 'tutor.user'])
            ->latest()->limit(6)->get();

        return view('panels.admin.dashboard', compact('metrics', 'attention', 'recentRequests'));
    }
}
