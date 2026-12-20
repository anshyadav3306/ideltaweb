<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Enquiry;
use App\Support\AdminAttention;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminAttention $adminAttention): View
    {
        $metrics = [
            ['label' => 'Students', 'value' => User::where('role', 'student')->count(), 'route' => 'admin.students'],
            ['label' => 'Active approved mentors', 'value' => TutorProfile::where('verification_status', 'approved')->whereHas('user', fn ($query) => $query->where('status', 'active')->whereNotNull('email_verified_at'))->count(), 'route' => 'admin.mentors.index'],
            ['label' => 'Open requests', 'value' => Enquiry::whereIn('status', ['new', 'awaiting_tutor'])->count(), 'route' => 'admin.requests'],
            ['label' => 'Scheduled sessions', 'value' => Booking::where('status', 'scheduled')->where('starts_at', '>=', now())->count(), 'route' => 'admin.sessions'],
        ];

        $attention = $adminAttention->items();

        $recentRequests = Enquiry::with(['student', 'subject', 'tutor.user'])
            ->latest()->limit(6)->get();
        $recentActivity = AuditLog::with('actor')->latest('created_at')->limit(6)->get();

        return view('panels.admin.dashboard', compact('metrics', 'attention', 'recentRequests', 'recentActivity'));
    }
}
