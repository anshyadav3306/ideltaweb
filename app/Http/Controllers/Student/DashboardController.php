<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user();
        $upcoming = $student->bookings()
            ->where('status', 'scheduled')->whereNotNull('starts_at')->where('starts_at', '>=', now())
            ->with(['tutor.user', 'enquiry', 'payment', 'sessionEvents.actor'])->orderBy('starts_at')->first();

        return view('student.dashboard', [
            'upcomingCount' => $student->bookings()->where('status', 'scheduled')->whereNotNull('starts_at')->where('starts_at', '>=', now())->count(),
            'completedCount' => $student->bookings()->where('status', 'completed')->count(),
            'savedMentorsCount' => $student->savedTutors()->count(),
            'nextSession' => $upcoming,
            'openRequests' => $student->enquiries()->whereIn('status', ['new', 'awaiting_tutor'])->with(['tutor.user', 'subject'])->latest()->limit(5)->get(),
        ]);
    }
}
