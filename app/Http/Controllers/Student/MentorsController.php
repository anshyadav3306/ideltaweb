<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorsController extends Controller
{
    public function index(Request $request): View
    {
        $mentors = \App\Models\TutorProfile::query()
            ->whereHas('user', fn ($query) => $query->where('status', 'active')->whereNotNull('email_verified_at'))
            ->where('verification_status', 'approved')
            ->where(function ($query) use ($request): void {
                $query->whereHas('enquiries', fn ($enquiries) => $enquiries->where('student_id', $request->user()->id)->whereIn('status', ['accepted', 'scheduled', 'completed']))
                    ->orWhereHas('bookings', fn ($bookings) => $bookings->where('student_id', $request->user()->id)->where('status', 'completed'));
            })
            ->with(['user', 'subjects', 'rates'])
            ->orderBy('id')
            ->paginate(12);

        return view('student.mentors.index', compact('mentors'));
    }
}
